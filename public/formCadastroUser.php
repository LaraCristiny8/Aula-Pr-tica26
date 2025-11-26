<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
</head>
<body>
    <form action="cadastroUser.php" method="post" >
        <input type="text" name= "username" placeholder= "usuário"><br><br>
        <input type="password" name= "senha" placeholder= "senha"><br><br>
        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>
