<?php
session_start();
require('../Model/BancoDeDados.php');
require_once "../Controller/Cotacao.php";
$produtos = ControladorCotacao::retornarProdutos();
$fornecedores = ControladorCotacao::retornarFornecedores();
$unidades = ControladorCotacao::retornarUnidades();

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Verifica se o código da semana foi passado
if (isset($_GET['semanaCodigo'])) {
    $semanaCodigo = $_GET['semanaCodigo'];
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
    <title>Cadastro de Cotação</title>
    <link rel="stylesheet" href="../css/Cadrastro.css">
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
        <h1>Cadastro de Cotação</h1>
    </header>
    <div class="main-container">
    <div class="container">
    <section id="conteudo">
        <form action="../Processamento/processamentoCOT.php" method="POST">
            <input type="hidden" name="action" value="create">
            <input type="hidden" name="codigoSemana" value="<?php echo $semanaCodigo; ?>">
            <BR>
            <label for="produto">Produto:</label>
            <select id="produto" name="produto" required>
                <?php while ($produto = mysqli_fetch_assoc($produtos)) { ?>
                    <option value="<?php echo $produto['codigo']; ?>"><?php echo $produto['nome']; ?></option>
                <?php } ?>
            </select>


            <label for="unidade">Unidade:</label>
            <select id="unidade" name="unidade" required>
                <?php while ($unidade = mysqli_fetch_assoc($unidades)) { ?>
                    <option value="<?php echo $unidade['codigo']; ?>"><?php echo $unidade['sigla']; ?></option>
                <?php } ?>
            </select>

            <label for="quantidade">Quantidade(com base na unidade escolhida):</label>
            <input type="number" id="quantidade" name="quantidade" required>

            <label for="fornecedor">Fornecedor:</label>
            <select id="fornecedor" name="fornecedor" required>
                <?php while ($fornecedor = mysqli_fetch_assoc($fornecedores)) { ?>
                    <option value="<?php echo $fornecedor['codigo']; ?>"><?php echo $fornecedor['nome']; ?></option>
                <?php } ?>
            </select>

            <label for="valor">Valor:</label>
            <input type="number" id="valor" name="valor" step="0.01" required>

            

            <button type="submit">Cadastrar</button>
        </form>
        <a href="javascript:history.back()">Voltar</a>
    </section>
    </div>
    </div>
    <script>
    document.getElementById('valor').addEventListener('input', function (e) {
        let value = this.value;
        if (value.includes(',')) {
            this.value = value.replace(',', '.');
        }
    });
</script>
</body>
</html>