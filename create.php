<?php

    include 'conexão.php';

    if($_SERVER ["REQUEST_METHOD"] == "POST") {
        $nome = $_POST ["nome"];
        $email = $_POST ["email"];



        $sql = "INSERT INTO usuario (nome, email) VALUES ('$nome', '$email')";
        mysqli_query($conn, $sql);
        header("Location: index.php");
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form method="POST">
        Nome: <input type="text" name="nome" required><br>
        Email: <input type="email" name="email" required><br>
        <button type="submit">Criar</button>
    </form>

</body>
</html>
    

<form methodo = "POST">
    NOME: <input type = "text" name="nome" required> <br>
    email <input type = "email" name="email" required> <br>
    <button type ="submit"> criar <button>
</form>




<?php
    include 'conexão.php';

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $nome = $POST["nome"];
        $email  = $POST["email"];


        $sql = "INSERT INTO usuario (nome, email) VALUES ('$nome', '$email')";
        mysqli_query($conn, $sql);
        header("LOCATION: index.php");
    }

?>