<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter o código do fornecedor da URL
$codigo = isset($_GET['codigo']) ? $_GET['codigo'] : '';

// Obter os dados do fornecedor específico
$fornecedor = $bd->retornarFornecedorPorCodigo($codigo);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Fornecedor</title>
    <link rel="stylesheet" href="../css/cadrastro.css"> 
</head>
<body>
<header>
    <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
    <h1>Alterar Fornecedor</h1>
</header>

<div class="container">
    <?php if ($fornecedor): ?>
        <form action="../Processamento/processamentoFOR.php" method="POST">
        <section id="conteudo">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($fornecedor['codigo']); ?>">
            <input type="text" id="nome" name="nome" placeholder="Nome" value="<?php echo htmlspecialchars($fornecedor['nome']); ?>" required>
            <input type="text" id="endereco" name="endereco" placeholder="Endereço"value="<?php echo htmlspecialchars($fornecedor['endereco']); ?>" required>
            <input type="text" id="area" name="area" placeholder="Area" value="<?php echo htmlspecialchars($fornecedor['area']); ?>" required>
            <input type="text" id="telefone" name="telefone" placeholder="Telefone" value="<?php echo htmlspecialchars($fornecedor['telefone']); ?>" required>
            <input type="text" id="whatsapp" name="whatsapp" placeholder="Whatsapp" value="<?php echo htmlspecialchars($fornecedor['whatsapp']); ?>" required>
            <input type="email" id="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($fornecedor['email']); ?>" required>
            <button type="submit" onclick="return confirm('Tem certeza que deseja editar este fornecedor?');">Editar</button>
        <section>
        </form>
    <?php else: ?>
        <p>Fornecedor não encontrado.</p>
    <?php endif; ?>
    
    <a href="cadastroFOR.php">Cadastrar Novo Fornecedor</a>
    <a href="javascript:history.back()">Voltar</a>
</div>
</body>
</html>