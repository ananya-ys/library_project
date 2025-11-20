<?php
// register_student.php (run only once to create demo student)
require 'db.php';

$name = 'Demo Student';
$plain_password = 'password123';
$hashed = password_hash($plain_password, PASSWORD_DEFAULT);

$stmt = $mysqli->prepare("INSERT INTO students (name, password) VALUES (?, ?)");
$stmt->bind_param('ss', $name, $hashed);

if ($stmt->execute()) {
    echo "Demo student created successfully!<br><br>";
    echo "👉 Student ID: " . $stmt->insert_id . "<br>";
    echo "👉 Password: password123<br><br>";
    echo "Use this Student ID + password to login.";
} else {
    echo "Error: " . $mysqli->error;
}

$stmt->close();
?>
