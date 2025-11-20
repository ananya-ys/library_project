<?php
session_start();
require 'db.php';

if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit;
}

$query = "
    SELECT r.request_id, r.status, r.request_time, 
           s.name AS student_name,
           b.title AS book_title
    FROM issue_requests r
    JOIN students s ON r.student_id = s.student_id
    JOIN books b ON r.book_id = b.book_id
    ORDER BY r.request_time DESC
";

$requests = $mysqli->query($query);

function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container cute-dashboard">

    <h2>Admin Dashboard</h2>

    <div class="top-buttons">
        <a href="admin_logout.php" class="cute-btn danger-btn">Logout</a>
        <a href="admin_fees.php" class="cute-btn soft-btn">Manage Fees</a>
    </div>

    <h3>Student Book Requests</h3>

    <div class="table-container">
        <table>
            <tr>
                <th>Student</th>
                <th>Book</th>
                <th>Status</th>
                <th>Requested At</th>
                <th>Action</th>
            </tr>

            <?php while ($row = $requests->fetch_assoc()): ?>
            <tr>
                <td><?= esc($row['student_name']) ?></td>
                <td><?= esc($row['book_title']) ?></td>
                <td><?= esc($row['status']) ?></td>
                <td><?= esc($row['request_time']) ?></td>

                <td>
                    <?php if ($row['status'] === "Pending"): ?>
                        <a href="approve.php?id=<?= $row['request_id'] ?>" class="cute-btn soft-btn">Approve</a>
                        <a href="reject.php?id=<?= $row['request_id'] ?>" class="cute-btn danger-btn">Reject</a>
                    <?php else: ?>
                        <em>Completed</em>
                    <?php endif; ?>
                </td>

            </tr>
            <?php endwhile; ?>

        </table>
    </div>

</div>

</body>
</html>

