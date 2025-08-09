<!DOCTYPE html>
<?php @session_start(); ?>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header</title>
    <link rel="stylesheet" href="./CSS/Header.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+DE+Grund:wght@100..400&display=swap" rel="stylesheet">
</head> 

<body>
    <div class="header">
        <input type="checkbox" id="check">
        <label for="check" class="checkbtn"><i class="fas fa-bars"></i></label>
        <div class="header-left">
            <a href="./Index.php" class="logo">Comic Reader</a><br/>
        </div>
        <div class="header-right">
            <b><a href="./Index.php">Home</a></b>
            <b><a href="./GenrePage.php">Genre</a></b>
            <b><a href="./OngoingPage.php">Ongoing</a></b>
            <b><a href="./CompletedPage.php">Completed</a></b>

            <b><a href="./FormNewStory.php" onclick="checkUserRole(event)">New Story</a></b>

            <div class="search">
                <form action="./SearchResult.php" method="get" enctype="multipart/form-data"> 
                    <input class="search-input" type="search" placeholder="Search" name="q">
                    <button type="submit" class="search-icon"><i class="fas fa-search"></i></button>
                </form> 
            </div>
            
            <?php
            if (isset($_SESSION['user_role'])) {
                $role = $_SESSION['user_role'];
                $profileLink = ($role === 'user') ? './UserProfile.php' : './AdminProfilePage.php';
            } else {
                $profileLink = './Login.php';
            }
            ?>

            <?php 
            if (isset($_SESSION['user_role'])) {
                $role = $_SESSION['user_role'];
                $profileName = ($role === 'user') ? 'User' : 'Admin';
            } else {
                $profileName = '';
            }
            ?>

            <a id="profile" href="<?php echo $profileLink; ?>"><i class="fas fa-user-circle"></i><span class="profile-name"><?php echo $profileName; ?></span></a>
        </div>
    </div>

    <script>
        function checkUserRole(event) {
            <?php if (!isset($_SESSION['user_role']) || empty($_SESSION['user_role'])) { ?>
                event.preventDefault();
                window.location.href = "./Login.php";
            <?php } ?>
        }
    </script>
</body>
</html>
