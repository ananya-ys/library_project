<?php
session_start();
require 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit;
}

$student_name = $_SESSION["student_name"];

// Fetch available books
$result = $mysqli->query("SELECT * FROM books ORDER BY book_id ASC");

// Escape function
function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container cute-dashboard">

    <h2>Welcome, <?= esc($student_name) ?></h2>

    <div class="top-buttons">
        <a href="logout.php" class="cute-btn danger-btn">Logout</a>
        <a href="my_requests.php" class="cute-btn soft-btn">My Requests</a>
        <a href="my_fees.php" class="cute-btn soft-btn">My Fees</a>
    </div>

    <h3>Available Books</h3>

    <div class="table-container">
        <table>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Available</th>
                <th>Action</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= esc($row['title']) ?></td>
                    <td><?= esc($row['author']) ?></td>
                    <td><?= esc($row['category']) ?></td>
                    <td><?= $row['available'] ? "Yes" : "No" ?></td>

                    <td>
                        <?php if ($row['available']): ?>
                            <form method="post" action="request.php">
                                <input type="hidden" name="book_id" value="<?= $row['book_id'] ?>">
                                <button class="request-btn" type="submit">Request Issue</button>
                            </form>
                        <?php else: ?>
                            <em>Not Available</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>

        </table>
    </div>

</div>

</body>
</html>
