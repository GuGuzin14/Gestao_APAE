<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter o CPF do administrador da URL
$cpf = isset($_GET['cpf']) ? $_GET['cpf'] : '';

// Obter os dados do administrador específico
$administrador = $bd->retornarAdministradorPorCPF($cpf);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Técnico</title>
    <link rel="stylesheet" href="../css/Cadrastro.css"> 
</head>
<body>
<header>
    <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
    <span>Alterar Técnico</span>
</header>
<div class="main-container">
<div class="container">
    <h1>Alterar Técnico</h1>
    <?php if ($administrador): ?>
        <form action="../Processamento/processamentoADM.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="cpf" value="<?php echo htmlspecialchars($administrador['cpf']); ?>">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($administrador['nome']); ?>" required>
            <label for="sobrenome">Sobrenome:</label>
            <input type="text" id="sobrenome" name="sobrenome" value="<?php echo htmlspecialchars($administrador['sobrenome']); ?>" required>
            <label for="dtnasc">Data de Nascimento:</label>
            <input type="date" id="dtnasc" name="dtnasc" value="<?php echo htmlspecialchars($administrador['dtnasc']); ?>" required>
            <label for="endereco">Endereço:</label>
            <input type="text" id="endereco" name="endereco" value="<?php echo htmlspecialchars($administrador['endereco']); ?>" required>
            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" value="<?php echo htmlspecialchars($administrador['telefone']); ?>" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($administrador['email']); ?>" required>
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" value="<?php echo htmlspecialchars($administrador['senha']); ?>" required>
            <button type="submit" onclick="return confirm('Tem certeza que deseja editar este administrador?');">Editar</button>
        </form>
    <?php else: ?>
        <p>Técnico não encontrado.</p>
    <?php endif; ?>
    
    <a href="cadastroADMlogado.php">Cadastrar Novo Técnico</a>
    <a href="javascript:history.back()">Voltar</a>
</div>
</div>
</body>
</html>