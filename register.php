<?php
 
include('header.php');
?>
<div class="w3l-about-breadcrumb w3l-search-results py-5 text-center">
    <div class="container py-lg-4 py-md-3">
       
        <h3 class="title-big">User Register</h3>
    </div>
</div>
<div class="ads-grid_shop">
    <div class="shop_inner_inf">
        <?php
        if(isset($_GET['msg'])){
        ?>
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-8 mt-5">
                <div class="alert alert-primary alert-dismissible " role="alert">
                    <strong><?php echo $_GET['msg']?></strong> 
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
        <?php
        }
        ?>
        <div class="inner_section_w3ls" >
            <div class="container">
                <div class="row">
                    <div class="col-md-2"></div>
                    <div class="col-md-8 contact_grid_right" >
                        <form method="post">
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Name</label>
                                <div class="col-sm-10">
                                <input type="text" name="name" class="form-control" required >
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Contact</label>
                                <div class="col-sm-10">
                                <input type="text" name="contact" pattern="[6-9]{1}[0-9]{9}" class="form-control"  required >
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Email address</label>
                                <div class="col-sm-10">
                                <input type="email" name="email" class="form-control"  required >
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Password</label>
                                <div class="col-sm-10">
                                <input type="password" name="password" class="form-control" required >
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">City</label>
                                <div class="col-sm-10">
                                <input type="text" name="city" class="form-control" required >
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">State</label>
                                <div class="col-sm-10">
                                <input type="text" name="state" class="form-control" required >
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Pincode</label>
                                <div class="col-sm-10">
                                <input type="text" name="pincode" class="form-control" required >
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Address</label>
                                <div class="col-sm-10">
                                <textarea name="address" class="form-control" required></textarea>
                                </div>
                            </div>
                            <center>
                                <button type="submit" name="login" class="btn btn-primary my-4">Submit</button>
                            </center>
                        </form>
                    
                    <div class="clearfix"> </div>
                </div>
            </div>
        </div>

        <div class="clearfix"></div>

    </div>
</div>
<?php
include('footer.php');
?>
<?php
if(isset($_REQUEST['login'])){
    $name=$_REQUEST['name'];
	$email=$_REQUEST['email'];
	$password=$_REQUEST['password'];
    $contact=$_REQUEST['contact'];
    $city=$_REQUEST['city'];
    $state=$_REQUEST['state'];
    $address=$_REQUEST['address'];
	include('config.php');
	$query="INSERT INTO `create_account`(`user_name`, `user_email`, `password`, `contact`, `city`, `state`, `address`) VALUES ('$name','$email','$password','$contact','$city','$state','$address')";
	$res=mysqli_query($conn,$query);
	if($res>0){
        $_SESSION["user"] ='user';
        $_SESSION["user_email"] = $email;
		echo "<script>window.location.assign('welcome_user.php')</script>";
	}
	else{
		echo "<script>window.location.assign('register.php?msg=Error!Try Again later.')</script>";
	}
}

?>