<?php
require 'db.php';
session_start();

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $password = trim($_POST["password"]);
    $confirm = trim($_POST["confirm"]);

    // Validation
    if ($name === "" || $password === "" || $confirm === "") {
        $error = "All fields are required.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Insert into DB
        $stmt = $mysqli->prepare("INSERT INTO students (name, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $hashed);

        if ($stmt->execute()) {
            $new_id = $stmt->insert_id;
            $success = "Account created successfully! Your Student ID is: $new_id";
        } else {
            $error = "Error creating account: " . $mysqli->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Student Account</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Create Student Account</h2>

    <?php if ($error): ?>
        <div class="error"><?php echo esc($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="info">
            <?php echo esc($success); ?><br><br>
            <a href="index.php">Go to Login</a>
        </div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="post">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm" required>

        <button type="submit">Create Account</button>
    </form>
    <br>
    <a href="index.php">Already have an account? Login</a>
    <?php endif; ?>

</div>

</body>
</html>
