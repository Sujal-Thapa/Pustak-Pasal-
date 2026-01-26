<html>
<head>
  <title>Register - Pustak Pasal</title>
  <link rel="stylesheet" href="css/register.css">
  <link rel="stylesheet" href="cass.css">
 
</head>
<body>
<div class="register-box">
  <img class="logo" src="images/final.png" alt="Logo" />
  <h2>Create Account</h2>
  
  <form action="register.php" method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required />
    <input type="email" name="email" placeholder="Email"  required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
    title="Please enter a valid email address (e.g., user@example.com)"/>
    <input type="text" name="username" placeholder="Username" required />
    <input type="password" name="password" placeholder="Password" required />
    
    <button type="submit">Register</button>
  </form>

  <div class="login-link">
    Already have an account? <a href="login.php">Login</a>
  </div>
</div>
</body>
</html>

<?php
session_start();
$host = "localhost";
$dbuser = "root";
$dbpass = ""; 
$dbname = "pustak_pasal";

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $plain_password = $_POST['password'];
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$plain_password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration Successful!'); window.location.href='login.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
