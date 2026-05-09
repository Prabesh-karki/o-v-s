<?php
session_start();

if (!isset($_SESSION['userdata'])) {
    header("Location: ../"); 
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy(); 
    header("Location: ../"); // move in home page
    exit();
}
$userdata = $_SESSION['userdata'];
$groupsdata = isset($_SESSION['groupsdata']) ? $_SESSION['groupsdata'] : [];

if ($userdata['status'] == 0) {
    $status = '<b style="color:red">Not Voted</b>';
} else {
    $status = '<b style="color:green">Voted</b>';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Voting System</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <style>
        #backbtn, #logoutbtn {
            padding: 10px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            background-color: #3498db;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        #backbtn {
            float: left;
        }

        #logoutbtn {
            float: right;
        }

        h1 {
            padding: 20px;
            text-align: center;
            font-family: Arial, sans-serif;
            color: #333;
        }
        #mainpanel {
            display: flex;
            justify-content: space-between;
            margin: 20px;
            padding: 20px;
            background-color: #f1f1f1;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        #profile {
            width: 300px;
            padding: 20px;
            background-color: #f7f7f7;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-right: 20px;
        }

        #profile img {
            display: block;
            margin: 0 auto 15px auto;
            border-radius: 50%;
            border: 5px solid #3498db;
        }

        #profile b {
            font-size: 16px;
            color: #333;
        }

        #profile p {
            font-size: 14px;
            color: #666;
        }

        #group {
            width: 60%;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        #group div {
            margin-bottom: 20px;
        }

        #votebtn {
            padding: 10px 20px;
            background-color: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease; 
        }

        #votebtn:hover {
            background-color: #27ae60;
            transform: scale(1.05); 
        }

        hr {
            margin-top: 20px;
            border: none;
            border-top: 1px solid #ccc;
        }
        #voted {
            padding: 5px;
            font-size: 15px;
            background-color: green;
            color: white;
            border-radius: 5px;
        }
        #deletebtn {
            padding: 10px 20px;
            background-color: #e74c3c; 
            color: white;
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            transition: background-color 0.3s ease, transform 0.3s ease; 
            margin-top: 10px; 
        }

        #deletebtn:hover {
            background-color: #c0392b; 
            transform: scale(1.05); 
        }

        #deletebtn:active {
            transform: scale(0.95); 
        }
        footer {
            display: none;
        }
    </style>
    <div id="main">
    <button onclick="window.location.href='dashboard.php?logout=true'" id="logoutbtn">Logout</button>
        <button id="backbtn" onclick="window.location.href='../admin_login.php';">Login As Admin</button>
        <h1>Online Voting System</h1>
    </div>
    <hr>
    <div id="mainpanel">
        <div id="profile" style="position: sticky; top: 20px; height: fit-content;">
            <img src="../upload/<?php echo $userdata['photo']?>" height="200px" width="200">
            <b>Name:</b> <?php echo $userdata['name']?><br><br>
            <b>Mobile:</b> <?php echo $userdata['mobile']?><br><br>
            <b>Address:</b> <?php echo $userdata['address']?><br><br>
            <b>Status:</b> <?php echo $status?><br><br>
        </div>
        <div id="group" style="max-height: 80vh; overflow-y: auto;">
            <?php
            if (!empty($groupsdata)) {
                foreach ($groupsdata as $group) {
            ?>
                <div>
                    <img style="float:right" src="../<?php echo $group['photo']?>" alt="" height="100" width="100">
                    <b>Group name: </b> <?php echo $group['name']?><br><br>
                    <br><br>
                    <form action="../api/vote.php" method="POST">
                        <input type="hidden" name="gvotes" value="<?php echo $group['votes']?>">
                        <input type="hidden" name="gid" value="<?php echo $group['id']; ?>">
                        <?php
                        if ($userdata['status'] == 0) {
                            ?>
                            <input type="submit" name="votebtn" value="Vote" id="votebtn">
                            <?php
                        } else {
                            ?>
                            <button disabled type="button" name="votebtn" id="voted">Voted</button>
                            <?php
                        }
                        ?>
                    </form>
                </div>
                <hr>
            <?php
                }
            } else {
                echo "No groups available.";
            }
            ?>
        </div>
    </div>
</body>
</html>