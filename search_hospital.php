<!DOCTYPE html> 
<html lang="en">
	
<!-- doccure/blank-page.html  30 Nov 2019 04:12:20 GMT -->
<head>
		<meta charset="utf-8">
		<title>Doccure</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
		
		<!-- Favicons -->
		<link href="assets/img/favicon.png" rel="icon">
		
		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="assets/css/bootstrap.min.css">
		
		<!-- Fontawesome CSS -->
		<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
		<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
		
		<!-- Main CSS -->
		<link rel="stylesheet" href="assets/css/style.css">
		
		<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
		<style>
	/* Custom style */
    .accordion-button::after {
      background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 16 16' fill='%23333' xmlns='http://www.w3.org/2000/svg'%3e%3cpath fill-rule='evenodd' d='M8 0a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2H9v6a1 1 0 1 1-2 0V9H1a1 1 0 0 1 0-2h6V1a1 1 0 0 1 1-1z' clip-rule='evenodd'/%3e%3c/svg%3e");
      transform: scale(.7) !important;
    }
    .accordion-button:not(.collapsed)::after {
      background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 16 16' fill='%23333' xmlns='http://www.w3.org/2000/svg'%3e%3cpath fill-rule='evenodd' d='M0 8a1 1 0 0 1 1-1h14a1 1 0 1 1 0 2H1a1 1 0 0 1-1-1z' clip-rule='evenodd'/%3e%3c/svg%3e");
    }
</style>
	
	</head>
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
			<!-- /Breadcrumb -->
			
			<!-- Page Content -->
			<div class="content">
				<div class="container-fluid">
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
                                                  
												
												</tr>
											</thead>
											<tbody>
                                            <?php 

                                                        include("include/opendb.php");
                                                        if (isset($_GET['id'])) {
                                                            $did = $_GET['id'];	
                                                        $sql = "SELECT *
                                                        FROM hospital_services
                                                        INNER JOIN hospital_reg_info ON hospital_services.hospital_id =hospital_reg_info.id
                                                           INNER JOIN specialities ON hospital_services.specialities_id=specialities.id
                                                           INNER JOIN services ON hospital_services.service_name=services.id
                                                       WHERE hospital_services.hospital_id=$did"; 
                                                        $result = $conn->query($sql);

                                                         $num=0;
                                                        foreach($result as $row) {
                                                       
                                                        //  $serid=$row['id'];
														$spec_name = $row['specialities'];
														$serv_name = $row['service_name']; 
                                                                                                           
														$num++;   
                                                        ?>
                                                        <tr>
                                                        <td><?php echo $num?></td>
                                                        <td><?php echo $spec_name?></td>
                                                        <td><?php echo $serv_name?></td>
													
																
                                                                
                                                        </tr>
                                                        <?php }
                                                        }
														?>
                                                       
                                               
												
											</tbody>
										</table>
										
									</div>
								</div>
							</div>
						</div>			
					</div>
					<!--  -->
					<br><br>
					<div class="row">

					<?php 

                                                        include("include/opendb.php");
                                                        if (isset($_GET['id'])) {
                                                            $did = $_GET['id'];	
                                                        $sql = "SELECT distinct services.service_name ,specialities.specialities
                                                        FROM hospital_reg_info
                                                        INNER JOIN hospital_services ON hospital_services.hospital_id =hospital_reg_info.id
                                                           INNER JOIN specialities ON hospital_services.specialities_id=specialities.id
                                                           INNER JOIN services ON hospital_services.service_name=services.id
                                                       WHERE hospital_services.hospital_id=$did"; 
                                                        $result = $conn->query($sql);

                                                         $num=0;
                                                        foreach($result as $row) {
                                                       
                                                        //  $serid=$row['id'];
														$spec_name = $row['specialities'];
														$serv_name = $row['service_name']; 
                                                                                                           
														$num++;   
                                                        ?>
						<div class="accordion col-3 " id="myAccordion">
							<div class="accordion-item">
								<h2 class="accordion-header" id="headingOne">
									<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#c<?php echo $num?>">c<?php echo $num?>:<?= $spec_name?></button>									
								</h2>
								<div id="c<?php echo $num?>" class="accordion-collapse collapse" data-bs-parent="#myAccordion">
									<div class="card-body">
										<p><?= $serv_name?> <a href="https://www.tutorialrepublic.com/html-tutorial/" target="_blank">Learn more.</a></p>
									</div>
							   </div>
						   </div>        
     
                       </div>
					   <?php }
                                                        }
														?>
                                                       

					   

				
                   </div>
						<br><br>	
					</div>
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
	  
		<!-- jQuery -->
		<script src="assets/js/jquery.min.js"></script>
		
		<!-- Bootstrap Core JS -->
		<script src="assets/js/popper.min.js"></script>
		<script src="assets/js/bootstrap.min.js"></script>
		
		<!-- Custom JS -->
		<script src="assets/js/script.js"></script>
		
	</body>

<!-- doccure/blank-page.html  30 Nov 2019 04:12:20 GMT -->
</html>