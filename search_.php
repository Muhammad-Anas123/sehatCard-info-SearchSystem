
                        <?php
                            include('include/opendb.php');

                                                
                          
                            if(isset($_POST['type'])){
                                $type_count =  count($_POST['type']);
                                if($type_count < 2){
                                     $type_data = $_POST['type'][0];
                                    $type_query = " AND hospital_reg_info.type = '$type_data'" ;
                                }else{
                                     $type_query = "AND (hospital_reg_info.type = 'PUBLIC HOSPITAL' OR hospital_reg_info.type = 'PRIVATE HOSPITAL')";
                                }
                            }else{
                                $type_query = "";
                            }

                            if(isset($_POST['specialities'])){
                                $specialties_count =  count($_POST['specialities']);
                                if($specialties_count > 1){
                                    $spec = '';
                                    foreach($_POST['specialities'] as $special){
                                        $spec .= ' hospital_services.service_name='.$special .' OR ';
                                       
                                    }
                                    $speci_con_query = ' AND ('. substr($spec, 0, -3).' )';
                                }else{
                                    $speci_one = $_POST['specialities'][0];
                                    $speci_con_query = " AND hospital_services.service_name = '$speci_one'" ;
                                }
                            }else{
                                $speci_con_query ="";
                            }
                            


                            if(isset($_POST['city'])){
                                
                                $city_count =  count($_POST['city']);
                                if($city_count > 1){                               

                                    $cit = '';
                                    foreach($_POST['city'] as $city){                                     
                                        
                                         $cit .= ' hospital_reg_info.h_city='.$city.' OR ';
                                    }
                                    $cit_con_query = '  ';
                                }else{
                                    $cit_one = $_POST['city'][0];
                                    $cit_con_query = " AND hospital_reg_info.h_city = '$cit_one'" ;
                                }
                            }else{
                                $cit_con_query ="";
                            }



                            $query = "SELECT distinct hospital_reg_info.h_name,hospital_reg_info.h_address,hospital_reg_info.h_city,hospital_reg_info.id,hospital_reg_info.type FROM hospital_services, hospital_reg_info, specialities ,"
                                    . " services where hospital_services.hospital_id =hospital_reg_info.id and "
                                    . "hospital_services.specialities_id=specialities.id and "
                                    
              
                                    . "hospital_services.service_name=services.id  $speci_con_query $cit_con_query $type_query ";

                          
                            $result = $conn->query($query);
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
													<p class="doc-location"><i class="fas fa-map-marker-alt"></i> <?= $data['h_address']?>, <?=$data['h_city']?>,<?=$data['type']?></p>
													
												</div>
												
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
								<!-- jhdjkkfd -->

                            <?php } ?>
                            

