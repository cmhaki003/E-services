<?php
$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    echo "DB conn error: " . $conn->connect_error . "\n";
    exit(1);
}
if (!@$conn->select_db("eservices_db")) {
    echo "cannot select db\n";
    exit(1);
}
$res = $conn->query("SELECT id, email, role, password FROM users WHERE email='admin@eservices.gov'");
if (!$res) {
    echo "query err: " . $conn->error . "\n";
    exit(1);
}
while ($row = $res->fetch_assoc()) {
    echo implode('|', $row) . "\n";
}
if ($res->num_rows === 0) {
    echo "NOT FOUND\n";
}
