<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Comics</title>
 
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
<div id="header"><?php include './Components/Header.php'; ?></div>
    <div class="container">
        <div class="comics-container" id="comics-container">
            <?php include './Components/FetchComics_Completed.php'; ?>
        </div>
    </div>
    <?php include './Components/Footer.php'; ?>
</body>
</html>
