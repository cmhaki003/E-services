<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'eservices_db';

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

$dbReady = false;

if (@$conn->select_db($dbname)) {
    $dbReady = true;
} else {
    if (!$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname`")) {
        die('Could not create database: ' . $conn->error);
    }

    if (!$conn->select_db($dbname)) {
        die('Could not select database: ' . $conn->error);
    }

    $dbReady = true;
}

if ($dbReady) {
    $check = $conn->query("SHOW TABLES LIKE 'users'");
    if ($check && $check->num_rows === 0) {
        $sqlFile = dirname(__DIR__) . '/database/eservices.sql';
        if (file_exists($sqlFile)) {
            $sql = file_get_contents($sqlFile);
            if (!$conn->multi_query($sql)) {
                die('Could not initialize database schema: ' . $conn->error);
            }

            do {
                if ($result = $conn->store_result()) {
                    $result->free();
                }
            } while ($conn->more_results() && $conn->next_result());
        }
    }

    // Ensure the seeded admin account exists and uses the requested admin password.
    $adminEmail = 'admin@eservices.gov';
    $adminPasswordPlain = 'password';
    $adminPasswordHash = password_hash($adminPasswordPlain, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('SELECT id, password FROM users WHERE email = ?');
    if ($stmt) {
        $stmt->bind_param('s', $adminEmail);
        $stmt->execute();
        $stmt->bind_result($adminId, $currentPasswordHash);
        if ($stmt->fetch()) {
            $stmt->close();
            if (!password_verify($adminPasswordPlain, $currentPasswordHash)) {
                $updateStmt = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
                if ($updateStmt) {
                    $updateStmt->bind_param('si', $adminPasswordHash, $adminId);
                    $updateStmt->execute();
                    $updateStmt->close();
                }
            }
        } else {
            $stmt->close();
            $role = 'admin';
            $firstName = 'System';
            $lastName = 'Administrator';
            $phone = '0000000000';
            $nationalId = 'ADMIN001';
            $insertStmt = $conn->prepare('INSERT INTO users (first_name, last_name, email, phone, national_id, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)');
            if ($insertStmt) {
                $insertStmt->bind_param('sssssss', $firstName, $lastName, $adminEmail, $phone, $nationalId, $adminPasswordHash, $role);
                $insertStmt->execute();
                $insertStmt->close();
            }
        }
    }
}

?>