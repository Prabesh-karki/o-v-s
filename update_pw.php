<?php
include('api/connect.php');
$new_hashed_password = '$2y$10$FqM39LQvlXC70UPtw/loCeWVql6AQoPlNLL.BSCb29fzLT9sShVB6'; 
$new_username = 'prabesh'; 
$current_username = 'ram'; 

//  admin password and username
$update_password_query = "UPDATE admin SET password_hash='$new_hashed_password' WHERE username='$current_username'";

if (mysqli_query($connect, $update_password_query)) {
    echo "Admin password updated successfully.<br>";
} else {
    echo "Error updating admin password: " . mysqli_error($connect) . "<br>";
}

$update_username_query = "UPDATE admin SET username='$new_username' WHERE username='$current_username'";

if (mysqli_query($connect, $update_username_query)) {
    echo "Admin username updated successfully.";
} else {
    echo "Error updating admin username: " . mysqli_error($connect);
}

mysqli_close($connect);
?>