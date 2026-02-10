<?php
$servername = "localhost";
$username = "root";
$password = "";

try {
  $DB_con = new PDO("mysql:host=$servername;dbname=grabogec_aabills", $username, $password);
  // set the PDO error mode to exception
  $DB_con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  } catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
