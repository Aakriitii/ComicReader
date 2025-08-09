<?php  
require './dbConfig.php'; 
@session_start();

if(isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $email = strtolower(mysqli_real_escape_string($db, $_POST['email']));
    $pass = mysqli_real_escape_string($db, md5($_POST['password']));
    $cpass = mysqli_real_escape_string($db, md5($_POST['cpassword']));
    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_temp_name = $_FILES['image']['tmp_name'];
    $image_folder = './Uploaded_UserImage/'.$image; 
    
    if (!is_dir('./Uploaded_UserImage')) {
        mkdir('./Uploaded_UserImage', 0777, true); 
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message[] = 'Invalid email format';
    } else {
        $select_email = mysqli_query($db, "SELECT * FROM `userform` WHERE email='$email'") or die('query failed');
        $select_name = mysqli_query($db, "SELECT * FROM `userform` WHERE name='$name'") or die('query failed');

        if(mysqli_num_rows($select_email) > 0) {
            $message[] = 'Only one account can be created from one email.';
        } elseif(mysqli_num_rows($select_name) > 0) {
            $message[] = 'Username already exists';
        } else {
            if($pass != $cpass) {
                $message[] = 'Confirm password does not match!';
            } elseif ($image_size > 2000000) {
                $message[] = 'Image size is too large!';
            } else {
                $insert = mysqli_query($db, "INSERT INTO `userform`(name, email, password, image, role, approved) VALUES('$name', '$email', '$pass', '$image', 'user', 0)") or die('query failed');

                if($insert) {
                    move_uploaded_file($image_temp_name, $image_folder);
                    $message[] = 'Registered successfully! Please wait for admin approval.';
                } else {
                    $message[] = 'Registration failed';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="./CSS/style.css"> 
</head>
<body>
    <div class="form-container">
        <form action="" method="post" enctype="multipart/form-data">
            <h3>Register Now</h3>

            <?php 
                if(isset($message)){
                    foreach($message as $msg) {
                        echo '<div class="message">'.$msg.'</div>';
                    }
                }
            ?>

            <input type="text" name="name" placeholder="Enter Username" class="box" required />
            <input type="email" name="email" placeholder="Enter Email" class="box" required />
            <input type="password" name="password" placeholder="Enter Password" class="box" required />
            <input type="password" name="cpassword" placeholder="Confirm Password" class="box" required />
            <label style="font-size:small;">Select User Profile</label>
            <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png, image/webp" required />
            <input type="submit" name="submit" value="Sign Up" class="btn" />
            <p>Already a member? <a href="./Login.php">Login now!</a></p>
        </form>
    </div>
</body>
</html>
