<?php
session_start();
include "db.php";

// Only fetch messages that are not 'Hate'
$q = "SELECT * FROM msg ORDER BY id ASC";
if ($rq = mysqli_query($db, $q)) {
  if (mysqli_num_rows($rq) > 0) {
    while ($data = mysqli_fetch_assoc($rq)) {
      $class = ($data["phone"] === $_SESSION["phone"]) ? "sender" : "";
      echo '<p class="'.$class.'">';
      echo '<span>' . htmlspecialchars($data["uname"]) . '</span> ';
      echo htmlspecialchars($data["msg"]);
      echo '</p>';
    }
  } else {
    echo "<h3>Chat is empty at this moment!!</h3>";
  }
}
?>
