<?php
include 'include/header.php';
if(isset($_GET['statusid'])){
    $id = $_GET['statusid'];
    $sql = "Update booking set status='cancelled' where id=$id";
    if(mysqli_query($con,$sql)){
        echo "<script>
            alert('Status Changed');
            window.location.href='my-booking.php';
        </script>";
    }
}elseif(isset($_GET['statusid'])){
    $id = $_GET['deleteid'];
    $sql = "Delete booking where id=$id";
    if(mysqli_query($con,$sql)){
        echo "<script>
            alert('Booking Deleted');
            window.location.href='my-booking.php';
        </script>";
    }
}else{
    echo "<script>
            window.location.href='my-booking.php';
        </script>";
}