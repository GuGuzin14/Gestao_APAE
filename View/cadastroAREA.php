<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/Cadrastro.css">
    <link rel="icon" href="../img/logo.png" type="image/png">
    <title>APAE - Cadastro de Áreas</title>
</head>
<body>

    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo"> 
        <h1>Cadastro de Áreas</h1>
    </header>
    <section id="conteudo">
        <form action="../Processamento/processamentoAREA.php" method="POST">
            <input type="text" id="area" name="area" placeholder="Nome da area" required>
            <button type="submit" name="action" value="create">Cadastrar Área</button>
    </section>
        </form>
        <a href="verAREA.php">Ver Áreas</a>
        <a href="javascript:history.back()">Voltar</a>
    </div>
</body>
</html>
