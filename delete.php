<?php
include 'conexão.php';

$id = $_GET['Id'];
mysqli_query($conn, "DELETE FROM usuario WHERE Id = $id");
header("Location: index.php");


?>