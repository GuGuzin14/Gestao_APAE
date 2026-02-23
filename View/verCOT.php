<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Verifica se o código da semana foi passado
if (isset($_GET['codigoSemana'])) {
    $codigoSemana = $_GET['codigoSemana'];
    $cotacoes = $bd->retornarCotacoesPorSemana($codigoSemana);
} else {
    // Redireciona para a página de semanas se o código da semana não for passado
    header("Location: verSEMANA.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Cotações</title>
    <link rel="stylesheet" href="../css/ver.css">
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
        <h1>Ver Cotações</h1>
    </header>
    
    <div id="container">
        <h1>Cotações Cadastradas</h1>
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Unidade</th>
                    <th>Fornecedor</th>
                    <th>Valor</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($cotacao = mysqli_fetch_assoc($cotacoes)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cotacao['produto']); ?></td>
                        <td><?php echo htmlspecialchars($cotacao['quantidade']); ?></td>
                        <td><?php echo htmlspecialchars($cotacao['unidade_nome']); ?></td>
                        <td><?php echo htmlspecialchars($cotacao['fornecedor']); ?></td>
                        <td><?php echo htmlspecialchars($cotacao['valor']); ?></td>
                        
                        <td>
                            <form action="../Processamento/processamentoCOT.php" method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="codigo" value="<?php echo $cotacao['codigo']; ?>">
                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir esta cotação?');">Excluir</button>
                            </form>
                            <form action="alterarCOT.php" method="GET" style="display:inline;">
                                <input type="hidden" name="codigo" value="<?php echo $cotacao['codigo']; ?>">
                                <button type="submit">Alterar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>