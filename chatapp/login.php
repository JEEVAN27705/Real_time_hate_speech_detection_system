<?php
include "db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $phone = $_POST["phone"];

    $q = "SELECT * FROM `users` WHERE uname='$name' AND phone='$phone'";
    $rq = mysqli_query($db, $q);

    if ($rq && mysqli_num_rows($rq) == 1) {
        $_SESSION["userName"] = $name;
        $_SESSION["phone"] = $phone;
        header("location: index.php");
        exit();
    } else {
        echo "<script>alert('Invalid credentials. Try again or register.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - ChatRoom</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/login.css">
</head>
<body>
  <h1>ChatRoom</h1>
  <div class="login">
    <h2>Login</h2>
    <p>Please enter your name and phone number to login.</p>
    <form method="post">
      <label for="name">User Name</label>
      <input type="text" name="name" id="name" required placeholder="Enter your name">

      <label for="phone">Phone Number</label>
      <input type="number" name="phone" id="phone" required placeholder="With country code">

      <button type="submit" name="login">Login</button>
    </form>
    <p style="text-align: center; margin-top: 1rem;">
      Don't have an account? <a href="register.php">Register here</a>
    </p>
  </div>
</body>
</html>
