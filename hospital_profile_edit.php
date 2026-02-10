<!DOCTYPE html>

<?php
	include_once('include/opendb.php');

	session_start();
	
	if(!ISSET($_SESSION['name'])){
		header('location:hospital_login.php');
	}
?>

<html lang="en">
	
<!-- doccure/doctor-profile-settings.html  30 Nov 2019 04:12:14 GMT -->
<?php include("include/links.php")?>
<link rel='stylesheet' type='text/css' href='css/style.css' />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?libraries=places&callback=initMap" async defer></script>



	<body>
	
		<!-- Main Wrapper -->
		<div class="main-wrapper">
		
			<!-- Header -->
			<?php include("include/header.php")?>
			<!-- /Header -->
			<?php
			include("include/opendb.php");
			$id=$_SESSION['name'];
			$sql = "SELECT *
			FROM hospital_reg_info 
			
			WHERE `id`='$id'"; 
			$result = $conn->query($sql);
			foreach($result as $row){

			}
			?>
			<!-- Breadcrumb -->
			<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<!-- <nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Dashboard</li>
								</ol>
							</nav> -->
							
							<center><h1 class="breadcrumb-title"><?= $row['h_name']?></h1></center>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
			
			<!-- Page Content -->
			<div class="content">
				<div class="container-fluid">

					<div class="row">
						<div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">
						
							<!-- Profile Sidebar -->
							<?php include("include/sidebar.php")?>
							<!-- /Profile Sidebar -->
							
						</div>
						<div class="col-md-7 col-lg-8 col-xl-9">
						<?php
						 include('include/opendb.php');
						 $id = $_SESSION['name'];

						$sql = "select * from hospital_reg_info 
						 where `id`='$id'";

						$result1 = $conn->query($sql);
						foreach($result1 as $rows) {
							$h_address = $rows['h_address'];
							$h_city = $rows['h_city'];
							$h_contact = $rows['h_contact'];
							$h_description = $rows['h_description'];
							$type = $rows['type'];
							$provinc = $rows['province'];
							$latitude = $rows['latitude'];
							$longitude = $rows['longitude'];
							
							}
						?>

						
							<!-- Basic Information -->
							<div class="card">
							<div class="card-body">
									<h4 class="card-title">Basic Information</h4>
								<form method="POST" enctype="multipart/form-data">
								
								
									<div class="row form-row">
		
									

										
										<div class="col-md-6">
											<div class="form-group">
												<label>Hospital Address</label>
												<input type="text" class="form-control" name="h_address" value="<?= $h_address?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label>Select City</label>
												<select class="form-control"  name="city" >
								<option ><?= $h_city ?></option>
								<?php
								$sql = "select * from city  ";
								
								$result = $conn->query($sql);
								foreach($result as $row) {
									echo "<option >".$row['cname']."</option>";
									}
								?>
								</select>	
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label>Contact</label>
												<input type="text" class="form-control" name="phone" value="<?= $h_contact ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label>Hospital Type</label>
												
												<select class="form-control"  name="type" >
								                 <option ><?= $type ?></option>
												 <option >PUBLIC HOSPITAL</option>
												 <option >PRIVATE HOSPITAL</option>
												 
								
								                </select>
											     </div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label>Province</label>
												
												<select class="form-control"  name="provinc" >
								                 <option ><?= $provinc ?></option>
												 <option >Kp</option>
												 <option >Punjab</option>
												 <option >Balochistan</option>
												 <option >Sind</option>
												 <option >Gilgit Baltistan</option>
								
								                </select>
											     </div>
										</div>
										

									</div>
									<br>

									
									<h4 class="">Add Location</h4><br>
									<p>Add  latitude and logitude of hospital OR click on the button to add the 
										current location 
									</p>


									<div class="row form-row">
									
									<div class="col-md-6">
											<div class="form-group">
											<label for="clat">Latitude:</label>
											<input type="text" class="form-control"  id="clat" name="clat" value="<?= $latitude?>">	</div>
										</div>
										<div class="col-md-6 ">
											<div class="form-group">
											<label for="clng">Longitude:</label>
											<input type="text" class="form-control" id="clng" name="clng" value="<?= $longitude?>">
											</div>
										</div>
										<input type="button" id="startWatchButton" value="Click to enter your Location" />
									</div><br><br>



								
									<div class="row form-row">
									<div class="col-md-12">
									<h4 class="card-title">About US</h4>
									<div class="form-group mb-0">
										<label>Description	</label>
										<textarea class="form-control" rows="5" name="bio" ><?= $h_description ?></textarea>
									</div>
									</div>
								

									</div>	
									<br>
									<br>
									
									<div class="submit-section submit-btn-bottom">
								<button type="submit" name="submit" class="btn btn-primary submit-btn">Save </button>
							</div>
									
												
											</div>
											<!-- hospital location -->

					   <div class="row">
                <div class=""></div>
                <div class="col-12">
                    <h3 ><center>Location</center></h3>
                    <br>
                    <div class="row">
                        
                        
                        <div class="col-12">
                        <iframe src="https://www.google.com/maps?q=<?= $rows['latitude']?>,<?=  $rows['longitude']?>&h1=es;z=14&output=embed" width="900" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>

					   <!-- /hospital location -->

										</div>
									</div>
							
								
		
								</form>

	

							</div>
							
							</div> 
							
							<!-- basic info php -->
							<?php
          // Database connection
    include('include/opendb.php');
       if(isset($_POST["submit"])){
		$phone=$_POST['phone'];
		$address =$_POST['h_address'];
		$cname =$_POST['city'];
		$typ =$_POST['type'];
		$prov =$_POST['provinc'];
        $longe = $_POST['clng'];
		  $late=$_POST['clat'];
		$bio=$_POST['bio'];
		
	 
	  $conn->query("update hospital_reg_info set h_address = '$address' , h_city = '$cname',h_description	='$bio',h_contact = '$phone',type = '$typ',province = '$prov',latitude='$late',longitude='$longe' where `id`='$id'");
	  echo "<script>window.location.href='hospital_profile_edit.php'</script>";
    
       }
        
        ?>

<script>
function initMap() {
//   var mapLink = $("#mapLink");
  var log = $("#log");
  var watchID;

  $("#startWatchButton").click(function()
   {
    watchID = navigator.geolocation.watchPosition(showPosition, positionError);
   }
  );

  $("#clearWatchButton").click(function()
   {
    navigator.geolocation.clearWatch(watchID);
    logMsg("Stopped watching for location changes.");
   }
  );

  function showPosition(position) {

   /* logMsg("Showing current position."); */

   var coords = position.coords;

   $("#clat").val(coords.latitude);
   $("#clng").val(coords.longitude);

   
   var clat = latitude.dataset.decoder;
   var clng = longitude.dataset.decoder;

   clat.value = position.coords.latitude;
   clng.value = position.coords.longitude;

   mapLink.attr("href", "http://maps.google.com/maps?q=" + $("#clat").val() + ",+" + $("#clng").val() + "+(You+are+here!)&iwloc=A&hl=en");

   mapLink.show();
  }

  function positionError(e) {
   switch (e.code) {
    case 0:
     logMsg("The application has encountered an unknown error while trying to determine your current location. Details: " + e.message);
     break;
    case 1:
     logMsg("You chose not to allow this application access to your location.");
     break;
    case 2:
     logMsg("The application was unable to determine your location.");
     break;
    case 3:
     logMsg("The request to determine your location has timed out.");
     break;
   }
  }

  function logMsg(msg) {
   log.append("<li>" + msg + "</li>");
  }

  mapLink.hide();

}
</script>

		
					
							
							
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->
   
			<!-- Footer -->
			<?php include("include/footer.php")?>
			<!-- /Footer -->
		   
		</div>

	
		<!-- /Main Wrapper -->
	




		<!-- new -->

	  
		<!-- jQuery -->
		<script src="assets/js/jquery.min.js"></script>
		
		<!-- Bootstrap Core JS -->
		<script src="assets/js/popper.min.js"></script>
		<script src="assets/js/bootstrap.min.js"></script>
		
		<!-- Sticky Sidebar JS -->
        <script src="assets/plugins/theia-sticky-sidebar/ResizeSensor.js"></script>
        <script src="assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js"></script>
		
		<!-- Select2 JS -->
		<script src="assets/plugins/select2/js/select2.min.js"></script>
		
		<!-- Dropzone JS -->
		<script src="assets/plugins/dropzone/dropzone.min.js"></script>
		
		<!-- Bootstrap Tagsinput JS -->
		<script src="assets/plugins/bootstrap-tagsinput/js/bootstrap-tagsinput.js"></script>
		
		<!-- Profile Settings JS -->
		<script src="assets/js/profile-settings.js"></script>
		
		<!-- Custom JS -->
		<script src="assets/js/script.js"></script>
		
	</body>

<!-- doccure/doctor-profile-settings.html  30 Nov 2019 04:12:15 GMT -->
</html>


