<?php
 //database connection variables for your XAMPP database
 $db_servername = "localhost";
 $db_username = "root";
 $db_password = "";
 $db_database = "cycling";
 $db_port = "3306";

 // Create the MySQLi connection object (used by register.php and login.php)
 $conn = new mysqli($db_servername, $db_username, $db_password, $db_database, (int)$db_port);

 if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);
 }

 $conn->set_charset("utf8mb4");
?>