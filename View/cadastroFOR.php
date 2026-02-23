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
    <title>APAE - Cadastro de Fornecedores</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.7/jquery.inputmask.min.js"></script>
</head>
<body>

    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo"> 
        <h1>Cadastro de Fornecedores</h1>
    </header>
    <section id="conteudo">
        <form action="../Processamento/processamentoFOR.php" method="POST">
        <input type="text" id="nome" name="nome" placeholder="Nome" required>
        <input type="text" id="endereco" name="endereco" placeholder="Endereço" required>
            <select id="area" name="area"  required>
            <option value="Frutas">Frutas</option>
            <option value="Verduras">Verduras</option>
            <option value="Higiene pessoal">Higiene pessoal</option>
            <option value="Açougue">Açougue</option>
            <option value="Alimenticios">Alimentícios</option>
            <option value="Limpeza">Limpeza</option>
            <option value="Descartavel">Descartável</option>
            <option value="Frios">Frios</option>
            <option value="Outros">Outros</option>
            </select>
            <input type="text" id="telefone" name="telefone" placeholder="Telefone" required>
            <input type="text" id="whatsapp" name="whatsapp" placeholder="Whatsapp"required>
            <input type="email" id="email" name="email" placeholder="Email" required>
            <button type="submit" name="action" value="create">Cadastrar Fornecedor</button>

            <a href="verFOR.php">Ver Fornecedores</a>
        <a href="javascript:history.back()">Voltar</a>
            </section>
        </form>
        </div>
        <script>
        $(document).ready(function(){
            $('#whatsapp').inputmask("(99) 99999-9999");
            $('#telefone').inputmask("(99) 99999-9999");
        });
    </script>
        
</body>
</html>


