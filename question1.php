<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple Dynamic Page</title>
    <style>
        body{
            font-family: Arial, sans-serif;
        }
        .menu a{
            margin-right: 20px;
            text-decoration: none;
            font-size: 18px;
            color: blue;
        }
        .menu a:hover{
            text-decoration: underline;
        }
        .content{
            margin-top: 30px;
            padding: 15px;
            border: 1px solid #ccc;
            width: 60%;
        }
    </style>
</head>
<body>

<div class="menu">
    <a href="menu.php?page=home">Home</a>
    <a href="menu.php?page=about">About</a>
    <a href="menu.php?page=contact">Contact</a>
</div>

<div class="content">
<?php

// Dynamic content display
switch ($page) {

    case 'home':
        echo "<h2>Welcome to the Home Page</h2>";
        echo "<p>This is the home section of the website.</p>";
        break;

    case 'about':
        echo "<h2>About Us</h2>";
        echo "<p>This is the about page. Here you write details about your website.</p>";
        break;

    case 'contact':
        echo "<h2>Contact Us</h2>";
        echo "<p>You can contact us at: example@email.com.</p>";
        break;

    default:
        echo "<h2>404 - Page Not Found</h2>";
        echo "<p>The page you are looking for does not exist.</p>";
        break;
}

?>
</div>

</body>
</html>
