<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Buscar áreas e unidades do banco de dados
$areas = $bd->retornarAreas();
$unidades = $bd->retornarUnidades();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/Cadrastro.css">
    <link rel="icon" href="../img/logo.png" type="image/png">
    <title>APAE - Cadastro de Produto</title>
</head>
<body>

    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo"> 
        <h1>Cadastro de Produto</h1>
    </header>
    <section id="conteudo">
        <form action="../Processamento/processamentoPRO.php" method="POST">

            <input type="text" id="nome" name="nome" placeholder="Nome"required>

            <select id="area" name="area" placeholder="Area" required>
                <?php while ($area = mysqli_fetch_assoc($areas)): ?>
                    <option value="<?php echo htmlspecialchars($area['codigo']); ?>">
                        <?php echo htmlspecialchars($area['area']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

 
            <select id="unidade" name="unidade" placeholder="Unidade"required>
                <?php while ($unidade = mysqli_fetch_assoc($unidades)): ?>
                    <option value="<?php echo htmlspecialchars($unidade['codigo']); ?>">
                        <?php echo htmlspecialchars($unidade['unidade']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" name="action" value="create">Cadastrar Produto</button>
    </section>
        </form>

        <a href="verPRO.php">Ver Produtos</a>
        <a href="javascript:history.back()">Voltar</a>
    </div>
</body>
</html>
