<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid form submission (CSRF token).';
        $messageType = 'error';
    } else {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $nationalId = trim($_POST['national_id'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($firstName === '' || $lastName === '' || $email === '' || $phone === '' || $nationalId === '' || $password === '' || $confirmPassword === '') {
        $message = 'Please fill in all fields.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';
    } elseif ($password !== $confirmPassword) {
        $message = 'Passwords do not match.';
        $messageType = 'error';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? OR national_id = ?');
        $stmt->bind_param('ss', $email, $nationalId);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = 'An account already exists with that email or national ID.';
            $messageType = 'error';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = 'citizen';
            $insertStmt = $conn->prepare('INSERT INTO users (first_name, last_name, email, phone, national_id, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $insertStmt->bind_param('sssssss', $firstName, $lastName, $email, $phone, $nationalId, $hashedPassword, $role);
            if ($insertStmt->execute()) {
                $message = 'Registration successful. Please log in.';
                $messageType = 'success';
            } else {
                $message = 'Registration failed. Please try again.';
                $messageType = 'error';
            }
        }
        $stmt->close();
    }
    }
}

include 'includes/header.php';
?>

<main class="container page">
    <div class="form-card">
        <h1>Create an account</h1>
        <?php if ($message !== ''): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCsrfToken()); ?>">
            <div class="form-row">
                <div>
                    <label for="first_name">First Name</label>
                    <input id="first_name" name="first_name" required>
                </div>
                <div>
                    <label for="last_name">Last Name</label>
                    <input id="last_name" name="last_name" required>
                </div>
            </div>
            <div class="form-row">
                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" required>
                </div>
                <div>
                    <label for="phone">Phone Number</label>
                    <input id="phone" name="phone" required>
                </div>
            </div>
            <label for="national_id">National ID</label>
            <input id="national_id" name="national_id" required>
            <div class="form-row">
                <div>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required>
                </div>
                <div>
                    <label for="confirm_password">Confirm Password</label>
                    <input id="confirm_password" name="confirm_password" type="password" required>
                </div>
            </div>
            <input type="submit" value="Register">
        </form>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
