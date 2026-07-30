<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireCitizen();

$userId = $_SESSION['user_id'];
$message = '';
$messageType = '';

function validatePasswordStrength($password) {
    return preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $password);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid form submission (CSRF token).';
        $messageType = 'error';
    } else {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $message = 'Please fill in all password fields.';
            $messageType = 'error';
        } elseif ($newPassword !== $confirmPassword) {
            $message = 'New password and confirmation do not match.';
            $messageType = 'error';
        } elseif (!validatePasswordStrength($newPassword)) {
            $message = 'Password must be at least 8 characters and include uppercase, lowercase, a number, and a special character.';
            $messageType = 'error';
        } else {
            $stmt = $conn->prepare('SELECT password FROM users WHERE id = ?');
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$result || !password_verify($currentPassword, $result['password'])) {
                $message = 'Current password is incorrect.';
                $messageType = 'error';
            } else {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $updateStmt = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
                $updateStmt->bind_param('si', $hashedPassword, $userId);
                if ($updateStmt->execute()) {
                    $message = 'Password changed successfully.';
                    $messageType = 'success';
                } else {
                    $message = 'Could not update password. Please try again.';
                    $messageType = 'error';
                }
                $updateStmt->close();
            }
        }
    }
}

include 'includes/header.php';
?>

<main class="container page">
    <div class="form-card">
        <h1>Change Password</h1>
        <?php if ($message !== ''): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCsrfToken()); ?>">
            <label for="current_password">Current Password</label>
            <input id="current_password" name="current_password" type="password" required>
            <label for="new_password">New Password</label>
            <input id="new_password" name="new_password" type="password" required>
            <label for="confirm_password">Confirm New Password</label>
            <input id="confirm_password" name="confirm_password" type="password" required>
            <input type="submit" value="Change Password">
        </form>
        <p>Password must be at least 8 characters long and include uppercase, lowercase, a number, and a special character.</p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
