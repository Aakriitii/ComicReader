<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer</title>
    <style>
body, html {
    margin: 0;
    padding: 0;
    height: 100%;
}

.content {
    min-height: calc(100vh - 80px); /* Adjust according to your layout */
    /* Flex properties if needed */
}

.footer {
    width: 100%;
    padding: 20px;
    background-color: #f4ecf1;
    border-top: 2px solid #ccc;
    text-align: center;
    box-sizing: border-box; /* Ensure padding doesn't add to width */
    font-family: 'Playwrite DE Grund', sans-serif;
}

.footer p {
    margin: 10px 0;
    line-height: 1.5; /* Improved readability with increased line height */
}

.footer a {
    color: #007bff;
    text-decoration: none;
}

.footer a:hover {
    text-decoration: underline;
}

.footer strong {
    font-family: 'Playwrite DE Grund', sans-serif;
}
    </style>
</head>
<body>
    <div class="footer">
        <p><strong>Why You Should Read Comics Online at ComicReader.com?</strong></p>
        <p>There are many reasons you should read comics online. One significant advantage is the cost-saving aspect. While physical books are great, they can be expensive. By embracing the digital age and reading comics online, you can save money. Additionally, online platforms offer a vast selection without space limitations.</p>
        <p>&copy; <script>document.write(new Date().getFullYear())</script> ComicReader.com. All rights reserved. Enjoy high-speed access, completely free.</p>
        <p>If you have any questions or advertising inquiries, please <a href="mailto:comicreaders@gmail.com">contact us</a>.</p>
    </div>
</body>
</html>
