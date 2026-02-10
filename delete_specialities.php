<?php
				include('include/opendb.php');			
							if (isset($_GET['id'])) {
								$id = $_GET['id'];
                               

								$sql = "delete from hospital_services where id='".$id."'";
								$result = $conn->query($sql);

								if ($result) {
									echo "<script>window.location.href='add_services.php'</script>";
								}
							}

						?>