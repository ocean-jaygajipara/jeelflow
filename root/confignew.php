<?php
session_start();
error_reporting(0);


// local db configuration
$hostname = 'localhost';
$username = 'root';
$pass = '';
$db = 'ocean_crm_admin';

$conn = mysqli_connect($hostname, $username, $pass, $db);


// Check connection
if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}
