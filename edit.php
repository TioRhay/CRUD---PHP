<?php
include "conexão.php";

$Id = $_GET['Id'];
$result = mysqli_query($conn, "SELECT * FROM usuario WHERE Id = $Id ");
$usuario = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];

    mysqli_query($conn, "UPDATE usuario SET nome='$nome', email='$email' WHERE Id = $Id");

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
        Nome: <input type="text" name="nome" value="<?= $usuario['nome'] ?>" required><br>
        Email: <input type="email" name="email" value="<?= $usuario['email'] ?>" required><br>
        <button type="submit">Atualizar</button>
    </form>
</body>
</html>
