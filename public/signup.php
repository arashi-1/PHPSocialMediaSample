<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/classes/User.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $conn = $db->getConnection();
    $user = new User($conn);

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $age = intval($_POST['age']);
    $profilePic = $_FILES['profile_pic'];

    // Validate inputs
    if (empty($fullname) || empty($email) || empty($password) || empty($age)) {
        $message = "⚠️ All fields are required.";
    } elseif ($user->findByEmail($email)) {
        $message = "⚠️ Email already exists.";
    } else {
        // Handle profile picture upload
        $picName = null;
        if ($profilePic['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (in_array($profilePic['type'], $allowedTypes) && $profilePic['size'] < 2*1024*1024) {
                $ext = pathinfo($profilePic['name'], PATHINFO_EXTENSION);
                $picName = uniqid() . "." . $ext;
                $dest = __DIR__ . "/assets/uploads/" . $picName;
                move_uploaded_file($profilePic['tmp_name'], $dest);
            } else {
                $message = "⚠️ Invalid profile picture.";
            }
        }

        if (empty($message)) {
            $userCreated = $user->create($fullname, $email, $password, $age, $picName);
            if ($userCreated) {
                $message = "✅ Signup successful! You can now <a href='login.php'>login</a>.";
            } else {
                $message = "❌ Signup failed, try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Signup</title>
  <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>
  <div class="auth-container">
    <h1>Social Network</h1>
    <h2>Sign Up</h2>
    <form method="post" action="signup.php">
      <input type="text" name="fullname" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" placeholder="Create Password" required>
      <input type="number" name="age" placeholder="Age" required>
      <button type="submit" name="signup" class="btn">Sign Up</button>
    </form>
    <p class="switch-link">Already have an account? <a href="login.php">Login</a></p>
  </div>
</body>
</html>