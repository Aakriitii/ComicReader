<?php 
    @session_start();
    ini_set('display_errors', 1); 
    ini_set('display_startup_errors', 1); 
    error_reporting(E_ALL);
    require_once('./dbConfig.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comics by Genre</title>

    <style>
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
            text-align: justify;
            margin-right: 20px;
        }

        .genre-selector {
            margin-bottom: 20px;
        }

        .genre-radio {
            margin-right: 10px;
        }

        .comics-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .comic-card {
            width: 200px; 
            height: 365px;
            margin: 10px;
            padding: 5px;
            border-radius: 10px;
            text-align: center;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease;
        }

        .comic-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .comic-card a {
            display: block;
            text-decoration: none;
            color: inherit;
            flex: 1;
        }

        .comic-image {
            width: 100%;
            height: 280px;
            border-radius: 10px;
            object-fit: cover;
        }

        .comic-title {
            width: 100%;
            height: 100%; 
            border-radius: 10px;
            object-fit: cover;
        }
    </style>
</head>
<body style="background-color: #fefce4;">
<?php include './Components/Header.php'; ?>
    <div class="container">
        <div class="genre-selector">
            <form method="POST">
                <label class="genre-radio"><input type="radio" name="genre" value="" checked>All</label>
                <label class="genre-radio"><input type="radio" name="genre" value="Romance">Romance</label>
                <label class="genre-radio"><input type="radio" name="genre" value="Action">Action</label>
                <label class="genre-radio"><input type="radio" name="genre" value="Comedy">Comedy</label>
                <label class="genre-radio"><input type="radio" name="genre" value="Fantasy">Fantasy</label>
                <label class="genre-radio"><input type="radio" name="genre" value="Mystery">Mystery</label>
                <label class="genre-radio"><input type="radio" name="genre" value="Drama">Drama</label>
                <label class="genre-radio"><input type="radio" name="genre" value="Horror">Horror</label>
                <label class="genre-radio"><input type="radio" name="genre" value="Tragedy">Tragedy</label>
                <label class="genre-radio"><input type="radio" name="genre" value="Sports">Sports</label>
                <label class="genre-radio"><input type="radio" name="genre" value="Adventure">Adventure</label>
                <label class="genre-radio"><input type="radio" name="genre" value="Historical">Historical</label><br/>
                <label class="genre-radio"><input type="radio" name="genre" value="Others">Others</label>
                <input type="submit" value="Ok, Go!">
            </form>
        </div>

        <div class="comics-container" id="comics-container">
        <?php           
            $selectedGenre = isset($_POST['genre']) ? $_POST['genre'] : '';
            $query = "SELECT * FROM comicdetail";

            if (!empty($selectedGenre)) {
                $query .= " WHERE genre = '$selectedGenre'";
            }

            $result = mysqli_query($db, $query);

            if ($result) {
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="comic-card">';
                        echo '<a href="./ComicDetail.php?comic_id=' . $row['id'] . '">';
                        echo '<img src="./AddedComics/' . $row['image'] . '" class="comic-image" alt="' . $row['title'] . '">';
                        echo '<h3 class="comic-title">' . $row['title'] . '</h3>';
                        echo '</a>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No comics found.</p>';
                }
            } else {
                echo '<p>Error executing query: ' . mysqli_error($db) . '</p>';
            }

            mysqli_close($db);
            ?>
        </div>
    </div>
<?php include './Components/Footer.php';?>
</body>
</html>
