<?php
session_start();
include_once "db_connection.php";

// $email = $_SESSION['email'];
$email = 'nik007guptadu@gmail.com';
// $email = 'earthcarehygieneproduct@gmail.com';
$row = $conn->query("SELECT * FROM `tbl_companies` WHERE `comp_email` = '$email'")->fetch_assoc();
$name = $row['name'];
$comp_id = $row['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/admin-catalogue.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script
  src="https://code.jquery.com/jquery-3.7.1.js"
  integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
  crossorigin="anonymous"></script>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-2 p-0">
            <div class="side">
                <h3 class="p-1 heead">Welcome <br><?=$name?></h3>
                <ul class="side-nav-ul p-0 me-3">
                    <li><a href="user-dashboard.php">Dashboard</a></li>
                    <li><a href="buyleads.php">Buy Leads</a></li>
                    <li><a href="enquiry.php">Enquiry</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="product-services.php">Product & Services</a></li>
                    <li><a href="setting.php">Settings</a></li>
                    <li><a href="signout.php">Sign Out</a></li>
                </ul>
            </div>
        </div>
        <div class="col-10 p-2">
         <div class="head-img">
             <img src="../company_logo/<?=$row['comp_logo']?>" alt="logo">
            <img src="../assets/img/logo-vw.png" alt="logo">
        </div>

    