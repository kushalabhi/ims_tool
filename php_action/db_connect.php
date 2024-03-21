<?php 	

$localhost = "localhost";
$username = "root";
$password = "";//"root";
$dbname = "store_db";
$store_url = "http://localhost/ims_tool/";
// db connection
$connect = new mysqli($localhost, $username, $password, $dbname);
// check connection
if($connect->connect_error) {
  die("Connection Failed : " . $connect->connect_error);
}