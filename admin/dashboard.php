<?php
include 'handle.php';
$db=new handle();
$stmt=$db->tosql()->prepare('select sum(net) as net from new');
$stmt->execute();
$result=$stmt->fetchAll(PDO::FETCH_ASSOC);
$net_sales=$result[0]["net"];

$stmt=$db->tosql()->prepare('select count(*) as net from new');
$stmt->execute();
$result=$stmt->fetchAll(PDO::FETCH_ASSOC);
$net_bookings=$result[0]["net"];

$stmt=$db->tosql()->prepare('select coalesce(sum(pre),0) as pre ,coalesce(sum(gar),0) as gar,coalesce(sum(poo),0) as poo,coalesce(sum(gpo),0) as gpo,coalesce(sum(pgv),0) as pgv,coalesce(sum(bpv),0) as bpv,coalesce(sum(lux),0) as lux from new where checkout > curdate()');
$stmt->execute();
$result=$stmt->fetchAll(PDO::FETCH_ASSOC);
$booked = $result[0];
$count_pre=10-$booked["pre"];
$count_gar=10-$booked["gar"]; 
$count_poo=10-$booked["poo"]; 
$count_gpo=10-$booked["gpo"]; 
$count_pgv=10-$booked["pgv"]; 
$count_bpv=10-$booked["bpv"]; 
$count_lux=10-$booked["lux"];
$rooms_avail=$count_bpv+$count_gar+$count_gpo+$count_lux+$count_pgv+$count_poo+$count_pre;

$stmt=$db->tosql()->prepare('select sum(net) as net from new where month(checkout)=month(current_date())');
$stmt->execute();
$result=$stmt->fetchAll(PDO::FETCH_ASSOC);
$monthly_sales=$result[0]["net"];

$stmt=$db->tosql()->prepare('select sum(net) as net from new where year(checkout)=year(current_date())');
$stmt->execute();
$result=$stmt->fetchAll(PDO::FETCH_ASSOC);
$annual_sales=$result[0]["net"];

$stmt=$db->tosql()->prepare('select coalesce(sum(net),0) as net from new where date(checkout)=current_date()');
$stmt->execute();
$result=$stmt->fetchAll(PDO::FETCH_ASSOC);
$daily_sales=$result[0]["net"];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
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
        <div class="container mt-2">
            <div class="row">
                <div class="col-12 d-flex gap-3 dashboard_heading">
                    <i class="fa-solid fa-chart-line"></i>
                    <h1>Sales dashboard</h1>
                </div>
            </div>

        </div>
    </div>
    <div class="container-fluid">
        <div class="container my-4 ">
            <div class="row gap-4 text-center">
                <div class="col-md-5 col-12 dash">
                    <h4>Rs. <?= $net_sales ?> +</h4>
                    <h4>worth sales till date</h4>
                </div>
                <div class="col-md-5 col-12 dash">
                    <h4>Rs. <?= $annual_sales ?> +</h4>
                    <h4>worth sales this annum</h4>
                </div>
                <div class="col-md-5 col-12 dash">
                    <h4>Rs. <?= $monthly_sales ?> +</h4>
                    <h4>worth sales this month</h4>
                </div>
                <div class="col-md-5 col-12 dash">
                    <h4>Rs. <?= $daily_sales ?> +</h4>
                    <h4>worth sales today</h4>
                </div>
                <div class="col-md-5 col-12 dash ">
                    <h4><?= $net_bookings ?> +</h4>
                    <h4>bookings so far</h4>
                </div>
                <div class="col-md-5 col-12 dash">
                    <h4><?= $rooms_avail ?> +</h4>
                    <h4>Rooms available </h4>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="container mt-2">
            <div class="row">
                <div class="col-12 d-flex gap-3 ">
                    <h1>Room availability</h1>
                </div>
            </div>

        </div>
    </div>
    <div class="container-fluid ">
        <div class="container pt-4 mb-4">
            <div class="card mb-3">
                <div class="card-body overflow-auto ">
                    <table class="table table-hover align-middle ">
                        <thead>
                            <tr>
                                <th>Room type</th>
                                <th>Vacant</th>
                                <th>Occupied</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Premium rooms</td>
                                <td><?= $count_pre ?></td>
                                <td><?= 10-$count_pre ?></td>
                            </tr>
                            <tr>
                                <td>Garden rooms</td>
                                <td><?= $count_gar ?></td>
                                <td><?= 10-$count_gar ?></td>
                            </tr>
                            <tr>
                                <td>Pool villa</td>
                                <td><?= $count_poo ?></td>
                                <td><?= 10-$count_poo ?></td>
                            </tr>
                            <tr>
                                <td>Grand Pool villa</td>
                                <td><?= $count_gpo ?></td>
                                <td><?= 10-$count_gpo ?></td>
                            </tr>
                            <tr>
                                <td>Garden + Pool villa</td>
                                <td><?= $count_pgv ?></td>
                                <td><?= 10-$count_pgv ?></td>
                            </tr>
                            <tr>
                                <td>2bed Pool villa</td>
                                <td><?= $count_bpv ?></td>
                                <td><?= 10-$count_bpv ?></td>
                            </tr>
                            <tr>
                                <td>Luxury stay</td>
                                <td><?= $count_lux ?></td>
                                <td><?= 10-$count_lux ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://kit.fontawesome.com/45851b29cf.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>