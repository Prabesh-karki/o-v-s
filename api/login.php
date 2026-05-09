<?php
session_start();
include("connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mobile = isset($_POST['mobile']) ? trim($_POST['mobile']) : null;
    $password = isset($_POST['password']) ? trim($_POST['password']) : null;

    if ($mobile && $password) {
        $stmt = $connect->prepare("SELECT * FROM user WHERE mobile=? AND password=?");
        $stmt->bind_param("ss", $mobile, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $userdata = $result->fetch_assoc();
            $groups = $connect->prepare("SELECT * FROM groups");
            $groups->execute();
            $groupsdata = $groups->get_result()->fetch_all(MYSQLI_ASSOC);

            $_SESSION['userdata'] = $userdata;
            $_SESSION['groupsdata'] = $groupsdata;

            // go to dashboard
            header("Location: ../routes/dashboard.php");
            exit(); 
        } else {
            echo '<script>
                    alert("User not found");
                    window.location.href="../";
                  </script>';
            exit(); 
        }
    } else {
        echo '<script>
                alert("Please fill in all fields");
                window.location.href="../";
              </script>';
        exit(); 
    }
} else {
    echo "Invalid request method.";
}
?>