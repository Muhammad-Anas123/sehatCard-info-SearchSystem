<!DOCTYPE html> 
<html lang="en">
	
<!-- doccure/search.html  30 Nov 2019 04:12:16 GMT -->
<?php include("include/links.php")?>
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
						<div class="col-md-8 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Search</li>
								</ol>
							</nav>
							<!-- <h2 class="breadcrumb-title">2245 matches found for : Dentist In Bangalore</h2> -->
						</div>
						
					</div>
				</div>
			</div> 
			<!-- /Breadcrumb-->
<!-- Page Content -->
	<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-lg-4 col-xl-3 theiaStickySidebar">
			<!-- Search Filter -->
			<div class="card search-filter">
                            <div class="card-header">
				<h4 class="card-title mb-0">Search Filter</h4>
                            </div>
                            <div class="card-body">
<form action="search.php" method="POST"  id="search_form">
<div class="filter-widget">
                                    <h4>Type</h4>
                                    <div>
                                    <label class="custom_check">
                                        <input type="checkbox" name="type[]" value="PUBLIC HOSPITAL">
                                            <span class="checkmark"></span> PUBLIC HOSPITAL
                                    </label>
                                    </div>
                                    <div>
                                        <label class="custom_check">
                                            <input type="checkbox" value="PRIVATE HOSPITAL" name="type[]">
                                            <span class="checkmark"></span> PRIVATE HOSPITAL
                                        </label>
                                    </div>
				</div>


				<div class="filter-widget">
                                    <h4>Cities</h4>
									<?php if($_GET['city']){
                                
								$city_text = $_GET['city'];
								
								
								}?>
								 <div>
                                        <label class="custom_check">
                                            <input type="checkbox" checked="checked" value="<?= $city_text?>" name="city[]">
                                            <span class="checkmark"></span><?= $city_text?>
                                        </label>
                                </div>
                                    <?php
					include('include/opendb.php');				
					
					
						$sql = "SELECT * FROM `city` WHERE NOT cname='$city_text';
						
							";
						$result = $conn->query($sql);
					foreach ($result as $row){	
						          
                                    ?> 
                                    <div>
					<label class="custom_check">
						
                                            <input type="checkbox" name="city[]" value="<?= $row['cname']?>">
						<span class="checkmark"></span> <?= $row['cname']?>
					</label>
                                    </div>
                                        <?php }
									?>
				</div>
				<div class="filter-widget">
                                    <h4>Select Services</h4>
									<?php
					include('include/opendb.php');
					if (isset($_GET['disease'])) {
						$id = $_GET['disease'];
				
						$sql = "SELECT services.id,services.service_name FROM services
						
							INNER JOIN specialities ON services.specialities_id=specialities.id
						   
						WHERE `specialities_id`='$id'";
						$result = $conn->query($sql);
					foreach ($result as $row){	
						          
                                    ?> 
                                    <div>
					<label class="custom_check">
                                            <input type="checkbox" name="specialities[]" value="<?= $row['id']?>">
						<span class="checkmark"></span> <?= $row['service_name']?>
					</label>
                                    </div>
                                        <?php }
									}?>
                                    
									
                                    </div>
					<div class="btn-search">
					<button type="submit" name="submit" class="btn btn-block" >Search</button>
					</div>
</form>	
                                    </div>
				</div>
			</div>
						
			<div class="col-md-12 col-lg-8 col-xl-9">
                            <?php if($_GET['disease']&&$_GET['city']){
                                $disease_text = $_GET['disease'];
								$city_text = $_GET['city'];
								
								$sql = "select specialities from specialities where id=$disease_text ";
														
														$result1 = $conn->query($sql);
														foreach($result1 as $row){
															$specialities=$row['specialities'];
														}
														echo 'Search Disease: ';
														echo $specialities;

														echo '  /Search City: ';
														echo $city_text;
                                 

								$query = "SELECT distinct hospital_reg_info.h_name,hospital_reg_info.h_address,hospital_reg_info.h_city,hospital_reg_info.id FROM hospital_services, hospital_reg_info, specialities ,"
                                    . " services where hospital_services.hospital_id =hospital_reg_info.id and "
                                    . "hospital_services.specialities_id=specialities.id and "
              
                                    . "( specialities.specialities LIKE '%$specialities%' and hospital_reg_info.h_city LIKE '%$city_text%' );";
                               
                                
                            
                            $result = $conn->query($query);
							
                            if($conn->query($query)->fetchColumn() > 0 ){
//                                echo (int)fetchColumn($result);
                            foreach($result as $data){
								$id=$data['id'];
							   
                            ?>
							<!-- jhdjkkfd -->
						
							<div class="card">
                                    <div class="card-body">
                                        <div class="doctor-widget">
                                            <div class="doc-info-left">
                                              
                                                <div class="doc-info-cont">
                                                <h4 class="doc-name"><a href="hospital.php?id=<?=$id?>"><?= $data['h_name']?></a></h4>
                                                    
												<div class="clinic-details">
													<p class="doc-location"><i class="fas fa-map-marker-alt"></i> <?= $data['h_address']?>, <?=$data['h_city']?></p>
													
												</div>
												
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
								<!-- jhdjkkfd -->

                            <?php } }else{
                                 echo '<h3> No Record Found...</h3>';
                            }
                            }else{
                                echo '<h3> No Record Found...</h3>';
                            }?>
			</div>
		</div>
            </div>
        </div>		
			<!-- /Page Content -->
                        <!-- Footer -->
			<?php include("include/footer.php")?>
			<!-- /Footer -->
                </div>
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
		
		<!-- Datetimepicker JS -->
		<script src="assets/js/moment.min.js"></script>
		<script src="assets/js/bootstrap-datetimepicker.min.js"></script>
		
		<!-- Fancybox JS -->
		<script src="assets/plugins/fancybox/jquery.fancybox.min.js"></script>
		
		<!-- Custom JS -->
		<script src="assets/js/script.js"></script>
		
	</body>

<!-- doccure/search.html  30 Nov 2019 04:12:16 GMT -->
</html>