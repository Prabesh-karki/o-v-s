<?php
session_start();
include('connect.php');
$group_id = $_POST['id'];
$delete = mysqli_query($connect, "DELETE FROM groups WHERE id='$group_id'");

if ($delete) {
    //updated group data after deletion
    $groups = mysqli_query($connect, "SELECT * FROM groups");
    $groupsdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);

    // Update session with new group data
    $_SESSION['groupsdata'] = $groupsdata;

    echo '<script>
        alert("Group deleted successfully");
        window.location="../routes/dashboard.php";
    </script>';
} else {
    echo '<script>
        alert("Failed to delete group");
        window.location="../routes/dashboard.php";
    </script>';
}
?>