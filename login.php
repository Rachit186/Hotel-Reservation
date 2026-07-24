<?php
$logerror="";
$uid="";
if (isset($_POST["submitl"])) {
    $uid =$_POST["username"];
    $pass = $_POST["password"];
    require_once "handler.php";
    require_once "loginclass.php";
    require_once "loginContr.php";
    $log = new LoginContr($uid, $pass);
    $logerror = $log->loginUser();
    $db=new handler();
    $stmts = $db->tosql()->prepare('delete from room where checkout < curdate()');
    $stmts->execute();
    $stmts = null;
    if (empty($logerror)){
        header("Location: ../AR/booking.php");
        exit(); 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel reservation-login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="login.php" method="post" >
        <div class="sign-up">
            <h1>Username:</h1>
            <input type="text" name="username" placeholder="Enter username " value="<?php echo htmlspecialchars($uid);?>">
            <h1>Password:</h1>
            <input type="password" name="password" placeholder="Enter password">
            <button type="submit" name="submitl">Login</button>
        </div>
        <div class="login">
            <a href="index.php">Back to sign-up?</a>
        </div>
    </form>
    <?php if ($logerror): ?>
        <p class ="error">Error : <?php echo $logerror ?></p>
    <?php endif;?>
</body>
</html>

