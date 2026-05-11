<?php
$host = "localhost";
$username = "root";
$password = "123123";
$database = "login_prak";

$conn = mysqli_connect($host, $username, $password, $database);

if($conn->connect_error){
    die("failed:" . $conn->connect_error);
}