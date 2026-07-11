<?php
include "db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $phone = $_POST["phone"];

    // Check if user already exists
    $check = "SELECT * FROM `users` WHERE phone='$phone'";
    $checkResult = mysqli_query($db, $check);

    if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('User already exists. Please login instead.');</script>";
    } else {
        // Insert new user
        $q = "INSERT INTO `users` (`uname`, `phone`) VALUES ('$name', '$phone')";
        $rq = mysqli_query($db, $q);

        if ($rq) {
            $_SESSION["userName"] = $name;
            $_SESSION["phone"] = $phone;
            header("location: index.php");
            exit();
        } else {
            echo "<script>alert('Registration failed. Please try again.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - ChatRoom</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/login.css">
</head>
<body>
  <h1>ChatRoom</h1>
  <div class="login">
    <h2>Register</h2>
    <p>Create your account to start chatting.</p>
    <form method="post">
      <label for="name">User Name</label>
      <input type="text" name="name" id="name" required placeholder="Choose a name">

      <label for="phone">Phone Number</label>
      <input type="number" name="phone" id="phone" required placeholder="With country code">

      <button type="submit" name="register">Register</button>
    </form>
    <p style="text-align: center; margin-top: 1rem;">
      Already have an account? <a href="login.php">Login here</a>
    </p>
  </div>
</body>
</html>
