<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

@session_start();
require_once('./dbConfig.php'); 

if (!isset($_SESSION['user_id'])) {
    header('Location: ./Login.php'); 
    exit;
}

$user_id = $_SESSION['user_id'];

$message = []; 

if (isset($_POST['update_profile'])) {
    $update_name = mysqli_real_escape_string($db, $_POST['update_name']);
    $update_email = mysqli_real_escape_string($db, $_POST['update_email']);
    $update_pass = mysqli_real_escape_string($db, $_POST['update_pass']);
    $new_pass = mysqli_real_escape_string($db, $_POST['new_pass']);
    $confirm_pass = mysqli_real_escape_string($db, $_POST['confirm_pass']);

    $updateQuery = "UPDATE `userform` SET name='$update_name', email='$update_email' WHERE id='$user_id'";
    $result = mysqli_query($db, $updateQuery);
    if ($result) {
        $message[] = 'Profile updated successfully!';
    } else {
        $message[] = 'Failed to update profile. Please try again.';
    }

    if (!empty($update_pass) && !empty($new_pass) && !empty($confirm_pass)) {
        $selectPassQuery = "SELECT password FROM `userform` WHERE id='$user_id'";
        $passResult = mysqli_query($db, $selectPassQuery);
        $row = mysqli_fetch_assoc($passResult);
        $old_pass = $row['password'];

        if (md5($update_pass) == $old_pass) {
            if ($new_pass == $confirm_pass) {
                $updatePassQuery = "UPDATE `userform` SET password='" . md5($new_pass) . "' WHERE id='$user_id'";
                mysqli_query($db, $updatePassQuery);
                $message[] = 'Password updated successfully!';
            } else {
                $message[] = 'New passwords do not match!';
            }
        } else {
            $message[] = 'Old password is incorrect!';
        }
    }
}

$selectQuery = "SELECT * FROM userform WHERE id = '$user_id'"; 
$selectResult = mysqli_query($db, $selectQuery);
if ($selectResult && mysqli_num_rows($selectResult) > 0) {
    $fetch = mysqli_fetch_assoc($selectResult);
} else {
    $message[] = 'User not found.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <!-- <link rel="stylesheet" href="../CSS/UserProfile.css">  -->
    <style>
        /* body{
            background-color: #cfb095;
        }; */
        .update-profile {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #eed9c4;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .flex {
            display: flex;
            flex-wrap: wrap;
        }
        .inputBox {
            margin-bottom: 10px;
            flex: 0 0 100%; 
        }
        .box {
            width: calc(100% - 10px);
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #e8e9eb;
        }
        .btn-container {
            width: 100%;
            text-align: right;
            margin-top: 10px;
        }
        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            margin-left: 10px;
        }
        .delete-btn {
            background-color: #f44336;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            margin-left: 10px;
        }
        .message {
            margin: 10px 0;
            padding: 10px;
            background-color: #f2dede;
            color: #a94442;
            border: 1px solid #ebccd1;
            border-radius: 4px;
        }
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
            margin-left: 210px;
        }
        .popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            padding: 20px;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            z-index: 1000;
            display: none;
        }
    </style>
</head>
<body>
    <div class="update-profile">
        <?php 
        if (!empty($message)) {
            foreach ($message as $msg) {
                echo '<div class="message">' . $msg . '</div>';
            }
        }
        ?>

        <form action="" method="post" enctype="multipart/form-data">

            <?php 
            if ($fetch['image'] == '') {
                echo '<img src="./UserImages/User1.webp" class="profile-img">';
            } else {
                echo '<img src="./Uploaded_UserImage/' . $fetch['image'] . '" class="profile-img">'; 
            }
            ?>

            <div class="flex">
                <div class="inputBox">
                    <span>Username: </span>
                    <input type="text" name="update_name" value="<?php echo $fetch['name']; ?>" class="box">
                    <br/>
                    <span>Email: </span>
                    <input type="email" name="update_email" value="<?php echo $fetch['email']; ?>" class="box">
                    <br/>
                    <span>Change Profile: </span>
                    <input type="file" name="update_image" accept="image/jpg, image/jpeg, image/png, image/webp" class="box">
                </div>
                <div class="inputBox">
                    <input type="hidden" name="old_pass" value="<?php echo $fetch['password']; ?>">
                    <span>Old Password: </span>
                    <input type="password" name="update_pass" placeholder="Enter previous password" class="box">
                    <span><br/>New Password: </span>
                    <input type="password" name="new_pass" placeholder="Enter new password" class="box">
                    <span><br/>Confirm Password: </span>
                    <input type="password" name="confirm_pass" placeholder="Confirm password" class="box">
                </div>
                <div class="inputBox">
                    <input type="submit" value="Update Profile" name="update_profile" class="btn">
                    <a href="./AdminProfilePage.php" class="delete-btn">Go Back</a>
                </div>
            </div>
        </form>
    </div>

    <div id="popup" class="popup">
        <!-- To show the message which will be dynamically added here using JavaScript -->
    </div>

    <script>
        function showMessage(message, isSuccess) {
            const popup = document.getElementById('popup');
            popup.innerHTML = message;
            popup.style.backgroundColor = isSuccess ? '#dff0d8' : '#f2dede';
            popup.style.display = 'block';

            setTimeout(function() {
                popup.style.display = 'none';
            }, 3000);
        }

        <?php
        if (!empty($message)) {
            $lastMessage = end($message);
            $isSuccess = strpos($lastMessage, 'successfully') !== false;
            echo "showMessage('$lastMessage', $isSuccess);";
        }
        ?>
    </script>
</body>
</html>
