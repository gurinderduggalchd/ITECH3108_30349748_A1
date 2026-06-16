<?php
//this file contains data base access information
//this file establishes a connection to mysql and selects the database
//add hash functions here for passwords
DEFINE('DB_USER', 'root');
DEFINE('DB_PASSWORD', '');
DEFINE('DB_HOST', 'localhost');
DEFINE('DB_NAME', 'itech3108_30349748_a1');
//make a connection
$dbc= mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
//Set the character set
//add some security functions and validation
//add functions and hash pwds
$connerror = mysqli_connect_error();
if($connerror != null)
{
	echo "<p> Error connecting to database : $connerror </p>";
	exit();
}


function get_password_hash($password)
{
 return password_hash($password, PASSWORD_DEFAULT);
}

