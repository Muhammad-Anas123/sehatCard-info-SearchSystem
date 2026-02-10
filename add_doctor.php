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
						
						
                        <div class="row">
						<div class="col-sm-12">
							<div class="card">
								<div class="card-body">
								<form method="POST">
									<div class="mb-3 form-group">
									
								<label for="exampleFormControlSelect1">Specialization</label>
								<select class="form-control"  name="special">
								<option value="0">Select Specialization</option>
								<?php
								$sql = "select * from specialities  ";
								
								$result = $conn->query($sql);
								foreach($result as $row) {
									echo "<option value=".$row['id'].">".$row['specialities']."</option>";
									}
								?>
								</select>										
								</div>
									<div class="mb-3 form-group">
										<label for="exampleInputPassword1" class="form-label">Doctor Name</label>
										<input type="text" class="form-control" name="dname">
									</div>
																	
									<button type="submit" name="submit" class="btn btn-primary">Add</button>
								</form>
								<?php
                        // Database connection
                        include('include/opendb.php');
						$sql = "select * from specialities  ";
						$result = $conn->query($sql);
                        if (isset($_POST["submit"])) {
                            $hid=$_SESSION['name'];
                            $id = $_POST['special'];
							$dname=$_POST['dname'];
                            $insert=$conn->query("insert into add_doctor(hospital_id,specialities_id,doctor_name) VALUE('$hid','$id','$dname')");
                          
							if($insert){
								echo "<script>window.location.href='add_doctor.php'</script>";

							}
                        }
                        ?>
							

													
											
												
										
								</div>
							</div>
						</div>			
					</div>
                    <div class="row">
						<div class="col-sm-12">
							<div class="card">
								<div class="card-body">
									<div class="table-responsive">
										<table id="example" class=" table table-hover table-center mb-0">
											<thead>
												<tr>
												   <th>#</th>
													<th>Specialities</th>
													<th>Doctor</th>
                                                    <th>Delete</th>
                                                    <!-- <th>Edit</th> -->
												
												</tr>
											</thead>
											<tbody>
                                            <?php 

                                                        include("include/opendb.php");
                                                        $id=$_SESSION['name'];
                                                        $sql = "SELECT add_doctor.id,add_doctor.doctor_name,specialities.specialities
                                                        FROM add_doctor 
                                                        INNER JOIN hospital_reg_info ON hospital_reg_info.id=add_doctor.hospital_id
														-- INNER JOIN services ON services.specialities_id=specialities.id
														INNER JOIN specialities ON add_doctor.specialities_id=specialities.id
                                                        WHERE `hospital_id`='$id'"; 
                                                        $result = $conn->query($sql);

                                                         $num=0;
                                                        foreach($result as $row) {
                                                       
                                                         $serid=$row['id'];
														$spec_name = $row['specialities'];
														$doctor_name = $row['doctor_name']; 
                                                                                                           
														$num++;   
                                                        ?>
                                                        <tr>
                                                        <td><?php echo $num?></td>
                                                        <td><?php echo $spec_name?></td>
                                                        <td><?php echo $doctor_name?></td>
														
														<td><a href="delete_doctor.php?id=<?php echo $serid?>" class="btn btn-sm bg-danger-light">
                                                         <i class="fe fe-trash">Delete</i> 
                                                          </a></td>
																
                                                                <!-- <td><a href="edit_services.php?id=">Edit </td> -->
                                                              
                                                        </tr>
                                                        <?php }
														
														?>
                                                       
                                               
												
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>			
					</div>

	


					    </div>
						</div>
							<!-- basic info php -->
							
					
							
							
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


