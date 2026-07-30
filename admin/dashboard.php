<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireAdmin();

include '../includes/header.php';

$totalUsers = $conn->query('SELECT COUNT(*) AS count FROM users')->fetch_assoc()['count'];
$totalApplications = $conn->query('SELECT COUNT(*) AS count FROM applications')->fetch_assoc()['count'];
$pendingApplications = $conn->query('SELECT COUNT(*) AS count FROM applications WHERE status = "Pending"')->fetch_assoc()['count'];
$approvedApplications = $conn->query('SELECT COUNT(*) AS count FROM applications WHERE status = "Approved"')->fetch_assoc()['count'];
$rejectedApplications = $conn->query('SELECT COUNT(*) AS count FROM applications WHERE status = "Rejected"')->fetch_assoc()['count'];
?>

<main class="container page">
    <h1>Administrator Dashboard</h1>
    <p>Manage applications, services, and users.</p>

    <div class="stats">
        <div class="stat-card"><strong><?php echo $totalUsers; ?></strong><br>Total Users</div>
        <div class="stat-card"><strong><?php echo $totalApplications; ?></strong><br>Total Applications</div>
        <div class="stat-card"><strong><?php echo $pendingApplications; ?></strong><br>Pending</div>
        <div class="stat-card"><strong><?php echo $approvedApplications; ?></strong><br>Approved</div>
        <div class="stat-card"><strong><?php echo $rejectedApplications; ?></strong><br>Rejected</div>
    </div>

    <div class="card-grid">
        <div class="card">
            <h3>Admin Actions</h3>
            <p><a class="btn btn-primary" href="applications.php">Manage Applications</a></p>
            <p><a class="btn btn-secondary" href="services.php">Manage Services</a></p>
            <p><a class="btn btn-secondary" href="users.php">Manage Users</a></p>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
