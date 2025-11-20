<?php
session_start();
require 'db.php';

// Admin credentials (hardcoded)
$ADMIN_USERNAME = "admin";
$ADMIN_PASSWORD = "admin123";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_or_username = trim($_POST["id_or_username"]);
    $password = trim($_POST["password"]);

    /* ========= CHECK ADMIN LOGIN FIRST ========= */
    if ($id_or_username === $ADMIN_USERNAME && $password === $ADMIN_PASSWORD) {
        $_SESSION["admin_logged_in"] = true;
        header("Location: admin_dashboard.php");
        exit;
    }

    /* ========= CHECK STUDENT LOGIN ========= */
    if (ctype_digit($id_or_username)) {  // student ID must be numeric

        $student_id = intval($id_or_username);

        $stmt = $mysqli->prepare("SELECT student_id, name, password FROM students WHERE student_id = ?");
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row["password"])) {
                $_SESSION["student_id"] = $row["student_id"];
                $_SESSION["student_name"] = $row["name"];
                header("Location: dashboard.php");
                exit;
            }
        }
    }

    /* If we reach here → invalid credentials */
    $error = "Invalid ID/Username or Password.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Library Login</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Student ID or Admin Username</label>
        <input type="text" name="id_or_username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <br>
    <p>
        Not a student yet? <a href="signup.php">Create Account</a>
    </p>

</div>

</body>
</html>
