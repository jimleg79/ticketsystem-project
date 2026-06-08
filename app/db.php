<?php

$host = "localhost";

$user = "root";

$password = "";

$database = "tickets_db";
 
$conn = new mysqli($host, $user, $password, $database);
 
if ($conn->connect_error) {

    die("Αποτυχία σύνδεσης με τη βάση δεδομένων: " . $conn->connect_error);

}
 
$conn->set_charset("utf8mb4");

?>
 