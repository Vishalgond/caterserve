<?php
ob_start();
include 'include/header.php';
include 'include/sidebar.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!=0){
    header('Location:login.php');
}
?>

<div class="col-lg-9 col-md-6 col-sm-12">
         <div class="row">
                <div class="col-lg-12 updateprofile-outer">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                            <th scope="col">#Id</th>
                            <th scope="col">Country</th>
                            <th scope="col">City</th>
                            <th scope="col">Palace</th>
                            <th scope="col">Event</th>
                            <th scope="col">Palace No.</th>
                            <th scope="col">Food Type</th>
                            <th scope="col">Contact No.</th>
                            <th scope="col">Date</th>
                            <th scope="col">Email</th>
                            <th scope="col">Status</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $userid = $_SESSION['id'];
                                $select = "Select * from booking where user_id=$userid";
                                $selresult = mysqli_query($con,$select);
                                if(mysqli_num_rows($selresult) > 0){
                                    while($selectrow = mysqli_fetch_assoc($selresult)){
                                
                            ?>
                            <tr>
                                <th scope="row"><?= $selectrow['id']?></th>
                                <td><?= $selectrow['country']?></td>
                                <td><?= $selectrow['city']?></td>
                                <td><?= $selectrow['palace']?></td>
                                <td><?= $selectrow['event']?></td>
                                <td><?= $selectrow['palace_no']?></td>
                                <td><?= $selectrow['food_type']?></td>
                                <td><?= $selectrow['contact_no']?></td>
                                <td><?= $selectrow['date']?></td>
                                <td><?= $selectrow['email']?></td>
                                <td><span class="<?= $selectrow['status']=='pending'? 'bg-warning' : 'bg-danger'?> p-1 rounded text-white"><?= ucfirst($selectrow['status'])?></span></td>
                                <td><?= $selectrow['created_at']?></td>
                                <td>
                                    <?= $selectrow['status']!='cancelled'? '<a href="change-status.php?statusid='
                                    .$selectrow['id']. '" class="pe-2"><i class="fa fa-times-circle text-danger fs-5"></i></a>':'' ?>
                                    <a href="change-status.php?deleteid=<?= $selectrow['id']?>"><i class="fa fa-trash"></i></a></td>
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

