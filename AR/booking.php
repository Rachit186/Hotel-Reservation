<?php
include 'prices.php';
include '../handler.php';
session_start();
if (!isset($_SESSION["uid"])) {
    header("Location: ../login.php");
    exit();
}
$uid=$_SESSION["uid"];
$count_pre = $count_gar = $count_poo = $count_gpo = $count_pgv = $count_bpv = $count_lux = 0;
$net = 0;
if (isset($_POST["search"])){
    $in=$_POST["checkin"];
    $out=$_POST["checkout"];
    $adult=$_POST["adult"];
    $promo=!empty($_POST['promo']) ? (int)$_POST['promo'] : null;
    $checkin=new DateTime($_POST['checkin']);
    $checkout=new DateTime($_POST['checkout']);
    if ($checkout<=$checkin){
        echo "<div class='container mt-4 '> <div class='alert alert-warning'>Check-out date must be after Check-in date!</div></div>";
        $nights=0;
    }else{
        $interval=$checkin->diff($checkout);
        $nights=$interval->days;
    }
    $db=new handler();
    $sql = 'select coalesce(sum(pre),0) as pre ,coalesce(sum(gar),0) as gar,coalesce(sum(poo),0) as poo,coalesce(sum(gpo),0) as gpo,coalesce(sum(pgv),0) as pgv,coalesce(sum(bpv),0) as bpv,coalesce(sum(lux),0) as lux from new where (checkout > ?) and (checkin < ? )';
    $result = false;
    $stmt=$db->tosql()->prepare($sql);
    $isSuccessful = $stmt->execute(array($in,$out));
    if ($isSuccessful == false) {
        $stmt = null;
        $result=false;
        header("Location: index.php?error=checkUserError");
        exit();
    } else {
        $counts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $booked = $counts[0];

        $count_pre=10-$booked["pre"];
        $count_gar=10-$booked["gar"]; 
        $count_poo=10-$booked["poo"]; 
        $count_gpo=10-$booked["gpo"]; 
        $count_pgv=10-$booked["pgv"]; 
        $count_bpv=10-$booked["bpv"]; 
        $count_lux=10-$booked["lux"]; 
    }
}

if (isset($_POST["book_rooms"])){
    $in = $_POST["checkin"];
    $out = $_POST["checkout"];
    $adult = $_POST["adult"];
    $checkin = new DateTime($in);
    $checkout = new DateTime($out);
    $nights = $checkin->diff($checkout)->days;
    if ($nights == 0) $nights = 1;
    $promo=!empty($_POST['promo']) ? (int)$_POST['promo'] : null;
    $pre=!empty($_POST['pre']) ? (int)$_POST['pre'] : 0; 
    $ppre=$nights*$pre*5000;
    $gar=!empty($_POST['gar']) ? (int)$_POST['gar'] : 0; 
    $pgar=$nights*$gar*6500;
    $poo=!empty($_POST['poo']) ? (int)$_POST['poo'] : 0; 
    $ppoo=$nights*$poo*10000;
    $gpo=!empty($_POST['gpo']) ? (int)$_POST['gpo'] : 0; 
    $pgpo=$nights*$gpo*15000;
    $pgv=!empty($_POST['pgv']) ? (int)$_POST['pgv'] : 0; 
    $ppgv=$nights*$pgv*12000;
    $bpv=!empty($_POST['bpv']) ? (int)$_POST['bpv'] : 0; 
    $pbpv=$nights*$bpv*25000;
    $lux=!empty($_POST['lux']) ? (int)$_POST['lux'] : 0; 
    $plux=$nights*$lux*60000;
    $net=$ppre+$pgar+$ppoo+$pgpo+$ppgv+$pbpv+$plux;
    include '../update.php';
    include '../updateContr.php';
    $up=new updateContr($uid,$in,$out,$pre,$gar,$poo,$gpo,$pgv,$bpv,$lux,$net,$adult,$promo );
    $up->updateuser();
    
    header("Location: index.php");
    exit();
}  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Resort</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../AR/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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
                    <li class="breadcrumb-item active" aria-current="page">Booking</li>
                </ol>
            </nav>
        </div>
        <div class="container mb-5 mx-4">
            <h1>Welcome <?php echo $uid ?> !</h1>
        </div>
    </div>

    <div class="container-fluid">
        <div class="container">
            <form action="booking.php" method="post">
            <div class="row gap-1 search">
                <div class="col-12 col-md-2">
                    <h5>Check-in</h5>
                    <input class="form-control" type="date" name="checkin" id="mydate" placeholder="Enter checkin" value="<?= htmlspecialchars($_POST["checkin"] ?? ''); ?>" required>
                </div>
                <div class="col-12 col-md-2">
                    <h5>Check-out</h5>
                    <input class="form-control" type="date" name="checkout" id="checkout" placeholder="Enter checkout" value="<?= htmlspecialchars($_POST["checkout"] ?? ''); ?>" required>
                </div>
                <div class="col-12 col-md-2">
                    <h5>Adults(12+)</h5>
                    <input class="form-control" type="number" name="adult" placeholder="1" min="0" value="<?= htmlspecialchars($_POST["adult"] ?? ''); ?>" required>
                </div>
                <div class="col-12 col-md-2">
                    <h5>
                        Promo
                    </h5>
                    <input class="form-control" type="text" name="promo" placeholder="Promo">
                </div>
                <div class="col-12 col-md-2 mt-4">
                    <button class="btn btn-danger btb" name="search">Search</button>
                </div>
            </div>
            </form>
        </div>
    </div>
    <?php if (isset($_POST["search"])):?>  
        <form action="booking.php" method="post">
        <input type="hidden" name="checkin" value="<?= htmlspecialchars($_POST['checkin']) ?>">
        <input type="hidden" name="checkout" value="<?= htmlspecialchars($_POST['checkout']) ?>">
        <input type="hidden" name="adult" value="<?= htmlspecialchars($_POST['adult']) ?>">
        <input type="hidden" name="promo" value="<?= htmlspecialchars($_POST['promo']) ?>">
        <div class="container-fluid">
            <div class="container my-4 gap-4 rooms">
                <div class="row my-4">
                    <div class="col-md-6 col-12 mb-3 mb-md-0">
                        <img src="premium.webp" class="img-fluid" alt="">
                    </div>
                    <div class="col-md-3 col-12 text-center mb-3 mt-md-3 fs-6 fw-bold mb-md-0">
                        <h1>Premium Rooms</h1>
                        <br>
                        <i class="fa-regular fa-user"></i>
                        3
                    </div>
                    <div class="col-md-3 col-12 d-flex flex-column justify-content-center align-items-end text-end  fw-bold mb-md-0 payroom">
                        <h2 style="color: red;"><?= $count_pre ?> rooms available!</h2>
                        <h5 class="text-muted">5000/ night</small></h5>
           
                        <input type="number" name="pre" min="0" max="<?= $count_pre ?>" placeholder="1" >
        
                    </div>
                </div>
                <div class="row my-4">
                    <div class="col-md-6 col-12 mb-3 mb-md-0">
                        <img src="gardenwebp.webp" class="img-fluid" alt="">
                    </div>
                    <div class="col-md-3 col-12 text-center mb-3 mt-md-5 fs-6 fw-bold mb-md-0">
                        <h1>Garden Rooms</h1>
                        <br>
                        <i class="fa-regular fa-user"></i>
                        4
                    </div>
                    <div class="col-md-3 col-12 d-flex flex-column justify-content-center align-items-end text-end  fw-bold mb-md-0 payroom">
                        <h2 style="color: red;"><?= $count_gar ?> rooms available!</h2>
                        <h5 class="text-muted">6500/ night</small></h5>
                        <input type="number" name="gar" min="0" max="<?= $count_gar ?>" placeholder="1" >
                       
                    </div>

                 
                </div>
                <div class="row my-4">
                    <div class="col-md-6 col-12 mb-3 mb-md-0">
                        <img src="poolvilla.webp" class="img-fluid" alt="">
                    </div>
                    <div class="col-md-3 col-12 text-center mb-3 mt-md-5 fs-6 fw-bold mb-md-0">
                        <h1>Pool Villa </h1>
                        <br>
                        <i class="fa-regular fa-user"></i>
                        3<br> Private swimming pool
                    </div>
                    <div class="col-md-3 col-12 d-flex flex-column justify-content-center align-items-end text-end  fw-bold mb-md-0 payroom">
                        <h2 style="color: red;"><?= $count_poo ?> rooms available!</h2>
                        <h5 class="text-muted">10000/ night</small></h5>
                        
                        <input type="number" name="poo" min="0" max="<?= $count_poo ?>" placeholder="1" >
                       
                    </div>
           
                </div>
                <div class="row my-4">
                    <div class="col-md-6 col-12 mb-3 mb-md-0">
                        <img src="Grand_Pool_Villa.webp" class="img-fluid" alt="">
                    </div>
                    <div class="col-md-3 col-12 text-center mb-3 mt-md-5 fs-6 fw-bold mb-md-0">
                        <h1>Grand Pool Villa </h1>
                        <br>
                        <i class="fa-regular fa-user"></i>
                        4<br> Private swimming pool
                    </div>
                    <div class="col-md-3 col-12 d-flex flex-column justify-content-center align-items-end text-end  fw-bold mb-md-0 payroom">
                        <h2 style="color: red;"><?= $count_gpo ?> rooms available!</h2>
                        <h5 class="text-muted">15000/ night</small></h5>
                      
                        <input type="number" name="gpo" min="0" max="<?= $count_gpo ?>" placeholder="1" >
                 
                    </div>
           
                </div>
                <div class="row my-4">
                    <div class="col-md-6 col-12 mb-3 mb-md-0">
                        <img src="Pool_Villa_with_PG_(1)_b6e2b28d.webp" class="img-fluid" alt="">
                    </div>
                    <div class="col-md-3 col-12 text-center mb-3 mt-md-3 fs-6 fw-bold mb-md-0">
                        <h1>Pool and Garden villa</h1>
                        <br>
                        <i class="fa-regular fa-user"></i>
                        3<br> Private swimming pool <br> Private lawn
                    </div>
                    <div class="col-md-3 col-12 d-flex flex-column justify-content-center align-items-end text-end  fw-bold mb-md-0 payroom">
                        <h2 style="color: red;"><?= $count_pgv ?> rooms available!</h2>
                        <h5 class="text-muted">12000/ night</small></h5>
              
                        <input type="number" name="pgv" min="0" max="<?= $count_pgv ?>"  placeholder="1" >
                    
                    </div>
               
                </div>
                <div class="row my-4">
                    <div class="col-md-6 col-12 mb-3 mb-md-0">
                        <img src="2-bedroom-pool-villa.webp" class="img-fluid" alt="">
                    </div>
                    <div class="col-md-3 col-12 text-center mb-3 mt-md-3 fs-6 fw-bold mb-md-0">
                        <h1>2 bedroom Pool Villa </h1>
                        <br>
                        <i class="fa-regular fa-user"></i>
                        8<br> Private swimming pool
                    </div>
                    <div class="col-md-3 col-12 d-flex flex-column justify-content-center align-items-end text-end  fw-bold mb-md-0 payroom">
                        <h2 style="color: red;"><?= $count_bpv ?> rooms available!</h2>
                        <h5 class="text-muted">25000/ night</small></h5>
                   
                        <input type="number" name="bpv" min="0" max="<?= $count_bpv ?>" placeholder="1" >
                     
                    </div>
                </div>
                <div class="row my-4">
                    <div class="col-md-6 col-12 mb-3 mb-md-0">
                        <img src="lux.webp" class="img-fluid" alt="">
                    </div>
                    <div class="col-md-3 col-12 text-center mb-3 mt-md-3 fs-6 fw-bold mb-md-0">

                        <h1>Luxury Group Stay</h1>
                        <br>
                        <i class="fa-regular fa-user"></i>
                        23<br> Private swimming pool <br>5 luxurious bedrooms
                    </div>
                    <div class="col-md-3 col-12 d-flex flex-column justify-content-center align-items-end text-end  fw-bold mb-md-0 payroom">
                        <h2 style="color: red;"><?= $count_lux ?> rooms available!</h2>
                        <h5 class="text-muted">60000/ night</small></h5>
              
                        <input type="number" name="lux" min="0" max="<?= $count_lux ?>" placeholder="1" >
               
                    </div>
                </div>
            </div>
        </div>
        <div class="row my-4 text-center">
            <div class="col-12">
                <button type="button"  class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#confirmBooking">
                    Book Selected Rooms
                </button>
            </div>
        </div>
        <div class="modal fade" id="confirmBooking" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">Confirm Your Booking for <?= $adult ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <h4>Rs.<?= $net ?></h4>
                Are you sure you want to proceed with booking the selected rooms?
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                
                <button type="submit" name="book_rooms" class="btn btn-success">Yes, Book Now</button>
              </div>
            </div>
          </div>
        </div>
        </form>
    <?php endif;?>


    <footer class="footer">
        <p>All rights reserved</p>
    </footer>
    
    
    <script src="https://kit.fontawesome.com/45851b29cf.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        const checkoutPicker=flatpickr("#checkout", {});
        flatpickr("#mydate", {
            minDate: "today",
            onChange:function(selectedDates, dateStr, instance){
                let nxtday=new Date(selectedDates[0]);
                nxtday.setDate(nxtday.getDate()+1);
                checkoutPicker.set("minDate", nxtday);
            }

        });
        
    </script>

</body>
</html>