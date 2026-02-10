<!DOCTYPE html> 
<?php
	include_once('include/opendb.php');

	session_start();
	
	if(!ISSET($_SESSION['name'])){
		header('location:hospital_login.php');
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
						<div class="card services-card">
								<div class="card-body">
									<h4 class="card-title">Services and Specialization</h4>
									<form method="post">
									<div class="row">	
									<div class="col-md-6">
										<div class="form-group">
											<label>Specialization</label>
											
											<select id="special"class="form-control"  name="specialization">
											<option value="0"></option>
														<?php
                                                        include('include/opendb.php');

														$sql = "select * from specialities  ";
														print($sql);
														$result1 = $conn->query($sql);
														foreach($result1 as $row) {
															?>
															<option value="<?php echo $row['id'] ?>"
															
															>
															
															
															<?php echo $row['specialities'] ?></option>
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
											
											<select id="service" name="services[]" class="form-control multiple-select js-example-basic-multiple " 
											 multiple="multiple" >
											<option value="" >
											
											</option>
                                           
	
														</select>
										</div> 
									</div>
									</div>
									<br><br>
											<div>
											<button name="submit" type="submit" class=" btn btn-primary ">Add</button>
											</div>
										
											
										
											
									</form>

								
								</div>              
							</div>
							<?php
          // Database connection
    include('include/opendb.php');
       if(isset($_POST["submit"])){
		$spec=$_POST['specialization'];
		 $serv=$_POST['services'];
		
		//$explode = implode( ",", $_POST[ 'services' ] );
		
		$id=$_SESSION['name'];
		foreach($serv as $service){
			$query=$conn->query("insert into hospital_services (hospital_id,specialities_id,service_name) value ('$id','$spec','$service')");

	
     if($query){
		echo "<script>window.location.href='add_services.php'</script>";
	 
	
	 }
	 
		}
   
       }
        
        ?>
			
				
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



        <script>
$(document).ready(function(){
    $('#special').on('change', function(){
        var specialID = $(this).val();
        if(specialID){
            $.ajax({
     url:"ajaxadd.php",
     method:"POST",
     data:'id='+specialID,
     success:function(data)
     {
      $('#service').html(data);
      $('#service').multiselect('rebuild');
     }
    })
            // $.ajax({
            //     type:'POST',
            //     url:'ajaxData.php',
            //     data:'id='+specialID,
            //     success:function(html){
            //         $('#service').html(html);
                    
            //     }
            // }); 
        }else{
            $('#service').html('<option value="">Select service first</option>');
           
        }
    });
    
 
});
</script>
		
		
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








