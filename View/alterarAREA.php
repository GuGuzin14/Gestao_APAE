<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter o código da área da URL
$codigo = isset($_GET['codigo']) ? $_GET['codigo'] : '';

// Obter os dados da área específica
$area = $bd->retornarAreaPorCodigo($codigo);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Área</title>
    <link rel="stylesheet" href="../css/Cadrastro.css"> 
</head>
<body>
<header>
    <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
    <h2>Alterar Área</h2>
</header>
<div class="main-container">
<div class="container">
    <?php if ($area): ?>
        <form action="../Processamento/processamentoAREA.php" method="POST">
        <section id="conteudo">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($area['codigo']); ?>">
            <input type="text" id="area" name="area" placeholder="Area" value="<?php echo htmlspecialchars($area['area']); ?>" required>
            <button type="submit" onclick="return confirm('Tem certeza que deseja editar esta área?');">Editar</button>
        <section>
        </form>
    <?php else: ?>
        <p>Área não encontrada.</p>
    <?php endif; ?>
    
    <a href="cadastroAREA.php">Cadastrar Nova Área</a>
    <a href="javascript:history.back()">Voltar</a>
</div>
</div>
</body>
</html>