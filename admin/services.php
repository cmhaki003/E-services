<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireAdmin();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['service_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $requirements = trim($_POST['requirements'] ?? '');
        $stmt = $conn->prepare('INSERT INTO services (service_name, description, requirements) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $description, $requirements);
        $stmt->execute();
        $message = 'Service added.';
        $messageType = 'success';
    } elseif ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['service_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $requirements = trim($_POST['requirements'] ?? '');
        $stmt = $conn->prepare('UPDATE services SET service_name = ?, description = ?, requirements = ? WHERE id = ?');
        $stmt->bind_param('sssi', $name, $description, $requirements, $id);
        $stmt->execute();
        $message = 'Service updated.';
        $messageType = 'success';
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM services WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $message = 'Service deleted.';
        $messageType = 'success';
    }
}

$services = $conn->query('SELECT * FROM services ORDER BY id DESC');
include '../includes/header.php';
?>

<main class="container page">
    <h1>Manage Services</h1>
    <?php if ($message !== ''): ?>
        <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card">
        <h3>Add New Service</h3>
        <form method="post">
            <input type="hidden" name="action" value="add">
            <label>Service Name</label>
            <input name="service_name" required>
            <label>Description</label>
            <textarea name="description" required></textarea>
            <label>Requirements</label>
            <textarea name="requirements" required></textarea>
            <input type="submit" value="Add Service">
        </form>
    </div>

    <div class="card" style="margin-top:1rem;">
        <h3>Existing Services</h3>
        <table class="table">
            <thead>
                <tr><th>Name</th><th>Description</th><th>Requirements</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php while ($service = $services->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($service['service_name']); ?></td>
                        <td><?php echo htmlspecialchars($service['description']); ?></td>
                        <td><?php echo htmlspecialchars($service['requirements']); ?></td>
                        <td>
                            <form method="post" style="display:flex; gap:.5rem; flex-wrap:wrap;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
                                <input type="submit" value="Delete" style="width:auto; padding:.6rem .8rem;">
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
