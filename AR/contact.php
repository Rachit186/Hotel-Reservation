<?php
include '../handler.php';
$db=new handler();
if (isset($_POST["submit"])){
    $name=$_POST["name"];
    $phone=$_POST["phone"];
    $email=$_POST["email"];
    $feedback=$_POST["feedback"];
    $stmt=$db->tosql()->prepare('insert into feedback (name,phone,email,feedback) values (?,?,?,?)');
    if (!$stmt->execute(array($name,$phone,$email,$feedback))){
        $stmt=null;
        header("Location: index.php");
        exit();
    }else{
        echo "<div class='container mt-4 '> <div class='alert alert-success'>Thanks for Feedback!</div></div>";
        header("Location: index.php");
        exit();
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Resort</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <header class="container-fluid bg-white shadow-sm">
        <div class="container">

            <div class="row">
                
                <div class="col-12">
                    <nav class="navbar navbar-expand-lg">
                        
                        <a class="navbar-brand d-flex align-items-center gap-2 " href="../AR/index.php">
                            <i class="fa-solid fa-people-roof" style="color:aqua;"></i>
                            <span>AR Resort</span>
                        </a>
                        
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navv">
                            <span class="navbar-toggler-icon" style="color:white;"></span>

                        </button>

                        <div class="collapse navbar-collapse justify-content-end" id="navv">
                            <ul class="navbar-nav">
                                <li class="nav-item">

                                    <a class="nav-link active" href="../AR/index.php">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="../AR/rooms.php">Rooms</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="../AR/contact.php">Contact Us</a>
                                </li>
                            </ul>
                        </div>
                        <div class="outbtn d-flex justify-content-center">
                            <a href="../login.php" class="btn btn-danger btc">Book Now!</a>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid">
        <div class="container my-5 mx-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact </li>
                </ol>
            </nav>
        </div>
        <div class="container mb-5 mx-4">
            <h1>Contact and Feedback</h1>
        </div>
    </div>

    <div class="container-fluid">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-6 ">
                    <img src="../nordseher-hotel-6862159.jpg" class="img-fluid" alt="">
                </div>
                <div class="col-12 col-md-6 info">
                    <h3>Reach Us:</h3><br>
                    <h5>Address:</h5><br><br>
                    <h5>Phone:</h5><br>
                    <h5>Email:</h5><br>

                </div>
            </div>
            <div class="row my-4 d-flex justify-content-center">
            <div class="col-md-8 col-12 bg-light feed" >
            <form action="contact.php" method="post">
                <div class="row">    
                    <div class="col-12  my-2 " >
                        <label for="user" class="form-label">Your name*:</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter your name.." required >
                    </div><div class="col-12  my-2 " >
                        <label for="phone" class="form-label">Your phone*:</label>

                        <input type="text" class="form-control" name="phone" placeholder="Enter your number." required >
                    </div><div class="col-12  my-2 " >
                        <label for="email" class="form-label">Your email address*:</label>
                        <input type="email" class="form-control" name="email" id="email" aria-describedby="emailHelp" required>
                    </div><div class="col-12  my-2 " >
                        <div class="input-group">
                            <span class="input-group-text">Feedback(100 chars):</span>
                            <textarea class="form-control feed_box" name="feedback" aria-label="With textarea"></textarea>
                        </div>
                    </div>
                    <div class="col-12  my-2 " >
                        <button type="submit" name="submit" class="btn btn-lg btn-danger">Submit the feedback</button>
                    </div>
                </div>
            </form>
            </div>
            </div>
        </div>
    </div>


    <footer class="footer">
        <p>All rights reserved</p>
    </footer>
    

    <script src="https://kit.fontawesome.com/45851b29cf.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>