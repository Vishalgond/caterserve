<?php
if(isset($_GET['id'])){
    include 'layout/header.php';
    $id = $_GET['id'];
    $sql = "Delete from menus where id=$id";
    if(mysqli_query($con,$sql)){
        header('Location:menus.php');
    }
}
?>