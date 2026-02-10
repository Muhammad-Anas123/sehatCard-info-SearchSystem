<!DOCTYPE html> 
<html lang="en">
	
<!-- doccure/doctor-profile.html  30 Nov 2019 04:12:16 GMT -->
<?php include("include/links.php")?>
	<body>

		<!-- Main Wrapper -->
		<div class="main-wrapper">
		
			<!-- Header -->
			<?php include("include/header.php")?>
			<!-- /Header -->
			<?php 

include("include/opendb.php");
if (isset($_GET['id'])) {
    $did = $_GET['id'];	
$sql = "SELECT *
FROM hospital_reg_info

WHERE id=$did"; 
$result=$conn->query($sql);
foreach($result as $info){
    
}
}?>
     
			
			<!-- Breadcrumb -->
			<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							
							<h3 style="color:aliceblue"><center>Welcome To <?= $info['h_name']?></center></h3>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
			
			<!-- Page Content -->
			<div class="content">
				<div class="container">

					<!-- Doctor Widget -->
					
					<!-- /Doctor Widget -->
					
					<!-- Doctor Details Tab -->
					<div class="card">
						<div class="card-body pt-0">
						
							<!-- Tab Menu -->
							<nav class="user-tabs mb-4">
								<ul class="nav nav-tabs nav-tabs-bottom nav-justified">
									<li class="nav-item">
										<a class="nav-link active" href="#doc_overview" data-toggle="tab">Overview</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="#doc_locations" data-toggle="tab">Services </a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="#doc_reviews" data-toggle="tab">Doctors</a>
									</li>
									
								</ul>
							</nav>
							<!-- /Tab Menu -->
							
							<!-- Tab Content -->
							<div class="tab-content pt-0">
							
								<!-- Overview Content -->
								<div role="tabpanel" id="doc_overview" class="tab-pane fade show active">
									<div class="row">
										<div class="col-md-12 col-lg-9">
										
											<!-- About Details -->
											<div class="widget about-widget">
												<h4 class="widget-title">About Us</h4>
												<p><?= $info['h_description']?></p>											</div>
											
											
											
										</div>
									</div>
								</div>
								<!-- /Overview Content -->


								<!-- Diseases with services list -->
								<div role="tabpanel" id="doc_locations" class="tab-pane fade">
									<div class="row">
									<div class="col-1"></div>
										<div class="col-md-12 col-lg-9">
										
											<!-- About Details -->
											<div class="widget about-widget" >
                                              <center><h4 class="widget-title">DISEASES WITH SERVICES LIST</h4></center>
											  
												<div id="accordion " >
										<?php 

						include("include/opendb.php");
						if (isset($_GET['id'])) {
							$did = $_GET['id'];	
						$sql = "SELECT distinct specialities.specialities,specialities.id
						FROM hospital_services
						INNER JOIN hospital_reg_info ON hospital_services.hospital_id =hospital_reg_info.id
						INNER JOIN specialities ON hospital_services.specialities_id=specialities.id
						INNER JOIN services ON hospital_services.service_name=services.id
						WHERE hospital_services.hospital_id=$did"; 
						$result = $conn->query($sql);

						$num=0;
						foreach($result as $row) {

						$sepid=$row['id'];
						$spec_name = $row['specialities'];
																	
						$num++;   
						?>
                    <div class="card">
                    <div class="card-header">
                        <a class="card-link" data-toggle="collapse" href="#c<?php echo $num?>">
                            <h4>+ <?=$spec_name?></h4>
                        </a>
                    </div>
									<?php  
										$sql = "SELECT  services.service_name
						FROM hospital_services
						INNER JOIN hospital_reg_info ON hospital_services.hospital_id =hospital_reg_info.id
						INNER JOIN specialities ON hospital_services.specialities_id=specialities.id
						INNER JOIN services ON hospital_services.service_name=services.id
						WHERE hospital_services.specialities_id=$sepid and hospital_services.hospital_id=$did"; 
						$result = $conn->query($sql);
						foreach($result as $row) {
						$serv_name = $row['service_name']; 
						
						?>
                    <div id="c<?php echo $num?>" class="collapse collapse-horizontal" data-parent="#accordion">
                        
                        <div>
                          
                        <ul class=" list-group-numbered">
                        <li class=" "><span><?=$serv_name?></span></li>
                        </ul>
                        </div>
                    </div>
                    <?php }?>
                    </div>
                    <?php }
                   }?>               
                </div>										                                            </div>
											
											
											
										</div>
									</div>
								</div>
								<!-- /Diseases with services list -->
								
								<!-- Doctor list -->
								<div role="tabpanel" id="doc_reviews" class="tab-pane fade">
									<div class="row">
									<div class="col-1"></div>
										<div class="col-md-12 col-lg-9">
										
											
											<div class="widget about-widget">
											<center><h4 class="widget-title" >DISEASES WITH DOCTORS LIST</h4></center>
												<div id="accordion">
										<?php 

						include("include/opendb.php");
						if (isset($_GET['id'])) {
							$did = $_GET['id'];	
						$sql = "SELECT distinct specialities.specialities,specialities.id
						FROM add_doctor
						INNER JOIN hospital_reg_info ON hospital_reg_info.id=add_doctor.hospital_id
						INNER JOIN specialities ON add_doctor.specialities_id=specialities.id
						WHERE `hospital_id`='$did'";

						$result = $conn->query($sql);

						$num=0;
						foreach($result as $row) {

						$sepid=$row['id'];
						$spec_name = $row['specialities'];
																	
						$num++;   
						?>
                    <div class="card">
                    <div class="card-header">
                        <a class="card-link" data-toggle="collapse" href="#c<?php echo $num?>">
                            <h4>+ <?=$spec_name?></h4>
                        </a>
                    </div>
              <?php  
                  $sql = "SELECT  *
                  FROM add_doctor
                  INNER JOIN hospital_reg_info ON hospital_reg_info.id=add_doctor.hospital_id
                  INNER JOIN specialities ON add_doctor.specialities_id=specialities.id
                   WHERE add_doctor.specialities_id=$sepid and add_doctor.hospital_id=$did"; 
					$result = $conn->query($sql);
					foreach($result as $row) {
					$doctor_name = $row['doctor_name']; 
					
					?>
                    <div id="c<?php echo $num?>" class="collapse collapse-horizontal" data-parent="#accordion">
                        
                        <div>
                          
                        <ul class=" list-group-numbered">
                        <li class=" "><span><?=$doctor_name?></span></li>
                        </ul>
                        </div>
                    </div>
                    <?php }?>
                    </div>
                    <?php }
                   }?>
                  
                   
                   
                </div>
			</div>
											
											
											
										</div>
									</div>
								</div>
								
								
							</div>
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
                        <iframe src="https://www.google.com/maps?q=<?= $info['latitude']?>,<?=  $info['longitude']?>&h1=es;z=14&output=embed" width="1200" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>

					   <!-- /hospital location -->
				</div>				
			</div>		
			<!-- /Page Content -->
   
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
		
		<!-- Fancybox JS -->
		<script src="assets/plugins/fancybox/jquery.fancybox.min.js"></script>
		
		<!-- Custom JS -->
		<script src="assets/js/script.js"></script>
		
	</body>

<!-- doccure/doctor-profile.html  30 Nov 2019 04:12:16 GMT -->
</html>