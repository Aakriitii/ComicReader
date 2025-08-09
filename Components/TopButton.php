<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fixed Icon in Bottom Right Corner</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .scroll-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000; /
        }

        .scroll-to-top a {
            text-decoration: none; 
        }

        .scroll-to-top .fa-rocket {
            font-size: 2rem; 
            color: #eed9c4; 
            background-color: #cfb095; 
            border-radius: 50%;
            padding: 10px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .scroll-to-top .fa-rocket:hover {
            background-color: #cfb095; 
            color: bisque;
            transform: scale(1.1); 
        }
    </style>
</head>
<body>
    <div class="scroll-to-top">
        <a href="#header"><i class="fas fa-rocket"></i></a>
    </div>

    <!-- <div style="height: 2000px;"> 
        <p>Scroll down to see the fixed button.</p>
    </div> -->
</body>
</html>
