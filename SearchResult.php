<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fefce4;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin-top: 20px;
            color: #333;
        }

        .search-results {
            display: flex;
            flex-wrap: wrap;
            justify-content: left;
            margin: 20px;
        }

        .comic-card {
            width: 200px; 
            height: 350px;
            margin: 10px;
            padding: 10px;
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
            margin-top: 10px;
            font-size: 16px;
            color: #333;
        }

        p.no-results {
            text-align: center;
            color: #888;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div id="header"><?php include './Components/Header.php'; ?></div>

    <h2>Results Found:</h2>

    <div class="search-results">
        <?php require './dbConfig.php';

        if (isset($_GET['q'])) { 
            $searchQuery = $db->real_escape_string($_GET['q']);

            $sql = "SELECT * FROM comicdetail WHERE title LIKE '%$searchQuery%' OR alternative LIKE '%$searchQuery%' OR author LIKE '%$searchQuery%'";
            $result = $db->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="comic-card">';
                    echo '<a href="./ComicDetail.php?comic_id=' . $row['id'] . '">';
                    echo '<img src="./AddedComics/' . $row['image'] . '" class="comic-image" alt="' . htmlspecialchars($row['title']) . '">';
                    echo '<h3 class="comic-title">' . htmlspecialchars($row['title']) . '</h3>';
                    echo '</a>';
                    echo '</div>';
                }
            } else {
                echo '<p class="no-results">No results found for "' . htmlspecialchars($searchQuery) . '".</p>';
            }
        } else {
            echo '<p class="no-results">No search query provided.</p>';
        }
        ?>
    </div>

    <?php include './Components/Footer.php'; ?> 
</body>
</html>
