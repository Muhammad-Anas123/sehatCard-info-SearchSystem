<!DOCTYPE html>
<?php
	include_once('include/opendb.php');

	session_start();
	
	if(!ISSET($_SESSION['name'])){
		header('location:admin_login.php');
	}
?>
<html lang="en">
    
<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/specialities.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:49 GMT -->
    <head>
	<?php include("include/links.php")?>
	<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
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
			
			<!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-7 col-auto">
								<h3 class="page-title">Add Services</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
									<li class="breadcrumb-item active">Add Services</li>
								</ul>
							</div>
							
						</div>
					</div>
					<!-- /Page Header -->
                    <?php
            include("include/opendb.php");
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $sql = "SELECT services.service_name,specialities.specialities,services.id
                FROM specialities
                 
                  INNER JOIN services ON services.specialities_id=specialities.id
                  Where services.id=$id";
                $result = $conn->query($sql);
                foreach ($result as $row) {

                    $spec_edit = $row['specialities'];
                    $serv_edit = $row['service_name'];
                   
                   
                }
            }
        ?>

					<div class="row">
						<div class="col-sm-12">
							<div class="card">
								<div class="card-body">
								<form method="POST">
									<div class="mb-3 form-group">
									
								<label for="exampleFormControlSelect1">Specialization</label>
								<select class="form-control"  name="special">
                                  
								<option value="<?php  echo $row['id'];?>"><?php  echo $spec_edit;?></option>
                               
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
										<label for="exampleInputPassword1" class="form-label">Services</label>
										<input type="text" class="form-control" name="service" value="<?php echo $serv_edit;?>">
									</div>
																	
									<button type="submit" name="submit" class="btn btn-primary">Update</button>
								</form>
								<?php
                        // Database connection
                        include('include/opendb.php');
						$sql = "select * from specialities  ";
						$result = $conn->query($sql);
                        if (isset($_POST["submit"])) {
                            $did = $_POST['special'];
							$serv=$_POST['service'];
                            $insert=$conn->query("update services set  service_name = '$serv' ,
                            specialities_id  = '$did'  where id=$id  ");
                          
							if($insert){
                                echo "<script>window.location.href='services.php'</script>";
								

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
													<th>Services</th>
                                                    <th>Delete</th>
												
												</tr>
											</thead>
											<tbody>
                                            <?php 

                                                        include("include/opendb.php");
                                                        $query = "SELECT services.service_name,specialities.specialities,services.id
														FROM specialities
														 
														  INNER JOIN services ON services.specialities_id=specialities.id;";
                                                        $result = $conn->query($query);
                                                         $num=0;
                                                        foreach($result as $row) {
                                                       
                                                        
														$spec_name = $row['specialities'];
														$serv_name = $row['service_name'];

                                                        // $doc_email = $row['email'];
                                                        // $doc_mobe = $row['mob']; 
														$num++;   
                                                        ?>
                                                        <tr>
                                                        <td><?php echo $num?></td>
                                                        
														<td><?php echo $spec_name?></td>
                                                        <td><?php echo $serv_name?></td>
														
														<td>
														<a href="delete_serv.php?id=<?php echo $row['id']?>" class="btn btn-sm bg-danger-light">
                                                                    <i class="fe fe-trash">Delete</i> 
                                                                </a></td>
																<td><a href="edit_serv.php?id=<?php echo $row['id']?>">Edit </td>
                                                        </tr>
														
                                                        <?php }
														
														?>
                                                                                                        <!-- <tr>
													<td>
														<h2 class="table-avatar">
															<a href="profile.html" class="avatar avatar-sm mr-2"><img class="avatar-img rounded-circle" src="assets/img/doctors/doctor-thumb-01.jpg" alt="User Image"></a>
															<a href="profile.html">Dr. Ruby Perrin</a>
														</h2>
													</td>
													<td>Dental</td>
													
													<td>14 Jan 2019 <br><small>02.59 AM</small></td>
													
												
												</tr> -->
												
											</tbody>
										</table>
									</div>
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
				</div>			
			</div>

         
			
	

    




			<!-- /Page Wrapper -->


			<!-- ########################################## -->
		

			
			
			<!-- Add Modal -->
		
         
						
			
			
			
			
			
		<!-- /Main Wrapper -->


		
		
		<!-- jQuery -->
        <script src="assets/js/jquery-3.2.1.min.js"></script>
		
		<!-- Bootstrap Core JS -->
        <script src="assets/js/popper.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
		
		<!-- Slimscroll JS -->
        <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
		
		<!-- Datatables JS -->
		<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
		<script src="assets/plugins/datatables/datatables.min.js"></script>
		
		<!-- Custom JS -->
		
		
    </body>

<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/specialities.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:51 GMT -->
</html>
