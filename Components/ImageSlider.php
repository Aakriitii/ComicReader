<?php
ini_set('display_errors', 1); 
ini_set('display_startup_errors', 1); 
error_reporting(E_ALL); 

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once('./dbConfig.php');

// Fetch the most recently added comics
$query = $db->query("SELECT * FROM comicdetail ORDER BY created_at DESC LIMIT 5");

$comics = [];
if ($query->num_rows > 0) {
    while ($row = $query->fetch_assoc()) {
        $comics[] = $row;
    }
}
?>

<div class="slider">
    <div class="slides">
        <?php foreach ($comics as $comic): ?>
            <div class="slide">
                <a href="./ComicDetail.php?comic_id=<?php echo $comic['id']; ?>">
                    <div class="image-container">
                        <img class="images" src="./AddedComics/<?php echo $comic['image']; ?>" alt="<?php echo $comic['title']; ?>">
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="nav">
        <button class="prev">&lt;</button>
        <button class="next">&gt;</button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', (event) => {
        let index = 0;
        const slides = document.querySelector('.slides');
        const slideCount = document.querySelectorAll('.slide').length;

        document.querySelector('.next').addEventListener('click', moveToNextSlide);
        document.querySelector('.prev').addEventListener('click', moveToPrevSlide);

        function moveToNextSlide() {
            index = (index + 1) % slideCount;
            updateSlidePosition();
        }

        function moveToPrevSlide() {
            index = (index - 1 + slideCount) % slideCount;
            updateSlidePosition();
        }

        function updateSlidePosition() {
            slides.style.transform = 'translateX(' + (-index * 100) + '%)';
        }

        setInterval(moveToNextSlide, 3000); 
    });
</script>
<style>
.slider {
    width: 80%;
    margin: auto;
    overflow: hidden;
    position: relative;
    height: 400px; 
    border: 2px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    background: #feecd8;
}

.slides {
    display: flex;
    transition: transform 1.5s ease-in-out;
    width: 100%;
    height: 100%;
}

.slide {
    min-width: 100%;
    box-sizing: border-box;
    flex: 1 0 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.image-container {
    width: 100%;
    height: 100%;
    overflow: hidden;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 10px;
}

.slide img {
    width: 55%;
    height: 100%;
    display: block;
    object-fit: cover;
    object-position: center;
    transition: transform 0.3s ease-in-out, box-shadow 1.3s ease-in-out;
}

.slide img:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
}

.nav {
    position: absolute;
    top: 50%;
    width: 100%;
    display: flex;
    justify-content: space-between;
    transform: translateY(-50%);
}

.nav button {
    background: rgba(0, 0, 0, 0.5);
    border: none;
    color: white;
    font-size: 18px;
    cursor: pointer;
    padding: 10px;
    border-radius: 50%;
    transition: background 0.3s ease-in-out;
}

.nav button:hover {
    background: rgba(0, 0, 0, 0.8);
}
</style>