<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

$cpf = isset($_GET['cpf']) ? $_GET['cpf'] : '';

$contador = $bd->retornarContadorPorCPF($cpf);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Administrador</title>
    <link rel="stylesheet" href="../css/cadrastro.css"> 
</head>
<body>
<header>
    <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
    <h1>Editar Administrador</h1>
</header>
<div class="main-container">
<div class="container">
    <?php if ($contador): ?>
        <form action="../Processamento/processamentoCON.php" method="POST">
        <section id="conteudo">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="cpf" value="<?php echo htmlspecialchars($contador['cpf']); ?>">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" placeholder="Nome" value="<?php echo htmlspecialchars($contador['nome']); ?>" required>

            <label for="sobrenome">Sobrenome:</label>
            <input type="text" id="sobrenome" name="sobrenome" placeholder="Sobrenome" value="<?php echo htmlspecialchars($contador['sobrenome']); ?>" required><br>

            <label for="dtnasc">Data de Nascimento:</label>
            <input type="date" id="dtnasc" name="dtnasc" placeholder="Data de nascimento" value="<?php echo htmlspecialchars($contador['dtnasc']); ?>" required>

            <label for="endereco">Endereço:</label>
            <input type="text" id="endereco" name="endereco" placeholder="Endereço" value="<?php echo htmlspecialchars($contador['endereco']); ?>" required>

            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" placeholder="Telefone" value="<?php echo htmlspecialchars($contador['telefone']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($contador['email']); ?>" required>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" placeholder="Senha" value="<?php echo htmlspecialchars($contador['senha']); ?>" required>
            <button type="submit" onclick="return confirm('Tem certeza que deseja editar este contador?');">Editar</button>
        <section>
        </form>
    <?php else: ?>
        <p>Administrador não encontrado.</p>
    <?php endif; ?>
    
    <a href="javascript:history.back()">Voltar</a>
</div>
</div>
</body>
</html>