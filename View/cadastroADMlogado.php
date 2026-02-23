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
    <title>APAE - Cadastro de Técnicos</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.7/jquery.inputmask.min.js"></script>
</head>
<body>

    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo"> 
        <h1>Cadastro de Técnicos</h1>
    </header>

    <section id="conteudo">
        <form action="../Processamento/processamentoADMlogado.php" method="POST">
            <input type="text" id="cpf" name="cpf" placeholder="CPF" required>
            <input type="text" id="nome" name="nome" placeholder="Nome" required>
            <input type="text" id="sobrenome" name="sobrenome" placeholder="Sobrenome" required>
            <input type="date" id="dtnasc" name="dtnasc" placeholder="Data de Nascimento" required>
            <input type="text" id="endereco" name="endereco" placeholder="Endereço" required>
            <input type="text" id="telefone" name="telefone" placeholder="Telefone" required>
            <input type="email" id="email" name="email" placeholder="Email" required>
            <input type="password" id="senha" name="senha" placeholder="Senha" required>
            <button type="submit" name="action" value="create">Cadastrar</button>
        </form>
        <br>
        <a href="verADM.php">Ver Técnicos</a>
        <a href="javascript:history.back()">Voltar</a>
    </section>

    <script>
        $(document).ready(function(){
            $('#cpf').inputmask("999.999.999-99");
            $('#telefone').inputmask("(99) 99999-9999");
        });
    </script>
</body>
</html>