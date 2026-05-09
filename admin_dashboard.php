<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php"); // go to login page if not logged in
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "voting";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_group'])) {
    $group_name = $_POST['group_name'];
    $admin_id = $_SESSION['admin_id'];
    $photo = '';

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo = 'upload/' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
    }

    $sql = "INSERT INTO groups (name, admin_id, photo) VALUES ('$group_name', '$admin_id', '$photo')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('New group created successfully');</script>";
    } else {
        echo "<script>alert('Error: " . $sql . "<br>" . $conn->error . "');</script>";
    }
}

// Handle form submission for deleting a group
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_group'])) {
    $group_id = $_POST['group_id'];
    $sql = "DELETE FROM groups WHERE id=$group_id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Group deleted successfully');</script>";
    } else {
        echo "<script>alert('Error: " . $sql . "<br>" . $conn->error . "');</script>";
    }
}

// Handle form submission for editing a group
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_group'])) {
    $group_id = $_POST['group_id'];
    $group_name = $_POST['group_name'];
    $photo = '';

    // Handle file upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo = 'upload/' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
    }

    $sql = "UPDATE groups SET name='$group_name', photo='$photo' WHERE id=$group_id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Group updated successfully');</script>";
    } else {
        echo "<script>alert('Error: " . $sql . "<br>" . $conn->error . "');</script>";
    }
}

$sql = "SELECT * FROM groups";
$result = $conn->query($sql);

$voters_sql = "SELECT * FROM user";
$voters_result = $conn->query($voters_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <div class="container">
    <button id="logoutbtn" onclick="window.location.href='admin_login.php'">Logout</button>
        <div class="left-panel">
            <h1>Welcome to Admin panel</h1>
            <form method="post" action="" enctype="multipart/form-data">
                <input type="text" name="group_name" placeholder="Group Name" required>
                <input type="file" name="photo" accept="image/*">
                <button type="submit" name="create_group">Create Group</button>
            </form>
            <hr>
            <form method="post" action="" enctype="multipart/form-data">
                <select name="group_id" required>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No groups available</option>";
                    }
                    ?>
                </select>
                <input type="text" name="group_name" placeholder="New Group Name" required>
                <input type="file" name="photo" accept="image/*">
                <button type="submit" name="edit_group">Edit Group</button>
            </form>
            <hr>
            <form method="post" action="">
                <select name="group_id" required>
                    <?php
                    // Re-fetch groups for the delete dropdown
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No groups available</option>";
                    }
                    ?>
                </select>
                <button type="submit" name="delete_group" onclick="return confirm('Are you sure you want to delete this group?');">Delete Group</button>
            </form>
        </div>
        <div class="right-panel">
            <h2>Groups list</h2>
            <div class="group-list">
                <ul>
                    <?php
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<li>";
                            echo "<img src='" . htmlspecialchars($row['photo']) . "' alt='Group Photo' style='width:50px;height:50px;'>";
                            echo " Name: " . htmlspecialchars($row['name']) . "<br>Votes: " . htmlspecialchars($row['votes']);
                            echo "</li>";
                        }
                    } else {
                        echo "<li>No groups available</li>";
                    }
                    ?>
                </ul>
            </div>

            <h2>Voters list</h2>
            <div class="voter-list">
                <ul>
                    <?php
                    if ($voters_result->num_rows > 0) {
                        while ($voter = $voters_result->fetch_assoc()) {
                            echo "<li>";
                            echo "<img src='upload/" . htmlspecialchars($voter['photo']) . "' alt='Voter Photo' style='width:50px;height:50px;'>";
                            echo " Name: " . htmlspecialchars($voter['name']) . "<br> Mobile: " . htmlspecialchars($voter['mobile']) . "<br>Address: " . htmlspecialchars($voter['address']);
                            echo "<br>Status: " . ($voter['status'] == 1 ? 'Voted' : 'Not Voted');
                            echo "</li>";
                        }
                    } else {
                        echo "<li>No voters available</li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>