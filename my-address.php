<?php
ob_start();
include 'include/header.php';
include 'include/sidebar.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!=0){
    header('Location:login.php');
}
$userid = $_SESSION['id'];
$select = "Select * from address where user_id=$userid";
?>

<div class="col-lg-9 col-md-6 col-sm-12">
         <div class="row">
                <div class="col-lg-12 updateprofile-outer">
                    <a href="add-my-address.php" class="btn btn-primary">Add New Address</a>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                            <th scope="col">#Id</th>
                            <th scope="col">House No.</th>
                            <th scope="col">Village/Colony</th>
                            <th scope="col">Block/Sector</th>
                            <th scope="col">District</th>
                            <th scope="col">City</th>
                            <th scope="col">State</th>
                            <th scope="col">Country</th>
                            <th scope="col">Pin Code</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $selresult = mysqli_query($con,$select);
                                if(mysqli_num_rows($selresult) > 0){
                                    while($selectrow = mysqli_fetch_assoc($selresult)){
                                
                            ?>
                            <tr>
                                <th scope="row"><?= $selectrow['id']?></th>
                                <td><?= $selectrow['house_no']?></td>
                                <td><?= $selectrow['village']?></td>
                                <td><?= $selectrow['block']?></td>
                                <td><?= $selectrow['district']?></td>
                                <td><?= $selectrow['city']?></td>
                                <td><?= $selectrow['state']?></td>
                                <td><?= $selectrow['country']?></td>
                                <td><?= $selectrow['pin']?></td>
                                <td><?= $selectrow['created_at']?></td>
                                <td><a href="delete.php"><i class="fa fa-trash"></i></a></td>
                            </tr>
                            <?php         
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <!-- <div class="col-lg-1"></div> -->
            </div>
        </div>

<?php
   include 'include/footer.php';
?>

