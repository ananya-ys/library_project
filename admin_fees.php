<?php
session_start();
require 'db.php';

if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit;
}

$students = $mysqli->query("SELECT student_id, name FROM students ORDER BY student_id ASC");

$fee_list = $mysqli->query("
    SELECT f.fee_id, f.amount, f.status, f.due_date, 
           s.name AS student_name 
    FROM fees f
    JOIN students s ON f.student_id = s.student_id
    ORDER BY f.due_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Fees</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container cute-dashboard">

    <h2>Manage Student Fees</h2>

    <div class="top-buttons">
        <a href="admin_dashboard.php" class="cute-btn soft-btn">Back</a>
        <a href="admin_logout.php" class="cute-btn danger-btn">Logout</a>
    </div>

    <h3>Add New Fee</h3>

    <form method="post" action="add_fee.php" class="fee-form">

        <label>Student</label>
        <select name="student_id" required>
            <?php while ($s = $students->fetch_assoc()): ?>
                <option value="<?= $s['student_id'] ?>">
                    <?= esc($s['name']) ?> (ID: <?= $s['student_id'] ?>)
                </option>
            <?php endwhile; ?>
        </select>

        <label>Amount (₹)</label>
        <input type="number" name="amount" step="0.01" required>

        <label>Due Date</label>
        <input type="date" name="due_date" required>

        <button type="submit">Add Fee</button>
    </form>

    <h3>All Fees</h3>

    <div class="table-container">
        <table>
            <tr>
                <th>Student</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Action</th>
            </tr>

            <?php while ($row = $fee_list->fetch_assoc()): ?>
            <tr>
                <td><?= esc($row['student_name']) ?></td>
                <td>₹<?= esc($row['amount']) ?></td>
                <td><?= esc($row['status']) ?></td>
                <td><?= esc($row['due_date']) ?></td>
                <td>
                    <?php if ($row['status'] === "Unpaid"): ?>
                        <a class="cute-btn soft-btn" href="mark_paid.php?id=<?= $row['fee_id'] ?>">Mark Paid</a>
                    <?php else: ?>
                        <a class="cute-btn danger-btn" href="mark_unpaid.php?id=<?= $row['fee_id'] ?>">Mark Unpaid</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>
