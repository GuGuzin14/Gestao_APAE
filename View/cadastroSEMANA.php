<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Semana</title>
    <link rel="stylesheet" href="../css/Cadrastro.css">
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
        <h1>Cadastro de Semana</h1>
    </header>

    <div class="container-cad">
        <?php
        if (isset($_SESSION['erro'])) {
            echo "<p class='erro'>" . $_SESSION['erro'] . "</p>";
            unset($_SESSION['erro']);
        }
        ?>
        <form action="../Processamento/processamentoSEMANA.php" method="POST">
        <section id="conteudo">    
            <br>
            <input type="hidden" name="action" value="createSemana">
            <label for="semanaInicio">Semana Início</label>
            <input type="date" id="semanaInicio" name="semanaInicio" required>
            <br>
            <label for="semanaFim">Semana Fim</label>
            <input type="date" id="semanaFim" name="semanaFim" required>

            <label for="data">Data</label>
            <input type="date" id="data" name="data" required>
            <button type="submit">Cadastrar</button>
            <br>
        </section>        
        <a href="javascript:history.back()">Voltar</a>
    </form>
    </div>
</body>
</html>