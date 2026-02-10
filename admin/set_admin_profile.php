<!DOCTYPE html>
<?php
	include_once('include/opendb.php');

	session_start();
	
	if(!ISSET($_SESSION['name'])){
		header('location:admin_login.php');
	}
?>
<html lang="en">
    
<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/settings.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:46 GMT -->
    <head>
	<?php include("include/links.php")?>
    </head>
    <body>
	
		<!-- Main Wrapper -->
        <div class="main-wrapper">
		
			<!-- Header -->
			<?php include("include/header.php")?>

              <!-- /Header -->

              <!-- Sidebar -->
             <?php include("include/sidebar.php")?>

                <!-- /Sidebar -->
                <div class="page-wrapper">
                <div class="content container-fluid">

				
				
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
								<h3 class="page-title">Profile Settings</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
									<li class="breadcrumb-item"><a href="javascript:(0)">Settings</a></li>
									<li class="breadcrumb-item active">Profile Settings</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<div class="row">
						
						<div class="col-12">
							
							<!-- General -->
							
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Profile Setting</h4>
									</div>
									<div class="card-body">
									<form method="POST" enctype="multipart/form-data">
										<div class="row form-row">
											<div class="col-12 col-sm-6">
												<div class="form-group">
													<label> Name</label>
													<input type="text" class="form-control" value="<?php  echo $fetch['name']?>" name="name" required >
												</div>
											</div>
										
											
											<div class="col-12 col-sm-6">
												<div class="form-group">
													<label>Email ID</label>
													<input type="email" class="form-control" value="<?php  echo $fetch['email']?>"  name="email" required>
												</div>
											</div>
											<div class="col-12 col-sm-6">
												<div class="form-group">
													<label>Mobile</label>
													<input type="text" name="mobile" class="form-control" required>
												</div>
											</div>
											<div class="col-12 col-sm-6">
											<div class="form-group">
												<label for="exampleInputFile">Upload Image</label>
												<div class="input-group">
												<div class="custom-file">
													<input type="file" class="custom-file-input" id="exampleInputFile" name="image">
													<label class="custom-file-label" for="exampleInputFile">Choose file</label>
												</div>
												
											</div>
											
											</div>
											
											</div>
											<div class="col-12">
												<h5 class="form-title"><span>Address</span></h5>
											</div>
											<div class="col-12">
												<div class="form-group">
												<label>Address</label>
													<input type="text" class="form-control" name="address" required>
												</div>
											</div>
											<div class="col-12 col-sm-6">
												<div class="form-group">
													<label>City</label>
													<input type="text" class="form-control" name="city" required >
												</div>
											</div>
										
											
											<div class="col-12 col-sm-6">
												<div class="form-group">
													<label>Country</label>
													<input type="text" class="form-control" name="country" required >
												</div>
											</div>
										</div>
										<button type="submit" class="btn btn-primary btn-block" name="update">Submit</button>
									</form>
									</div>
								</div>
							
							<!-- /General -->
								
						</div>
					</div>
					
				</div>			
			</div>
		<!-- /Main Wrapper -->
		
		<!-- jQuery -->
        <script src="assets/js/jquery-3.2.1.min.js"></script>
		
		<!-- Bootstrap Core JS -->
        <script src="assets/js/popper.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
		
		<!-- Slimscroll JS -->
        <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
		
		<!-- Custom JS -->
		<script  src="assets/js/script.js"></script>
		

<?php
          // Database connection
      include('include/opendb.php');
       if(isset($_POST["update"])){
		$mobile=$_POST['mobile'];
		$address =$_POST['address'];
        $city=$_POST['city'];
        $country=$_POST['country'];
		
        $image = '';
        $dir="upload/";
        $date = date('Y-m-d H:i:s');
              $arr = explode(":",$date);
              $d1=$arr[0];
              $d2=$arr[1];
              $d3=$arr[2];
              $finalDate=$d1."-".$d2."-".$d3;
      $image=$_FILES['image']['name'];
       $temp_name=$_FILES['image']['tmp_name'];
       $image= $finalDate.'_'.$image;
       $fdir= $dir.$image;
      move_uploaded_file($temp_name,$fdir);
	 
      $update=("update admin_profile set mobile = '$mobile' ,image='$image',address='$address',city='$city',country='$country'   where id='".$id."'");
     $result= $conn->query($update);
     if($result){
      echo "<script>window.location.href='profile.php'</script>";
     }
   
       }
        
        ?>


    </body>

<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/settings.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:46 GMT -->
</html>