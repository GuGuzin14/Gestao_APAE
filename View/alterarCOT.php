<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

if (isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    $cotacao = $bd->retornarCotacaoPorCodigo($codigo);
    $produtos = $bd->retornarProdutos();
    $fornecedores = $bd->retornarFornecedores();
    $unidades = $bd->retornarUnidades(); 
    $semanas = $bd->retornarSemanas();
} else {
    echo "Código da cotação não fornecido!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Cotação</title>
    <link rel="stylesheet" href="../css/Cadrastro.css">
</head>
<body>
<header>
    <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
    <h1>Alterar Cotação</h1>
</header>
<div class="main-container">
<div class="container">
<section id="conteudo">
    <?php if ($cotacao): ?>
        <form action="../Processamento/processamentoCOT.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($cotacao['codigo']); ?>">

            <label for="produto">Produto:</label>
            <select name="produto" id="produto" required>
                <?php while ($produto = mysqli_fetch_assoc($produtos)): ?>
                    <option value="<?php echo htmlspecialchars($produto['codigo']); ?>" <?php echo (isset($cotacao['produto_codigo']) && $cotacao['produto_codigo'] == $produto['codigo']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($produto['nome']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="quantidade">Quantidade:</label>
            <input type="number" name="quantidade" id="quantidade" value="<?php echo htmlspecialchars($cotacao['quantidade']); ?>" step="0.01" required>
            
            <label for="unidade">Unidade:</label>
            <select name="unidade" id="unidade" required>
                <?php while ($unidade = mysqli_fetch_assoc($unidades)): ?>
                    <option value="<?php echo htmlspecialchars($unidade['codigo']); ?>" <?php echo (isset($cotacao['unidade_codigo']) && $cotacao['unidade_codigo'] == $unidade['codigo']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($unidade['unidade']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="fornecedor">Fornecedor:</label>
            <select name="fornecedor" id="fornecedor" required>
                <?php while ($fornecedor = mysqli_fetch_assoc($fornecedores)): ?>
                    <option value="<?php echo htmlspecialchars($fornecedor['codigo']); ?>" <?php echo (isset($cotacao['fornecedor_codigo']) && $cotacao['fornecedor_codigo'] == $fornecedor['codigo']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($fornecedor['nome']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="valor">Valor:</label>
            <input type="text" name="valor" value="<?php echo htmlspecialchars($cotacao['valor']); ?>" required>

            <button type="submit" onclick="return confirm('Tem certeza que deseja editar esta cotação?');">Salvar Alterações</button>
        </form>
    <?php else: ?>
        <p>Cotação não encontrada.</p>
    <?php endif; ?>
    
    <a href="javascript:history.back()">Voltar</a>
    </section>
</div>
</div>
</body>
</html>