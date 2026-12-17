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
                <div class="col-lg-2"></div>
                <div class="col-lg-8 updateprofile-outer">
                        <form class="update-form">
                            <div class="profile-image">
                                <img src="images/testimonial-3.jpg" alt="">
                            </div>
                            <fieldset>
                                <legend>Update Profile</legend>
                                <div class="outer">
                                    <div class="right">
                                        <label for="name">Name</label>
                                        <input type="text" id="name" name="name" class="form-control">
                                    </div>
                                    <div class="right">
                                    <label for="email">Email id</label>
                                    <input type="email" id="email" name="email" class="form-control">
                                </div>
                                </div>
                                <div class="outer">
                                    <div class="right">
                                        <label for="no">Phone Number</label>
                                        <input type="number" id="no" name="no" class="form-control">
                                    </div>
                                <div class="right">
                                    <label for="dob">Date Of Birth</label>
                                    <input type="datetime-local" id="dob" name="dob" class="form-control">
                                    </div>
                                </div>
                                <div class="outer">
                                <div class="right">
                                    <label class="w-100" for="gen">Gender</label>
                                    <input type="radio" id="gen" name="gen">Male
                                    <input type="radio" id="gen" name="gen">Female
                                    <input type="radio" id="gen" name="gen">Other
                                </div>
                                <div class="right">
                                <label for="state">State</label>
                                <select class="form-control">
                                        <option>Rajasthan</option>
                                        <option selected>Uttar Pradesh</option>
                                        <option>Haryana</option>
                                        <option>Himachal Pradesh</option>
                                </select>
                                </div>
                                </div>
                                <div class="outer">
                                <div class="right">
                                <label for="city">City</label>
                                <select class="form-control">
                                        <option>Ayodhya</option>
                                        <option selected>Ambedkar Nagar</option>
                                        <option>Gonda</option>
                                        <option>Besti</option>
                                </select>
                                </div>
                                <div class="right">
                                    <label for="file">Photo</label>
                                    <input type="file" id="file" multiple name="file" class="form-control">
                                    </div>
                                </div>
                                <div class="outer">
                                    <input type="submit" value="save">
                                    <!-- <input type="reset"  value="clear"> -->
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
