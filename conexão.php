<?php 
 
$host = "localhost";
$user = "root";
$password = "";
$dbname = "crud_php";

$conn = mysqli_connect($host, $user, $password, $dbname);

if(!$conn){
    die("conexão falha" . mysqli_connect_error());
}


?>


