<!DOCTYPE html> 

<?php
	include_once('include/opendb.php');

	session_start();
	
	if(!ISSET($_SESSION['name'])){
		header('location:hospital_login.php');
	}
?>
<html lang="en">

	
<!-- doccure/doctor-dashboard.html  30 Nov 2019 04:12:03 GMT -->

<head>
	<?php include("include/links.php")?> 
    
    
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <style>
    
    </style>
    </head>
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
					<div class="col-md-12 col-lg-8 col-xl-9">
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
													<th>Services</th>
                                                    <th>Delete</th>
                                                    <!-- <th>Edit</th> -->
												
												</tr>
											</thead>
											<tbody>
                                            <?php 

                                                        include("include/opendb.php");
                                                        $id=$_SESSION['name'];
                                                        $sql = "SELECT hospital_services.id,services.service_name,specialities.specialities
                                                        FROM hospital_services 
                                                        INNER JOIN specialities ON hospital_services.specialities_id=specialities.id
														-- INNER JOIN services ON services.specialities_id=specialities.id
														INNER JOIN services ON hospital_services.service_name=services.id
                                                        WHERE `hospital_id`='$id'"; 
                                                        $result = $conn->query($sql);

                                                         $num=0;
                                                        foreach($result as $row) {
                                                       
                                                         $serid=$row['id'];
														$spec_name = $row['specialities'];
														$serv_name = $row['service_name']; 
                                                                                                           
														$num++;   
                                                        ?>
                                                        <tr>
                                                        <td><?php echo $num?></td>
                                                        <td><?php echo $spec_name?></td>
                                                        <td><?php echo $serv_name?></td>
														
														<td><a href="delete_specialities.php?id=<?php echo $serid?>" class="btn btn-sm bg-danger-light">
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
			</div>
							
					</div>
				</div>
			</div>
			
							<!-- /Doctor Widget -->

							

							

		
					</div>
						
					
					</div>

				</div>

			</div>	
			<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.16/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function() {
    $('#example').DataTable();
} );
</script>	
			<!-- /Page Content -->
   
			<!-- Footer -->
			<?php include("include/footer.php")?>
			<!-- /Footer -->
		   
		</div>
		<!-- /Main Wrapper -->
	  
		<!-- jQuery -->
		<!-- <script src="assets/js/jquery.min.js"></script> -->
		
		<!-- Bootstrap Core JS -->
		<script src="assets/js/popper.min.js"></script>
		<script src="assets/js/bootstrap.min.js"></script>
		
		<!-- Sticky Sidebar JS -->
        <script src="assets/plugins/theia-sticky-sidebar/ResizeSensor.js"></script>
        <script src="assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js"></script>
		
		<!-- Circle Progress JS -->
		<script src="assets/js/circle-progress.min.js"></script>
		
		<!-- Custom JS -->
		<script src="assets/js/script.js"></script>
		
	</body>

<!-- doccure/doctor-dashboard.html  30 Nov 2019 04:12:09 GMT -->
</html>