<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

if (isLoggedIn()) {
    $redirect = ($_SESSION['role'] === 'admin') ? 'admin/dashboard.php' : 'dashboard.php';
    header('Location: ' . $redirect);
    exit;
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid form submission (CSRF token).';
        $messageType = 'error';
    } else {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $message = 'Please enter both email and password.';
        $messageType = 'error';
    } else {
        $stmt = $conn->prepare('SELECT id, first_name, last_name, password, role FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['first_name'] . ' ' . $user['last_name'];
            $redirect = ($user['role'] === 'admin') ? 'admin/dashboard.php' : 'dashboard.php';
            header('Location: ' . $redirect);
            exit;
        } else {
            $message = 'Invalid email or password.';
            $messageType = 'error';
        }
    }
    }
}

include 'includes/header.php';
?>

<main class="container page">
    <div class="form-card">
        <h1>Login to e-Services</h1>
        <?php if ($message !== ''): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCsrfToken()); ?>">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
            <input type="submit" value="Login">
        </form>
        <p>No account yet? <a href="register.php">Register</a></p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
