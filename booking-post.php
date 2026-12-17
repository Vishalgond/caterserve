<?php
include 'include/header.php';
$uid = $_SESSION['id'];
if($_SERVER['REQUEST_METHOD']=='POST'){
    $country = $_POST['country'];
    $city = $_POST['city'];
    $palace = $_POST['palace'];
    $event = $_POST['event'];
    $palace_no = $_POST['palace_no'] ? $_POST['palace_no']:'';
    $food_type = $_POST['food_type'];
    $contact = $_POST['contact'];
    $date = $_POST['date'];
    $email = $_POST['email'];
    $sql = "Insert into booking(user_id,country,city,palace,event,palace_no,food_type,contact_no,date,email,status)
    values($uid,'$country','$city','$palace','$event','$palace_no','$food_type','$contact','$date','$email','pending')";
    if(mysqli_query($con,$sql)){
        $to = $email;
        $subject = "Booking Mail";
        $msg = "Your Booking request sended and replying soon..";
        $header = 'From: vishalgond235@gmail.com' . "\r\n" .
                'Cc: vishalgond235@gmail.com' . "\r\n" .
            'Content-type:text/html;charset=UTF-8'. "\r\n".
            'X-Mailer: PHP/' . phpversion();
        if(mail($to,$subject,$msg,$header)){
            echo "<script>
                alert('Your booking successful');
                window.location.href='booking.php';
            </script>";
        }else{
            print_r( 'Mailer error: ' . error_get_last());
        }
        
    }
}
?>