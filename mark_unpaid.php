<?php
require 'db.php';
$id = $_GET["id"];
$mysqli->query("UPDATE fees SET status='Unpaid' WHERE fee_id=$id");
header("Location: admin_fees.php");
?>
