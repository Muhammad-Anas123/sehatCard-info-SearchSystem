<?php 
// Include the database config file 
include('include/opendb.php');

if(!empty($_POST["id"])){ 
    // Fetch state data based on the specific country 
    $query = "SELECT * FROM services WHERE specialities_id  = ".$_POST['id']." "; 
    // $result = $db->query($query); 

    $statement = $conn->prepare($query);
 $statement->execute();
 $result = $statement->fetchAll();
 $output = '';
 
 foreach($result as $row)
 {
  $output .= '<option value="'.$row["id"].'" >'.$row["service_name"].'</option>';
 }
 echo $output;
     
    // Generate HTML of state options list 

   
} 
?>