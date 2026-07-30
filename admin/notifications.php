<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = (int)($_POST['user_id'] ?? 0);
    $message = trim($_POST['message'] ?? '');
    if ($userId > 0 && $message !== '') {
        $stmt = $conn->prepare('INSERT INTO notifications (user_id, message) VALUES (?, ?)');
        $stmt->bind_param('is', $userId, $message);
        $stmt->execute();
    }
}

$users = $conn->query('SELECT id, first_name, last_name FROM users WHERE role = "citizen" ORDER BY first_name');
include '../includes/header.php';
?>

<main class="container page">
    <h1>Send Notifications</h1>
    <div class="card">
        <form method="post">
            <label>Select Citizen</label>
            <select name="user_id" required>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></option>
                <?php endwhile; ?>
            </select>
            <label>Message</label>
            <textarea name="message" required></textarea>
            <input type="submit" value="Send Notification">
        </form>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
