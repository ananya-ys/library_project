<?php
require 'db.php';

$student_id = $_POST["student_id"];
$amount = $_POST["amount"];
$due_date = $_POST["due_date"];

$stmt = $mysqli->prepare("INSERT INTO fees (student_id, amount, due_date) VALUES (?, ?, ?)");
$stmt->bind_param("ids", $student_id, $amount, $due_date);
$stmt->execute();

header("Location: admin_fees.php");
exit;
?>
