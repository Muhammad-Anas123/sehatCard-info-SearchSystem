<!DOCTYPE html> 
<html lang="en">
	
<!-- doccure/  30 Nov 2019 04:11:34 GMT -->
<?php include("include/links.php")?>
	<body>

		<!-- Main Wrapper -->
		<div class="main-wrapper">
		
			<!-- Header -->
			<?php include("include/header.php")?>
			<style>
				.section-sear { 
	background: #f9f9f9 url(assets/img/indeximg1.jpeg) no-repeat bottom center;
    min-height: 450px;
    background-size: 100% auto;
    position: relative;
    background-blend-mode: Darken;
    padding: 80px 0;
}

			</style>
			<!-- /Header -->
			<section class=" section section-sear">
               
			</section>
			<br>
			<!-- Home Banner -->
			<section class="section ">
				<div class="container-fluid">
					<div class="">
						<div class="banner-header text-center">
							<h1>Search For a Disease</h1>
							<p>You can search a specific desease by its name </p>
						</div>
                         
						<!-- Search -->
						<div class="">
							
							<form action="search_by_text.php" style="margin-left:18% " method="get">
								
								<div class=" form-row ">
								<div class="form-group col-md-4">
											
											
											<select class="form-control"  name="disease" required>
											<option value="">Select Disease name</option>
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


										<div class="form-group col-md-4">
											
											
											<select class="form-control  "  name="city" required>
											<option value="">Select City name</option>
														<?php
                                                        include('include/opendb.php');

														$sql = "select * from city  ";
														print($sql);
														$result1 = $conn->query($sql);
														foreach($result1 as $row) {
															?>
															<option value="<?php echo $row['cname'] ?>"
															
															>
															
															
															<?php echo $row['cname'] ?></option>
														<?php
														}
														?>
														</select>
										</div> 
										<div   >
										<button type="submit" class="btn btn-primary " ><i class="fas fa-search"></i> <span>Search</span></button>
										</div>

								</div>
								
							</form>
						</div>
						<br><br>
						<!-- /Search -->
						
					</div>
				</div>
			</section>
			<!-- /Home Banner -->
			  
			<!-- Clinic and Specialities -->
			<section class="section section-specialities">
				<div class="container-fluid">
					<div class="section-header text-center">
						<h2>Disease Categories</h2>
						<!-- <p class="sub-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p> -->
					</div>
					<div class="container flex">
					<div class="row ">
						
							<!-- Slider -->
							
								<!-- /Slider Item -->
								<?php 

								include("include/opendb.php");
								$query = "SELECT * FROM specialities ";
								$result = $conn->query($query);

								foreach($result as $row) {

								$id=$row['id'];
								$spec_name = $row['specialities'];
								$logo = $row['logo'];

								?>
								<div class="col-md-4  " style="padding-top: 70px;">
								<div class="card-group">
								
								
								<div class="card " >
									<div class="card-body ">
									<div class="speicality-img "  >
																		
									<a  href="speaciality_search.php?id=<?php echo $id;?>">	
									<?php echo"<img  src='admin/logo/$logo' class='img-fluid ' alt='Speciality'>"?>
										<!-- <span><i class="fa fa-circle" aria-hidden="true"></i></span> -->
									</div>
									<br>
									
									<h3 class=" card-title text-center text-info" ><?php echo $spec_name;?></h3>
                                </div>
                              </div>

                             </div>
								</div>
								<br>
								
<?php } ?>


			
								
								
							</div>

							<!-- /Slider -->
							
						</div>
						</div>
					</div>
				</div>   
			</section>	 
			<!-- Clinic and Specialities -->
		  
			<!-- Popular Section -->
			
			<!-- /Popular Section -->
		   
		   <!-- Availabe Features -->
		  	
			<!-- Availabe Features -->
			
			<!-- Footer -->
			<?php include("include/footer.php")?>
			<!-- /Footer -->
		   
	   </div>
	   <!-- /Main Wrapper -->
	  
		<!-- jQuery -->
		<script src="assets/js/jquery.min.js"></script>
		
		<!-- Bootstrap Core JS -->
		<script src="assets/js/popper.min.js"></script>
		<script src="assets/js/bootstrap.min.js"></script>
		
		<!-- Slick JS -->
		<script src="assets/js/slick.js"></script>
		
		<!-- Custom JS -->
		<script src="assets/js/script.js"></script>
		
	</body>

<!-- doccure/  30 Nov 2019 04:11:53 GMT -->
</html>