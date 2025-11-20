<?php
require 'db.php';

$id = intval($_GET["id"]);

// Mark request approved
$mysqli->query("UPDATE issue_requests SET status = 'Approved' WHERE request_id = $id");

// Make book unavailable
$mysqli->query("
    UPDATE books 
    SET available = 0 
    WHERE book_id = (SELECT book_id FROM issue_requests WHERE request_id = $id)
");

header("Location: admin_dashboard.php");
exit;
?>
