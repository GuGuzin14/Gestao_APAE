<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Verifica se o código da semana foi passado
if (isset($_GET['codigoSemana'])) {
    $codigoSemana = $_GET['codigoSemana'];
    $cotacoes = $bd->retornarCotacoesMaisBaratoCaro($codigoSemana);
} else {
    header("Location: verSEMANA.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotações Resumidas</title>
    <link rel="stylesheet" href="../css/ver.css">
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
        <h1>Resumo de Cotações</h1>
    </header>
    
    <div id="container">
        <h3>Produtos - Menor e Maior Valor</h3>
        <table>
            <thead>
                <br>
                <br>
                <br>
                <tr>
                    <th>Produto</th>
                    <th>Mais Barato</th>
                    <th>Mais Caro</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($cotacao = mysqli_fetch_assoc($cotacoes)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cotacao['produto']); ?></td>
                        <td><?php echo 'R$ ' . number_format($cotacao['menor_valor'], 2, ',', '.'); ?></td>
                        <td><?php echo 'R$ ' . number_format($cotacao['maior_valor'], 2, ',', '.'); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>