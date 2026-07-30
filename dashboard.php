<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireCitizen();

include 'includes/header.php';

$userId = $_SESSION['user_id'];

$applicationsStmt = $conn->prepare('SELECT COUNT(*) AS total_apps FROM applications WHERE user_id = ?');
$applicationsStmt->bind_param('i', $userId);
$applicationsStmt->execute();
$totalApps = $applicationsStmt->get_result()->fetch_assoc()['total_apps'];

$pendingStmt = $conn->prepare('SELECT COUNT(*) AS count FROM applications WHERE user_id = ? AND status = "Pending"');
$pendingStmt->bind_param('i', $userId);
$pendingStmt->execute();
$pendingApps = $pendingStmt->get_result()->fetch_assoc()['count'];

$approvedStmt = $conn->prepare('SELECT COUNT(*) AS count FROM applications WHERE user_id = ? AND status = "Approved"');
$approvedStmt->bind_param('i', $userId);
$approvedStmt->execute();
$approvedApps = $approvedStmt->get_result()->fetch_assoc()['count'];

$rejectedStmt = $conn->prepare('SELECT COUNT(*) AS count FROM applications WHERE user_id = ? AND status = "Rejected"');
$rejectedStmt->bind_param('i', $userId);
$rejectedStmt->execute();
$rejectedApps = $rejectedStmt->get_result()->fetch_assoc()['count'];

$notificationsStmt = $conn->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
$notificationsStmt->bind_param('i', $userId);
$notificationsStmt->execute();
$notifications = $notificationsStmt->get_result();
?>

<main class="container page">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
    <p>Manage your government service requests from one place.</p>

    <div class="stats">
        <div class="stat-card"><strong><?php echo $totalApps; ?></strong><br>Submitted Applications</div>
        <div class="stat-card"><strong><?php echo $pendingApps; ?></strong><br>Pending</div>
        <div class="stat-card"><strong><?php echo $approvedApps; ?></strong><br>Approved</div>
        <div class="stat-card"><strong><?php echo $rejectedApps; ?></strong><br>Rejected</div>
    </div>

    <div class="card-grid">
        <div class="card">
            <h3>Quick Actions</h3>
            <p><a class="btn btn-primary" href="apply.php">Apply</a> <a class="btn btn-secondary" href="track.php">Track</a> <a class="btn btn-secondary" href="profile.php">Profile</a></p>
        </div>
        <div class="card">
            <h3>Latest Notifications</h3>
            <ul>
                <?php while ($note = $notifications->fetch_assoc()): ?>
                    <li><?php echo htmlspecialchars($note['message']); ?></li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
