<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireCitizen();

include 'includes/header.php';

$userId = $_SESSION['user_id'];
$applications = $conn->prepare('SELECT a.id, s.service_name, a.status, a.submission_date FROM applications a JOIN services s ON a.service_id = s.id WHERE a.user_id = ? ORDER BY a.submission_date DESC');
$applications->bind_param('i', $userId);
$applications->execute();
$result = $applications->get_result();
?>

<main class="container page">
    <h1>Track Your Applications</h1>
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Application #</th>
                    <th>Service</th>
                    <th>Submission Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($app = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $app['id']; ?></td>
                        <td><?php echo htmlspecialchars($app['service_name']); ?></td>
                        <td><?php echo htmlspecialchars($app['submission_date']); ?></td>
                        <td><?php echo htmlspecialchars($app['status']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
