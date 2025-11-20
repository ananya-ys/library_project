<?php
require 'db.php';

$id = intval($_GET["id"]);

// find book for this request
$book_id = $mysqli->query("SELECT book_id FROM issue_requests WHERE request_id = $id")
                  ->fetch_assoc()['book_id'];

// set request status
$mysqli->query("UPDATE issue_requests SET status='Rejected' WHERE request_id=$id");

// make book available again
$mysqli->query("UPDATE books SET available=1 WHERE book_id=$book_id");

header("Location: admin_dashboard.php");
exit;
?>
