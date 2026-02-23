<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter todos os produtos
$produtos = $bd->retornarProdutos();

// Obter todas as áreas e unidades e armazenar em arrays
$areas = [];
$unidades = [];

$result_areas = $bd->retornarAreas();
while ($area = mysqli_fetch_assoc($result_areas)) {
    $areas[] = $area; // Armazena todas as áreas no array
}

$result_unidades = $bd->retornarUnidades();
while ($unidade = mysqli_fetch_assoc($result_unidades)) {
    $unidades[] = $unidade; // Armazena todas as unidades no array
}

// Obter o código do produto da URL
$codigo = isset($_GET['codigo']) ? $_GET['codigo'] : '';

// Obter os dados do produto específico
$produto = $bd->retornarProdutoPorCodigo($codigo);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Produto</title>
    <link rel="stylesheet" href="../css/cadrastro.css">
</head>
<body>
<header>
    <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
    <h1>Alterar Produto</h1>
</header>
<div class="main-container">
<div class="container">
    <?php if ($produto): ?>
        <form action="../Processamento/processamentoPRO.php" method="POST">
        <section id="conteudo">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($produto['codigo']); ?>">

            <!-- Nome -->
            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" required><br>

            <!-- Área -->
            <label for="area">Área</label>
            <select name="area" id="area" required>
                <?php foreach ($areas as $area): ?>
                    <option value="<?php echo htmlspecialchars($area['codigo']); ?>" <?php echo (isset($produto['area_codigo']) && $produto['area_codigo'] == $area['codigo']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($area['area']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Unidade -->
            <label for="unidade">Unidade</label>
            <select name="unidade" id="unidade" required>
                <?php foreach ($unidades as $unidade): ?>
                    <option value="<?php echo htmlspecialchars($unidade['codigo']); ?>" <?php echo (isset($produto['unidade_codigo']) && $produto['unidade_codigo'] == $unidade['codigo']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($unidade['unidade']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" onclick="return confirm('Tem certeza que deseja editar este produto?');">Editar</button>
        <section>
        </form>
    <?php else: ?>
        <p>Produto não encontrado.</p>
    <?php endif; ?>

    <a href="cadastroPRO.php">Cadastrar Novo Produto</a>
    <a href="javascript:history.back()">Voltar</a>
</div>
</div>
</body>
</html>