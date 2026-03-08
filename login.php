<?php
session_start();
$error = "";
$message = $_GET['msg'] ?? ''; // catch logout message

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Fixed credentials (developer-defined)
    if ($username === "admin" && $password === "admin123") {
         $_SESSION['user_id'] = 1;
    header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <h2>Library Login</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p class="error"><?php echo $error; ?></p>
    <?php if($message == 'logout'): ?>
        <p class="success"></p>
    <?php endif; ?>
</div>

</body>
</html>
