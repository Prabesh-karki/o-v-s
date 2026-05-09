<?php
session_start();
include('connect.php');

$votes = $_POST['gvotes'];
$total_votes = $votes + 1;
$gid = $_POST['gid'];  
$uid = $_SESSION['userdata']['id']; 

// Update the group votes
$update_vote = mysqli_query($connect, "UPDATE groups SET votes='$total_votes' WHERE id='$gid'");

// Update the user status
$update_user_status = mysqli_query($connect, "UPDATE user SET status=1 WHERE id='$uid'");

if ($update_vote && $update_user_status) {
    $groups = mysqli_query($connect, "SELECT * FROM groups");
    $groupsdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);

    $_SESSION['userdata']['status'] = 1;
    $_SESSION['groupsdata'] = $groupsdata;

    echo '<script>
        alert("Voting successful");
        window.location="../routes/dashboard.php";
    </script>';
} else {
    echo '<script>
        alert("Some error occurred");
        window.location="../routes/dashboard.php";
    </script>';
}
?>