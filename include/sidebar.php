
<div class="profile-sidebar">
							<div class="widget-profile pro-widget-content">
									<div class="profile-info-widget">
									
										<?php
										 include('opendb.php');
				                         $id = $_SESSION['name'];
				                         $sql = $conn->prepare("SELECT * from hospital_reg_info									
										 WHERE id='".$id."'");	
										 // $conn->query($sql);									 
				                        $sql->execute();
				                         $fetch = $sql->fetch();
			                            ?>
                              
									
										
										
									</div>
							</div>
							<div class="dashboard-widget">
									<nav class="dashboard-menu">
										<ul>
											<li class="active">
												<a href="hospital_dashboard.php">
													<i class="fas fa-columns"></i>
													<span>Dashboard</span>
												</a>
											</li>
											
											
										
											<li>
												<a href="hospital_profile_edit.php">
													<i class="fas fa-user-cog"></i>
													<span>Hospital Profile </span>
												</a>
											</li>
											<li>
												<a href="add_services.php">
													<i class="fas fa-share-alt"></i>
													<span>Add Treatment</span>
												</a>
											</li>
											<li>
												<a href="add_doctor.php">
													<i class="fas fa-share-alt"></i>
													<span>Add Doctor</span>
												</a>
											</li>
											
											<li>
												<a href="logout.php">
													<i class="fas fa-sign-out-alt"></i>
													<span>Logout</span>
												</a>
											</li>
										</ul>
									</nav>
								</div>
</div>