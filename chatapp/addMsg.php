<?php
session_start();
include "db.php";

$msg = $_GET["msg"];

// Call FastAPI ML model
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/predict');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["text" => $msg]));

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
$category = $result['category'] ?? "Normal";

$phone = $_SESSION["phone"];
$query = "SELECT uname FROM users WHERE phone='$phone'";
$res = mysqli_query($db, $query);
$row = mysqli_fetch_assoc($res);
$uname = $row["uname"] ?? "Anonymous";

if ($category === "Hate") {
    $insert = "INSERT INTO hate_msg (phone, msg, uname, category) VALUES ('$phone', '$msg', '$uname', 'Hate')";
    mysqli_query($db, $insert);
    echo "BLOCKED";
} else {
    $insert = "INSERT INTO msg (phone, msg, uname, category) VALUES ('$phone', '$msg', '$uname', '$category')";
    mysqli_query($db, $insert);
    echo $category === "Offensive" ? "OFFENSIVE" : "NORMAL";
}
?>
