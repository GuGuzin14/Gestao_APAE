<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter o código da unidade da URL
$codigo = isset($_GET['codigo']) ? $_GET['codigo'] : '';

// Obter os dados da unidade específica
$unidade = $bd->retornarUnidadePorCodigo($codigo);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Unidade</title>
    <link rel="stylesheet" href="../css/cadrastro.css"> 
</head>
<body>
<header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo"> <!-- Altere o src para o caminho correto do seu logo -->
       <h1>Alterar Unidade</h1>
    </header>
    <div class="main-container">
    <div class="container">
        <?php if ($unidade): ?>
            <form action="../Processamento/processamentoUNIDADE.php" method="POST">
            <section id="conteudo">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($unidade['codigo']); ?>">
                <input type="text" id="unidade" name="unidade" placeholder="Unidade" value="<?php echo htmlspecialchars($unidade['unidade']); ?>" required>
                <input type="text" id="sigla" name="sigla" placeholder="Sigla" value="<?php echo htmlspecialchars($unidade['sigla']); ?>" required>
                <button type="submit" onclick="return confirm('Tem certeza que deseja editar esta unidade?');">Editar</button>
        </section>
            </form>
        <?php else: ?>
            <p>Unidade não encontrada.</p>
        <?php endif; ?>
        
        <a href="cadastroUNIDADE.php">Cadastrar Nova Unidade</a>
        <a href="javascript:history.back()">Voltar</a>
    </div>
        </div>
</body>
</html>