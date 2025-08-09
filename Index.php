<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <style>
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
            text-align: justify;
        }

        .comics-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-right: 10px;
        }

        .comic-card {
            width: 600px; 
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
            margin-top: 10px;
            font-size: 16px;
            color: #333;
        }
    </style>
</head>
<body style="background-color: #fefce4;">
    <?php include './Components/Header.php'; ?> 


    <h2 style="padding-left: 20px;"><b>Recent Comics</b></h2>
    <!-- <div class="slider"> </div> -->
    <?php include './Components/ImageSlider.php'; ?>
    <h2 style="padding-top: 30px; padding-left: 20px;"><b>Popular Comics</b></h2>

    <div class="container">
        <div class="comics-container" id="comics-container">
            <?php
            require_once('./dbConfig.php');
            $sortBy = isset($_POST['sortBy']) ? $_POST['sortBy'] : '';

            $query = "SELECT * FROM comicdetail";

            if ($sortBy == 'created_at') {
                $query .= " ORDER BY created_at ASC";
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
    <?php include './Components/Footer.php'; ?>
</body>
</html>
