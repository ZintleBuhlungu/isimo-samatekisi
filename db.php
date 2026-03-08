<?php
$host = "sql107.infinityfree.com";
$user = "if0_41331410";
$password = "HnfmUAnpk8";
$dbname = "if0_41331410_taxidb";


// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>