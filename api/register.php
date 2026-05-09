<?php
include("connect.php"); 
$name = $_POST['name'];
$mobile = $_POST['mobile'];
$password = $_POST['password'];
$cpassword = $_POST['cpassword'];
$address = $_POST['address'];
$image = $_FILES['photo']['name'];
$temp_name = $_FILES['photo']['tmp_name'];
$max_size = 2 * 1024 * 1024; 

if ($password === $cpassword) {
    if (move_uploaded_file($temp_name, "../upload/$image")) {  
        $query = "INSERT INTO user (name, mobile, address, password, photo, status, votes)
                  VALUES ('$name', '$mobile', '$address', '$password', '$image', 0, 0)";
        $insert = mysqli_query($connect, $query);
        if ($insert) {
            echo '<script>
                    alert("Registration successful");
                    window.location="../routes/register.html";  // go to register.html
                  </script>';    
        } else {
            echo '<script>
                    alert("Error occurred during registration.");
                    window.location="../routes/register.html";
                  </script>';
        }
    } else {
        echo '<script>
                alert("File upload failed.");
                window.location="../routes/register.html";
              </script>';
    }
} else {
    echo '<script>
            alert("Password and confirm password do not match. Please try again.");
            window.location="../routes/register.html";
          </script>';
}
if (!$insert) {
  echo "Error: " . mysqli_error($connect);
}
?>