<!DOCTYPE html> 
<?php
	include_once('include/opendb.php');

	session_start();
	
	if(!ISSET($_SESSION['name'])){
		header('location:doctor_login.php');
	}
?>
<html lang="en">
	
<!-- doccure/schedule-timings.html  30 Nov 2019 04:12:09 GMT -->
<?php include("include/links.php")?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/js/select2.min.js"></script>
<link href="//cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/css/select2.min.css" rel="stylesheet" />
	<body>

		<!-- Main Wrapper -->
		<div class="main-wrapper">
		
			<!-- Header -->
			<?php include("include/header.php")?>
			<!-- /Header -->
				
			<!-- Breadcrumb -->
			<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Profile Settings</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Profile Settings</h2>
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
							<?php include("include/doctor_sidebar.php")?>
							<!-- /Profile Sidebar -->
							
						</div>
						<div class="col-md-7 col-lg-8 col-xl-9">
						<div class="card services-card">
								<div class="card-body">
									<h4 class="card-title">Services and Specialization</h4>
									<form method="post">
									<div class="row">	
									<div class="col-md-6">
										<div class="form-group">
											<label>Specialization</label>
											<select class="form-control"  name="specialization">
											<option value="0"></option>
														<?php
                                                        include('include/opendb.php');

														$sql = "select * from specialities";
														print($sql);
														$result1 = $conn->query($sql);
														foreach($result1 as $row) {
															?>
															<option value="<?php echo $row['specialities'] ?>"><?php echo $row['specialities'] ?></option>
														<?php
														}
														?>
														</select>
										</div> 
									</div>
									</div>
									<div class="row">	
									<div class="col-md-6">
										<div class="">
											<label>Services</label>
											
											<select name="services[]" class="form-control multiple-select js-example-basic-multiple " 
											 multiple="multiple" >
											<option value="0"></option>
														<?php
                                                            include('include/opendb.php');

														$sql = "select * from services";
														print($sql);
														$result1 = $conn->query($sql);
														foreach($result1 as $row) {
															?>
															<option value="<?php echo $row['service_name'] ?>"><?php echo $row['service_name'] ?></option>
														<?php
														}
														?>
														</select>
										</div> 
									</div>
									</div>
									<br><br>
											<div>
											<button name="practice" type="submit" class=" btn btn-primary ">practice</button>
											</div>
										
											
										
											
									</form>

								
								</div>              
							</div>
							<?php
          // Database connection
    include('include/opendb.php');
       if(isset($_POST["practice"])){
		$spec=$_POST['specialization'];
		$serv=$_POST['services'];
		
		$did=$fetch['did'];
		foreach($serv as $row){
			$query=$conn->query("insert into doctor_specialization(doctor_id,specialitie_name,service_name) VALUES('$did','$spec','$row')");

		}

		echo "<script>window.location.href='schedule-timings.php'</script>";
	 
	

	 
    
   
       }
        
        ?>
							
				
							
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
		
		<!-- Add Time Slot Modal -->
	
		<!-- /Add Time Slot Modal -->
		
		<!-- Edit Time Slot Modal -->
		
		
		<!-- /Edit Time Slot Modal -->

		<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
		
		<script type="text/javascript">
$(".js-example-basic-multiple").select2();
</script>
	  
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
		
		<!-- Custom JS -->
		<script src="assets/js/script.js"></script>
		
	</body>

<!-- doccure/schedule-timings.html  30 Nov 2019 04:12:09 GMT -->
</html>








