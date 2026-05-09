<?php
$connect = mysqli_connect("127.0.0.1", "root", "", "voting");

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Connected successfully";
}
?>

