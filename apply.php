<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireCitizen();

$message = '';
$messageType = '';

$userId = $_SESSION['user_id'];
$servicesResult = $conn->query('SELECT * FROM services');
$services = [];
while ($service = $servicesResult->fetch_assoc()) {
    $services[] = $service;
}

$selectedServiceId = (int)($_POST['service_id'] ?? 0);
$selectedServiceRequirements = [];
foreach ($services as $service) {
    if ((int)$service['id'] === $selectedServiceId) {
        $selectedServiceRequirements = array_filter(array_map('trim', explode(',', $service['requirements'])));
        break;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid form submission (CSRF token).';
        $messageType = 'error';
    } else {
    $serviceId = $selectedServiceId;
    $targetDir = 'uploads/';
    $storedFiles = [];
    $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];

    if ($serviceId <= 0) {
        $message = 'Please choose a service.';
        $messageType = 'error';
    } elseif (empty($selectedServiceRequirements)) {
        $message = 'Service requirements are missing.';
        $messageType = 'error';
    } elseif (!isset($_FILES['documents'])) {
        $message = 'Please upload all required documents.';
        $messageType = 'error';
    } else {
        $uploadedFiles = $_FILES['documents'];
        $requiredCount = count($selectedServiceRequirements);
        $actualCount = count(array_filter($uploadedFiles['name'], fn($name) => $name !== ''));

        if ($actualCount !== $requiredCount) {
            $message = 'Please upload all required documents.';
            $messageType = 'error';
        } else {
            $maxFileSize = 5 * 1024 * 1024; // 5MB
            $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png'];

            for ($i = 0; $i < $requiredCount; $i++) {
                $error = $uploadedFiles['error'][$i];
                $tmpName = $uploadedFiles['tmp_name'][$i];
                $name = basename($uploadedFiles['name'][$i]);

                if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($tmpName)) {
                    $message = 'Please choose a file for each required document.';
                    $messageType = 'error';
                    break;
                }

                $fileSize = filesize($tmpName);
                if ($fileSize > $maxFileSize) {
                    $message = 'Each file must be smaller than 5MB.';
                    $messageType = 'error';
                    break;
                }

                $mime = mime_content_type($tmpName) ?: '';
                if (!in_array($mime, $allowedMimes, true)) {
                    $message = 'Only PDF and image files (JPG, PNG) are allowed.';
                    $messageType = 'error';
                    break;
                }

                $fileExtension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (!in_array($fileExtension, $allowedExtensions, true)) {
                    $message = 'Only PDF, JPG, JPEG, and PNG files are allowed.';
                    $messageType = 'error';
                    break;
                }

                $uniqueName = uniqid('doc_', true) . '.' . $fileExtension;
                $destination = $targetDir . $uniqueName;
                if (!move_uploaded_file($tmpName, $destination)) {
                    $message = 'File upload failed.';
                    $messageType = 'error';
                    break;
                }

                $storedFiles[] = $uniqueName;
            }
        }
    }

    if ($messageType !== 'error') {
        $stmt = $conn->prepare('INSERT INTO applications (user_id, service_id, status) VALUES (?, ?, "Pending")');
        $stmt->bind_param('ii', $userId, $serviceId);
        if ($stmt->execute()) {
            $applicationId = $stmt->insert_id;
            $docStmt = $conn->prepare('INSERT INTO documents (application_id, file_name) VALUES (?, ?)');
            foreach ($storedFiles as $file) {
                $docStmt->bind_param('is', $applicationId, $file);
                $docStmt->execute();
            }
            $message = 'Application submitted successfully.';
            $messageType = 'success';
        } else {
            foreach ($storedFiles as $file) {
                @unlink($targetDir . $file);
            }
            $message = 'Could not submit application.';
            $messageType = 'error';
        }
    }
}
}

include 'includes/header.php';
?>

<main class="container page">
    <div class="form-card">
        <h1>Apply for a Service</h1>
        <?php if ($message !== ''): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCsrfToken()); ?>">
            <input type="hidden" name="MAX_FILE_SIZE" value="5242880">
            <label for="service_id">Select Service</label>
            <select id="service_id" name="service_id" required>
                <option value="">Choose a service</option>
                <?php foreach ($services as $service): ?>
                    <option value="<?php echo $service['id']; ?>" data-requirements="<?php echo htmlspecialchars($service['requirements'], ENT_QUOTES); ?>" <?php echo (int)$service['id'] === $selectedServiceId ? 'selected' : ''; ?>><?php echo htmlspecialchars($service['service_name']); ?></option>
                <?php endforeach; ?>
            </select>
            <div id="service-requirements" class="service-requirements" style="display:none; margin-bottom:1rem;">
                <p><strong>Required documents:</strong></p>
                <ul id="requirements-list"></ul>
            </div>
            <div id="requirement-inputs">
                <?php if (!empty($selectedServiceRequirements)): ?>
                    <?php foreach ($selectedServiceRequirements as $requirement): ?>
                        <label class="requirement-upload">
                            <span>Upload <?php echo htmlspecialchars($requirement); ?></span>
                            <input type="file" name="documents[]" accept=".pdf,.jpg,.jpeg,.png" required>
                        </label>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <input type="submit" value="Submit Application">
        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
