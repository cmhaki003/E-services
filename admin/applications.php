<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireAdmin();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $applicationId = (int)($_POST['application_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $comments = trim($_POST['comments'] ?? '');

    if ($applicationId > 0 && in_array($status, ['Pending','Under Review','Approved','Rejected','Completed'], true)) {
        $stmt = $conn->prepare('SELECT user_id FROM applications WHERE id = ?');
        $stmt->bind_param('i', $applicationId);
        $stmt->execute();
        $userResult = $stmt->get_result()->fetch_assoc();

        if ($userResult) {
            $updateStmt = $conn->prepare('UPDATE applications SET status = ?, comments = ? WHERE id = ?');
            $updateStmt->bind_param('ssi', $status, $comments, $applicationId);
            $updateStmt->execute();

            $message = 'Application status updated.';
            $messageType = 'success';

            $notificationMessage = 'Your application #' . $applicationId . ' status changed to ' . $status . '.';
            $notifStmt = $conn->prepare('INSERT INTO notifications (user_id, message) VALUES (?, ?)');
            $notifStmt->bind_param('is', $userResult['user_id'], $notificationMessage);
            $notifStmt->execute();
            // try to send an email notification as well (best-effort)
            $emailStmt = $conn->prepare('SELECT email FROM users WHERE id = ?');
            $emailStmt->bind_param('i', $userResult['user_id']);
            $emailStmt->execute();
            $emailRes = $emailStmt->get_result()->fetch_assoc();
            if ($emailRes && filter_var($emailRes['email'], FILTER_VALIDATE_EMAIL)) {
                $to = $emailRes['email'];
                $subject = 'Application #' . $applicationId . ' status update';
                $body = "Dear citizen,\n\n" . $notificationMessage . "\n\nRegards,\nE-Services";
                @mail($to, $subject, $body);
            }
        } else {
            $message = 'Application not found.';
            $messageType = 'error';
        }
    }
}

$apps = $conn->query('SELECT a.id, u.first_name, u.last_name, s.service_name, a.status, a.comments, a.submission_date, GROUP_CONCAT(d.file_name SEPARATOR "||") AS files FROM applications a JOIN users u ON a.user_id = u.id JOIN services s ON a.service_id = s.id LEFT JOIN documents d ON d.application_id = a.id GROUP BY a.id ORDER BY a.submission_date DESC');
include '../includes/header.php';
?>

<main class="container page">
    <h1>Manage Applications</h1>
    <?php if ($message !== ''): ?>
        <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Application</th>
                    <th>Citizen</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Comments</th>
                    <th>Uploaded Files</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($app = $apps->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $app['id']; ?></td>
                        <td><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($app['service_name']); ?></td>
                        <td><?php echo htmlspecialchars($app['status']); ?></td>
                        <td><?php echo htmlspecialchars($app['comments'] ?? ''); ?></td>
                        <td>
                            <?php if ($app['files']): ?>
                                <?php foreach (explode('||', $app['files']) as $index => $file): ?>
                                    <?php $file = trim($file); if ($file === '') continue; ?>
                                    <div><a href="<?php echo htmlspecialchars('../uploads/' . rawurlencode($file)); ?>" target="_blank" rel="noopener">Document <?php echo $index + 1; ?></a></div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                None
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="post" style="display:flex; gap:.5rem; flex-wrap:wrap;">
                                <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCsrfToken()); ?>">
                                <select name="status">
                                    <option value="Pending" <?php echo $app['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Under Review" <?php echo $app['status'] === 'Under Review' ? 'selected' : ''; ?>>Under Review</option>
                                    <option value="Approved" <?php echo $app['status'] === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="Rejected" <?php echo $app['status'] === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    <option value="Completed" <?php echo $app['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                </select>
                                <input type="text" name="comments" placeholder="Comment" value="<?php echo htmlspecialchars($app['comments'] ?? ''); ?>">
                                <input type="submit" value="Update" style="width:auto; padding:.65rem 1rem;">
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
