<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

if (isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    $semana = $bd->buscarSemana($codigo);
} else {
    echo "Código da semana não fornecido!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Semana</title>
    <link rel="stylesheet" href="../css/cadrastro.css">
</head>
<body>
<header>
    <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
    <h2>Alterar Semana</h2>
</header>
<div class="main-container">
<div class="container">
    <form action="../Processamento/processamentoSEMANA.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($semana['codigo']); ?>">

        <label for="semanaInicio">Semana de Início:</label>
        <input type="date" id="semanaInicio" name="semanaInicio" value="<?php echo htmlspecialchars($semana['semanaInicio']); ?>" required>

        <label for="semanaFim">Semana de Fim:</label>
        <input type="date" id="semanaFim" name="semanaFim" value="<?php echo htmlspecialchars($semana['semanaFim']); ?>" required>

        <label for="data">Data:</label>
        <input type="date" id="data" name="data" value="<?php echo htmlspecialchars($semana['data']); ?>" required>

        <button type="submit" onclick="return confirm('Tem certeza que deseja alterar esta semana?');">Alterar</button>
    </form>
    <a href="javascript:history.back()">Voltar</a>
</div>
</div>
</body>
</html>