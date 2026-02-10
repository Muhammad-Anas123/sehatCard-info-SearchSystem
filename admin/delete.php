<?php
				include('include/opendb.php');			
							if (isset($_GET['id'])) {
								$id = $_GET['id'];

								$sql = "delete from specialities where id='".$id."'";
								$result = $conn->query($sql);

								if ($result) {
									echo "<script>window.location.href='specialities.php'</script>";
								}
							}

						?>