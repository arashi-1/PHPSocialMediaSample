<?php
session_start();
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/classes/User.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $conn = $db->getConnection();
    $user = new User($conn);

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $dbUser = $user->findByEmail($email);

    if ($dbUser && password_verify($password, $dbUser['password'])) {
        // Login success
        $_SESSION['user_id'] = $dbUser['id'];
        $_SESSION['fullname'] = $dbUser['fullname'];
        $_SESSION['email'] = $dbUser['email'];

        header("Location: profile.php");
        exit;
    } else {
        $message = "❌ Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>
  <div class="auth-container">
    <h1>Social Network</h1>
    <h2>Login</h2>
    <form method="post" action="login.php">
      <input type="email" name="email" placeholder="Enter Email" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <button type="submit" name="login" class="btn">Login</button>
    </form>
    <p class="switch-link">New User? <a href="signup.php">Sign up</a></p>
  </div>
</body>
</html>