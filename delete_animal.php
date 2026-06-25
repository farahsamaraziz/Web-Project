<?php
session_start();
include '../db.php';
if(!isset($_SESSION['admin'])){ header('Location: login.php'); exit(); }

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    mysqli_query($conn, "UPDATE animals SET an_archived='true' WHERE animal_id=$id");
    header("Location: animals.php?msg=Animal+removed+successfully");
    exit();
}
header("Location: animals.php");
