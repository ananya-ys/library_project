<?php
session_start();
require 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_id = $_SESSION['student_id'];
    $book_id = intval($_POST['book_id']);

    // Check if a pending request already exists
    $stmt = $mysqli->prepare("
        SELECT COUNT(*) as c 
        FROM issue_requests 
        WHERE student_id = ? AND book_id = ? AND status = 'Pending'
    ");
    $stmt->bind_param("ii", $student_id, $book_id);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['c'];
    $stmt->close();

    if ($count > 0) {
        header("Location: dashboard.php?msg=" . urlencode("You already requested this book."));
        exit;
    }

    // Insert new request
    $stmt = $mysqli->prepare("INSERT INTO issue_requests (student_id, book_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $student_id, $book_id);

    if ($stmt->execute()) {
        header("Location: dashboard.php?msg=" . urlencode("Request submitted successfully."));
        exit;
    } else {
        header("Location: dashboard.php?msg=" . urlencode("Error submitting request."));
        exit;
    }
}

header("Location: dashboard.php");
exit;
?>
