<?php
$errormess="";
$uid="";
if (isset($_POST["submit"])){
    $uid=$_POST["username"];
    $pass=$_POST["password"];
    $confirm=$_POST["confirm"];

    include "handler.php";
    include "signup.php";
    include "signupContr.php";

    $signup=new signupContr($uid,$pass,$confirm);

    $errormess=$signup->signupUser();
    if (empty($errormess)){
        header("location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel reservation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="index.php" method="post" >
        <div class="sign-up">
            <h1>Username:</h1>

            <input type="text" name="username" placeholder="Enter username " value="<?php echo htmlspecialchars($uid);?>">
            <h1>Password:</h1>
            <input type="password" name="password" placeholder="Enter password">
            <h1>Confirm password</h1>
            <input type="password" name="confirm" >
            <button type="submit" name="submit">Sign Up</button>
        </div>
        
        <div class="login">
            <a href="login.php">Login</a>
            <a href="forgot.php">Forgot password?</a>
        </div>

    </form>
    <?php if ($errormess): ?>
        <p class ="error">Error : <?php echo $errormess ?></p>
    <?php endif;?>
</body>
</html>

