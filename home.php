<?php
session_start();
if (!isset($_SESSION["uid"])) {
    header("location: login.php");
    exit();
}
if (isset($_POST["submit"])){

    $in=$_POST["indate"];
    $out=$_POST["outdate"];

    $sin= empty($_POST["single"])? 0 : (int) $_POST["single"];
    $del= empty($_POST["deluxe"])? 0 : (int) $_POST["deluxe"];

    $ult= empty($_POST["ultra-deluxe"])? 0 : (int) $_POST["ultra-deluxe"];
    $pre= empty($_POST["premium"])? 0 : (int) $_POST["premium"];
    $uid=$_SESSION["uid"];
    include 'handler.php';
    include 'update.php';
    include 'updateContr.php';
    $up=new updateContr($uid,$in,$out,$sin,$del,$ult,$pre);
    $up->updateuser();
    
    header("Location: home.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>
    <form action="home.php" method="post">
    <nav>
        <div class="resort">
            <i class="fa-solid fa-people-roof"></i>
            <p>La resort</p>
        </div>
        <div class="logout">
            <i class="fa-regular fa-user"></i>
            <a href="logout.php">Log Out</a>
        </div>
    </nav>
    <div class="top">
        <div class="in">
            <p>Enter check-in date</p>
            <input type="text" name="indate" placeholder="YYYY-MM-DD">
        </div>
        <div class="out">
            <p>Enter check out date (12:30 IST)</p>
            <input type="text" name="outdate" placeholder="YYYY-MM-DD">
        </div>
    </div>
    <div class="container">
        <div class="room">
            <img src="single.webp" alt="">
            <div class="content">
                <h1>Single bed rooms<br></h1>
                <h4>Rs.3999/night</h4>
                <h4>Enter number of rooms</h4>
                <input type="text" name="single" placeholder="1">
            </div>
        </div>
        <div class="room">
            <img src="deluxe.webp" alt="">
            <div class="content">
                <h1>Deluxe room<br></h1>
                <h4>Rs.5999/night</h4>
                <h4>Enter number of rooms</h4>
                <input type="text" name="deluxe" placeholder="1">

            </div>
        </div>
        <div class="room">
            <img src="ultradeluxe.webp" alt="">
            <div class="content">
                <h1>Ultra-deluxe room<br></h1>
                <h4>Rs. 8999/night</h4>
                <h4>Enter number of rooms</h4>
                <input type="text" name="ultra-deluxe" placeholder="1">
            </div>
        </div>
        <div class="room">
            <img src="premium.webp" alt="">
            <div class="content">
                <h1>Premium room<br></h1>
                <h4>Rs.9999/night</h4>
                <h4>Enter number of rooms</h4>
                <input type="text" name="premium" placeholder="1">
            </div>
        </div>
    </div>
    <div class="info">
        <h1>Included :</h1>
        <ul>
            <li>Complementary breakfast</li>
            <li>Swimming pool</li>
            <li>gym</li>
            <li>Indoor games</li>
            <li>Cricket nets</li>
            <li>Spa</li>
        </ul>
        <button type="submit" name="submit">Submit</button>
    </div>
    </form>
    <script src="https://kit.fontawesome.com/45851b29cf.js" crossorigin="anonymous"></script>
</body>
</html>