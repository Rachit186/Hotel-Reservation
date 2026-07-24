<?php
require 'handle.php';
$db= new handle();
$rec_per=8;
$search= isset($_GET['search']) ? trim($_GET['search']):'';
$search_stmt="%$search%";
$count_stmt='select count(*) from new';
if (!empty($_GET['search'])){
    $count_stmt .= ' where uid like ?' ;
    $count_stmts=$db->tosql()->prepare($count_stmt);
    $count_stmts->execute([$search_stmt]);
}else{
    $count_stmts=$db->tosql()->prepare($count_stmt);
    $count_stmts->execute();
}
$search_records=$count_stmts->fetchColumn();
$pages=ceil($search_records/$rec_per);

$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $rec_per;
$sql = "SELECT * FROM new";
if (!empty($search)) {
    $sql .= " where uid like ?";
}
$sql .= " limit $rec_per offset $offset";

$stmt = $db->tosql()->prepare($sql);
if (!empty($search)) {
    $stmt->execute([$search_stmt]);
} else {
    $stmt->execute();
}
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

$count_pre = $count_gar = $count_poo = $count_gpo = $count_pgv = $count_bpv = $count_lux = 0;
if (isset($_POST["search"])){
    $uid=$_POST["uid"];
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
$net=0;
if (isset($_POST["book_rooms"])){
    $uid=$_POST["uid"];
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
    <title>Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <header class="container-fluid bg-info shadow-sm">
        <div class="container">

            <div class="row">
                
                <div class="col-12">
                    <nav class="navbar navbar-expand-lg">
                        
                        <a class="navbar-brand d-flex align-items-center gap-2 " href="index.php">
                            <i class="fa-solid fa-people-roof"></i>
                            <span>AR Resort</span>
                        </a>
                        
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navv">
                            <span class="navbar-toggler-icon" style="color:black;"></span>

                        </button>

                        <div class="collapse navbar-collapse justify-content-end" id="navv">
                            <ul class="navbar-nav">
                                <li class="nav-item">

                                    <a class="nav-link active" href="index.php">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="add.php">Add reservation</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="sales.php">Sales</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                                </li>
                            </ul>
                        </div>
                        
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <div class="container-fluid">
        <div class="container pt-4">
            <form action="" method="get" class="d-flex w-50">
                <input type="text" name="search" class="form-control " placeholder="Search for name...">
                <button class="btn btn-outline-primary " type="submit">Search</button>
            </form>
        </div>
    </div>
    <div class="container-fluid ">
        <div class="container pt-4">
            <div class="card mb-3">
                <div class="card-body overflow-auto ">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>check-in</th>
                                <th>check-out</th>
                                <th>Premium</th>
                                <th>Garden</th>
                                <th>Pool</th>
                                <th>Grand Pool</th>
                                <th>Pool+Garden</th>
                                <th>2bed pool</th>
                                <th>Luxury</th>
                                <th>Payment</th>
                                <th>Adult</th>
                                <th>Promo</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($stmt->rowCount()>0): ?>
                                <?php foreach ($result as $row):?>
                                    <tr>
                                        <th><?= $row["uid"] ?></th>
                                        <td><?= $row["checkin"] ?></td>
                                        <td><?= $row["checkout"] ?></td>
                                        <td><?= $row["pre"] ?></td>
                                        <td><?= $row["gar"] ?></td>
                                        <td><?= $row["poo"] ?></td>
                                        <td><?= $row["gpo"] ?></td>
                                        <td><?= $row["pgv"] ?></td>
                                        <td><?= $row["bpv"] ?></td>
                                        <td><?= $row["lux"] ?></td>
                                        <td><?= $row["net"] ?></td>
                                        <td><?= $row["adult"] ?></td>
                                        <td><?= $row["promo"] ?></td>
                                        <td>
                                            <a href="delete.php?id=<?php echo $row["uid"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure wanna delete the entry?');">Delete</a>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#update">
                                                Update
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="15" class="text-center"> No reservation found </td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if ($pages>1): ?>
            <nav aria-label="Page Navigation" >
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">Previous</a>
                    </li>
                    
                    <?php for($i = 1; $i <= $pages; $i++): ?>
                        <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <li class="page-item <?= ($page >= $pages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">Next</a>
                    </li>
                </ul>
            </nav>
            <?php endif;?>
        </div>
    </div>
    <div class="modal fade" id="update" tabindex="-1" aria-labelledby="updateLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="updateLabel">Update Reservation</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                </div>
                <div class="container-fluid">
                    <div class="container p-4 ">
                        <form action="index.php" method="post">
                            <div class="row gap-1 search">
                                <div class="col-12 col-md-2">
                                    <h5>Username</h5>
                                    <input class="form-control" type="text" name="uid"  placeholder="Enter name" value="<?= htmlspecialchars($_POST["uid"] ?? ''); ?>" required>
                                </div>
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
                            </div>
                            <div class="row gap-1">
                                <div class="col-12 col-md-12 mt-4 d-flex justify-content-center">
                                    <button class="btn btn-danger btb" name="search">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <?php if (isset($_POST["search"])):?>  
                    <form action="index.php" method="post">
                        <input type="hidden" name="uid" value="<?= htmlspecialchars($_POST['uid']) ?>">
                        <input type="hidden" name="checkin" value="<?= htmlspecialchars($_POST['checkin']) ?>">
                        <input type="hidden" name="checkout" value="<?= htmlspecialchars($_POST['checkout']) ?>">
                        <input type="hidden" name="adult" value="<?= htmlspecialchars($_POST['adult']) ?>">
                        <input type="hidden" name="promo" value="<?= htmlspecialchars($_POST['promo']) ?>">
                        <div class="container-fluid">
                            <div class="container add ">
                                <div class="row">
                                    <div class="col-md-4 col-6 ">
                                        <h4>Enter premium Rooms : </h4>
                                        <i class="fa-regular fa-user"></i>
                                        <p>3</p>
                                        <p class="text-muted">5000/ night</small></p>
                                    </div>
                                    <div class="col-md-4 col-6 ">
                                        <p style="color: red;"><?= $count_pre ?> rooms available!</p>
                                        <input type="number" name="pre" min="0" max="<?= $count_pre ?>" placeholder="1" >
        
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 col-6 ">
                                        <h4>Enter garden Rooms : </h4>
                                        <i class="fa-regular fa-user"></i>
                                        <p>4</p>
                                        <p class="text-muted">6500/ night</small></p>
                                    </div>
                                    <div class="col-md-4 col-6 ">
                                        <p style="color: red;"><?= $count_gar ?> rooms available!</p>
                                        <input type="number" name="gar" min="0" max="<?= $count_gar ?>" placeholder="1" >
        
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 col-6 ">
                                        <h4>Enter pool villas : </h4>
                                        <i class="fa-regular fa-user"></i>
                                        <p>3</p>
                                        <p class="text-muted">10000/ night</small></p>
                                    </div>
                                    <div class="col-md-4 col-6 ">
                                        <p style="color: red;"><?= $count_poo ?> rooms available!</p>
                                        <input type="number" name="poo" min="0" max="<?= $count_poo ?>" placeholder="1" >
        
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 col-6 ">
                                        <h4>Enter grand pool villas : </h4>
                                        <i class="fa-regular fa-user"></i>
                                        <p>4</p>
                                        <p class="text-muted">15000/ night</small></p>
                                    </div>
                                    <div class="col-md-4 col-6 ">
                                        <p style="color: red;"><?= $count_gpo ?> rooms available!</p>
                                        <input type="number" name="gpo" min="0" max="<?= $count_gpo ?>" placeholder="1" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 col-6 ">
                                        <h4>Enter Pool+garden villas : </h4>
                                        <i class="fa-regular fa-user"></i>
                                        <p>3</p>
                                        <p class="text-muted">12000/ night</small></p>
                                    </div>
                                    <div class="col-md-4 col-6 ">
                                        <p style="color: red;"><?= $count_pgv ?> rooms available!</p>
                                        <input type="number" name="pgv" min="0" max="<?= $count_pgv ?>" placeholder="1" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 col-6 ">
                                        <h4>Enter 2bedroom pool villas : </h4>
                                        <i class="fa-regular fa-user"></i>
                                        <p>8</p>
                                        <p class="text-muted">25000/ night</small></p>
                                    </div>
                                    <div class="col-md-4 col-6 ">
                                        <p style="color: red;"><?= $count_bpv ?> rooms available!</p>
                                        <input type="number" name="bpv" min="0" max="<?= $count_bpv ?>" placeholder="1" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 col-6 ">
                                        <h4>Enter luxury group stays: </h4>
                                        <i class="fa-regular fa-user"></i>
                                        <p>23</p>
                                        <p class="text-muted">60000/ night</small></p>
                                    </div>
                                    <div class="col-md-4 col-6 ">
                                        <p style="color: red;"><?= $count_lux ?> rooms available!</p>
                                        <input type="number" name="lux" min="0" max="<?= $count_lux ?>" placeholder="1" >
                                    </div>
                                </div>
                            </div>
                            <div class="row my-4 text-center">
                                <div class="col-12">
                                    <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#confirmBooking">
                                        Book Selected Rooms
                                    </button>
                                </div>
                            </div>
                    </form>
                </div>
                <?php endif; ?>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/45851b29cf.js" crossorigin="anonymous"></script>
</body>
</html>
















