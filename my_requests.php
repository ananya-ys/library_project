<?php
session_start();
require 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit;
}

$student_id = $_SESSION['student_id'];

$stmt = $mysqli->prepare("
    SELECT r.request_id, r.status, r.request_time, b.title, b.author
    FROM issue_requests r
    JOIN books b ON r.book_id = b.book_id
    WHERE r.student_id = ?
    ORDER BY r.request_time DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$requests = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Requests</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>My Book Requests</h2>

    <a class="link-right" href="dashboard.php">Back</a>
    <a class="link-right danger" href="logout.php">Logout</a>

    <table>
        <tr>
            <th>Book</th>
            <th>Author</th>
            <th>Status</th>
            <th>Requested At</th>
        </tr>

        <?php while ($row = $requests->fetch_assoc()): ?>
        <tr>
            <td><?php echo esc($row['title']); ?></td>
            <td><?php echo esc($row['author']); ?></td>
            <td><?php echo esc($row['status']); ?></td>
            <td><?php echo esc($row['request_time']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
