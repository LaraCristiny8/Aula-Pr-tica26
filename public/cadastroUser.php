<?php
session_start();

require "../app/functions.php";

$dataFile = "../app/users.json";
$itens = loadJson($dataFile);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nome = htmlspecialchars(trim($_POST['username'])) ?? '';
    $senha = htmlspecialchars(trim($_POST['senha'])) ?? '';
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT); 
    if (!isset($nome) || !isset($senha) || empty($nome)  || empty($senha)) {
        $_SESSION['erro'] = "Preencha todos os campos";
        header("Location: formCadastroUser.php");
        exit;
    }

    $novo = [
        "username" => $nome,
        "password" => $senhaHash
    ];

    $itens[] = $novo;
    saveJson($dataFile, $itens);
    header("Location: formlogin.php");
    exit;
}