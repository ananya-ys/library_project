<?php
session_start();
require 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit;
}

$student_id = $_SESSION['student_id'];

$stmt = $mysqli->prepare("
    SELECT fee_id, amount, status, due_date 
    FROM fees 
    WHERE student_id = ?
    ORDER BY due_date ASC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$fees = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Fees</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container cute-dashboard">

    <h2>My Fees & Dues</h2>

    <div class="top-buttons">
        <a href="dashboard.php" class="cute-btn soft-btn">Back</a>
        <a href="logout.php" class="cute-btn danger-btn">Logout</a>
    </div>

    <div class="table-container">
        <table>
            <tr>
                <th>Amount</th>
                <th>Status</th>
                <th>Due Date</th>
            </tr>

            <?php while ($row = $fees->fetch_assoc()): ?>
            <tr>
                <td>₹<?php echo esc($row['amount']); ?></td>
                <td><?php echo esc($row['status']); ?></td>
                <td><?php echo esc($row['due_date']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>
