<?php
session_start();

if (!$_SESSION["logado"]) {
    header("Location: public/formLogin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
</head>
<body>
    <h2>Bem-Vindo, Admin!</h2>
    <a href="public/formCadastro.php">Cadastro Itens</a><br>
    <a href="public/listar.php">Listar Itens</a><br>
    <a href="public/logout.php">Sair</a>
</body>
</html>