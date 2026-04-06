<?php 
 include 'conexão.php';
 $result = mysqli_query($conn, "SELECT * FROM usuario");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <a href="create.php">Adicionar Novo Usuário</a><br><br>
    
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Nome</th><th>Email</th><th>Ações</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['Id'] ?></td>
        <td><?= $row['nome'] ?></td>
        <td><?= $row['email'] ?></td>
        <td>
            <a href="edit.php?Id=<?= $row['Id'] ?>">Editar</a> |
            <a href="delete.php?Id=<?= $row['Id'] ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
        </td>
    </tr>
    <?php } ?>
</table>
    
</body>
</html>