<?php
ob_start();
include 'include/header.php';
include 'include/sidebar.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!=0){
    header('Location:login.php');
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    $house = $_POST['house'];
    $village = $_POST['village'];
    $block = $_POST['block'];
    $district = $_POST['district'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pin = $_POST['pin'];
    $country = $_POST['country'];
    $userid = $_SESSION['id'];
    $query = "Insert into address(user_id,house_no,village,block,district,city,state,pin,country)
    values($userid,'$house','$village','$block','$district','$city','$state','$pin','$country')";
    if(mysqli_query($con,$query)){
        echo "<script>
            alert('Address added successfully');
            window.location.href='my-address.php';
        </script>";
    }
}
?>
    <div class="col-lg-9 col-md-6 col-sm-12">
         <div class="row">
                <div class="col-lg-2"></div>
                <div class="col-lg-8 updateprofile-outer">
                        <form class="update-form" method="post" action="<?= $_SERVER['PHP_SELF']?>" enctype="multipart/form-data">
                            <fieldset>
                                <legend>My Address</legend>
                                <div class="outer">
                                    <div class="right">
                                        <label for="name">House No.</label>
                                        <input type="text" id="name" name="house" class="form-control">
                                    </div>
                                    <div class="right">
                                    <label for="email">Village/Colony</label>
                                    <input type="text" id="email" name="village" class="form-control">
                                </div>
                                </div>
                                <div class="outer">
                                    <div class="right">
                                        <label for="no">Block/Sector</label>
                                        <input type="number" id="no" name="block" class="form-control">
                                    </div>
                                <div class="right">
                                    <label for="dob">District</label>
                                    <input type="text" id="dob" name="district"  class="form-control">
                                    </div>
                                </div>
                                <div class="outer">
                                <div class="right">
                                <label for="city">City</label>
                                <input type="text" name="city" id="city"/>
                                </div>
                                <div class="right">
                                <label for="state">State</label>
                                <select class="form-control" name="state">
                                    <option value="">--Select State--</option>
                                    <?php $state = ['uttar pradesh','uttarakhand','bihar'];
                                        foreach($state as $st){
                                    ?>
                                        <option value="<?= $st;?>"><?= ucfirst($st);?></option>
                                    <?php    
                                        }
                                    ?>
                                </select>
                                </div>
                                </div>
                                <div class="outer">
                                    <div class="right">
                                        <label for="pin">Pin Code</label>
                                        <input type="text" name="pin" id="pin"/>
                                    </div>
                                    <div class="right">
                                        <label for="country">Country</label>
                                        <input type="text" name="country" id="country"/>
                                    </div>
                                </div>
                                <div class="outer">
                                    <input type="submit" value="save">
                                </div>
                            </fieldset>
                        </form>
                     </div>
                <div class="col-lg-2"></div>
            </div>
        </div>
<?php
   include 'include/footer.php';
?>
