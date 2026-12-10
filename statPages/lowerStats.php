<?php
    session_start();
    // DEBUG CODE _ 
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
    // DEBUG CODE _ 

    require_once('../dbconnect.php');
    require('listDisplayer.php');
    $lowerStats = [];
    if(isset($_SESSION["currUser"])){
        // create listDisplayer class object 
        $lowerStatsDisplay = new ListDisplayer("lower_lift", $db);
        $lowerStats = $lowerStatsDisplay->getDisplayArray();
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="css/main.css">
    <title>Lower Body Statistics</title>
</head>

<body>
    <nav class="navbar navbar-expand-sm navbar-dark" style="background-color: #5c4190;">
        <div class="container-fluid" >
            <a class="navbar-brand" href="#">Lower Body Exercise Stats</a>
        <?php include 'nav_bar.php'; ?>
    </nav>
    <?php if (empty($lowerStats)): ?>
        <p>No stats logged.</p>
    <?php else: ?>
        <section class="intro">
            <div class="gradient-custom-1 h-100">
                <div class="mask d-flex align-items-center h-75">
                <div class="container">
                    <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="table-responsive bg-white">
                        <table class="table mb-0">
                            <thead>
                            <tr>
                                <th scope="col">Exercise Name</th>
                                <th scope="col">Weight</th>
                                <th scope="col">Date</th>
                            </tr>
                            </thead>

            <tbody>
                <?php foreach ($lowerStats as $row): ?>
                    <tr>
                        <th scope="row" style="color: #666666;"><?= htmlspecialchars($row['exercise_name'])?></th>
                        <td><?= htmlspecialchars($row['weight'])?></td>
                        <td><?= htmlspecialchars((new DateTime($row['date']))->format('m.d.Y')) ?></td>
                    </tr>
                <?php endforeach; ?>
                    </tbody>
                    </table>
                    </div>
                </div>
                </div>
            </div>
            </div>
            </div>
        </section>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>
