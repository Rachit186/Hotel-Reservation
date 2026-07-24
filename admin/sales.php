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

$currsearch=isset($_GET['currsearch']) ? trim($_GET['currsearch']):'';
$currsearch_stmt="%$currsearch%";
$currcount_stmt='select count(*) from new';
if (!empty($_GET["currsearch"])){
    $currcount_stmt .= ' where uid like ? and checkout> curdate()' ;
    $currcount_stmts=$db->tosql()->prepare($currcount_stmt);
    $currcount_stmts->execute([$currsearch_stmt]);
}else{
    $currcount_stmts=$db->tosql()->prepare($currcount_stmt);
    $currcount_stmts->execute();
}
$currsearch_records=$currcount_stmts->fetchColumn();
$currpages=ceil($currsearch_records/$rec_per);

$currpage = isset($_GET['currpage']) && is_numeric($_GET['currpage']) ? (int)$_GET['currpage'] : 1;
$curroffset = ($currpage - 1) * $rec_per;
$currsql = "SELECT * FROM new";
if (!empty($currsearch)) {
    $currsql .= " where uid like ? and checkout> curdate()";
}
$currsql .= " limit $rec_per offset $curroffset";

$currstmt = $db->tosql()->prepare($currsql);
if (!empty($currsearch)) {
    $currstmt->execute([$currsearch_stmt]);
} else {
    $currstmt->execute();
}
$currresult = $currstmt->fetchAll(PDO::FETCH_ASSOC)

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales</title>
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

    <h1 class="heading">Current booking</h1>
    <div class="container-fluid">
        <div class="container">
            <form action="" method="get" class="d-flex w-50">
                <input type="text" name="currssearch" class="form-control " placeholder="Search for name...">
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
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($currstmt->rowCount()>0): ?>
                                <?php foreach ($currresult as $row):?>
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
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="13" class="text-center"> No reservation found </td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if ($currpages>1): ?>
            <nav aria-label="Page Navigation" >
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= ($currpage <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?currpage=<?= $page - 1 ?>&currsearch=<?= urlencode($currsearch) ?>">Previous</a>
                    </li>
                    
                    <?php for($i = 1; $i <= $currpages; $i++): ?>
                        <li class="page-item <?= ($currpage == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?currpage=<?= $i ?>&currsearch=<?= urlencode($currsearch) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <li class="page-item <?= ($currpage >= $currpages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?currpage=<?= $currpage + 1 ?>&currsearch=<?= urlencode($currsearch) ?>">Next</a>
                    </li>
                </ul>
            </nav>
            <?php endif;?>
        </div>
    </div>

    <h1 class="heading">Archive</h1>
    <div class="container-fluid">
        <div class="container">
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
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="13" class="text-center"> No reservation found </td></tr>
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

    <script src="https://kit.fontawesome.com/45851b29cf.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>