<?php
$servername = "pg-35d2f87c-bradkgomas-134a.k.aivencloud.com";
$username = "avnadmin";       
$password = "AVNS_huHqP-lEejPZ10cKjup";          
$dbname = "defaultdb";
$port = "22457";

// Create connection
$conn = pg_connect("host=$servername port=$port dbname=$dbname user=$username password=$password sslmode=require");

// Check connection
if (!$conn) {
    die("Connection failed: " . pg_last_error());
}
?>
