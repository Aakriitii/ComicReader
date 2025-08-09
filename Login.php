<?php  
require './dbConfig.php';
@session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = [];

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $pass = mysqli_real_escape_string($db, md5($_POST['password']));

    $select = mysqli_query($db, "SELECT * FROM userform WHERE email='$email' AND password='$pass'") or die('query failed');

    if (mysqli_num_rows($select) > 0) {
        $row = mysqli_fetch_assoc($select);

        if ($row['approved'] == 1) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_role'] = $row['role']; 

            if ($row['role'] === 'user') {
                header('location: ./UserProfile.php'); 
            } else {
                header('location: ./AdminProfilePage.php'); 
            }
            exit; 
        } else {
            $message[] = 'Your account is awaiting admin approval.';
        }
    } else {
        $message[] = 'Incorrect email or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./CSS/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<div class="form-container">
    <form action="" method="post" enctype="multipart/form-data">
        <h3>Login</h3>

        <?php 
            if (isset($message) && !empty($message)) {
                foreach ($message as $msg) {
                    echo '<div class="message">' . $msg . '</div>';
                }
            }
        ?>

        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Enter Email" class="box" required>
        </div>
        <div class="input-group">
            <i class="fas fa-lock"></i>    
            <input type="password" name="password" placeholder="Enter Password" class="box" required>
        </div>
        <input type="submit" name="submit" value="Login" class="btn">
        <p>Not a member? <a href="Register.php">Register now!</a></p> 
    </form>
</div>
</body>
</html>
