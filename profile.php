<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireCitizen();

$userId = $_SESSION['user_id'];
$message = '';
$messageType = '';

$stmt = $conn->prepare('SELECT first_name, last_name, email, phone, national_id FROM users WHERE id = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    $updateStmt = $conn->prepare('UPDATE users SET first_name = ?, last_name = ?, phone = ? WHERE id = ?');
    $updateStmt->bind_param('sssi', $firstName, $lastName, $phone, $userId);
    if ($updateStmt->execute()) {
        $message = 'Profile updated successfully.';
        $messageType = 'success';
        $user['first_name'] = $firstName;
        $user['last_name'] = $lastName;
        $user['phone'] = $phone;
    } else {
        $message = 'Could not update profile.';
        $messageType = 'error';
    }
}

include 'includes/header.php';
?>

<main class="container page">
    <div class="form-card">
        <h1>My Profile</h1>
        <?php if ($message !== ''): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-row">
                <div>
                    <label for="first_name">First Name</label>
                    <input id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                </div>
                <div>
                    <label for="last_name">Last Name</label>
                    <input id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                </div>
            </div>
            <label for="email">Email</label>
            <input id="email" type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
            <label for="phone">Phone Number</label>
            <input id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
            <label for="national_id">National ID</label>
            <input id="national_id" value="<?php echo htmlspecialchars($user['national_id']); ?>" disabled>
            <input type="submit" value="Update Profile">
        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
