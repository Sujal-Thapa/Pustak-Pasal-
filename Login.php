<?php
session_start();
$host = "localhost";
$dbuser = "root";
$dbpass = ""; 
$dbname = "pustak_pasal";

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);
$error_message = "";



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];  // <-- stores form data into php variables
    $email    = $_POST['email'];
    $password = $_POST['password'];
 
    $sql = "SELECT * FROM users WHERE username='$username' AND email='$email' AND password='$password' LIMIT 1";
    $result = $conn->query($sql);

  if ($result->num_rows > 0) {
      $user = $result->fetch_assoc();              // <-- get the row
      // Set user session
      $_SESSION['logged_in'] = true;
      $_SESSION['user_id']  = $user['id'];         // <-- store user id
      $_SESSION['username'] = $user['username'];
      $_SESSION['email']    = $user['email'];
      $_SESSION['user_type'] = 'user';
      header("Location: index.php");
      exit(); 
  } else {
      $error_message = "It isn't in database. Access Denied.";
  }
}

?>
<html>
<head>
  <title>Login - Pustak Pasal</title>
  <link rel="stylesheet" href="css/loginpage.css">
  <style>
    
  </style>
</head>
<body>

  <div class="login-box">
    <img class="logo" src="images/final.png" alt="Logo" />
    <h2>Pustak Pasal Login</h2>

    <?php if ($error_message): ?>
        <div class="warning"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required />
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Password" required />
        
        <button type="submit">Login</button>
    </form>

    <div class="register-link">
      Don’t have an account? <a href="register.php">Register</a>
    </div>
  </div>

</body>
</html>
