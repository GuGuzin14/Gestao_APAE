<?php
session_start();
require('../Model/BancoDeDados.php');
require_once "../Controller/Cardapio.php";

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

if (isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    $cardapio = $bd->retornarCardapioManhaPorCodigo($codigo);
    $produtosCotados = $bd->retornarProdutosCotados();
    $unidades = $bd->retornarUnidades();
} else {
    echo "Código do cardápio não fornecido!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Cardápio</title>
    <link rel="stylesheet" href="../css/Cadrastro.css">
    <script>
        function calcularValorPorPrato() {
            const quantidade = parseFloat(document.getElementById('quantidade').value);
            const qtdePorPrato = parseFloat(document.getElementById('qtdeprato').value);
            const valorPorUnidade = parseFloat(document.getElementById('valorunidade').value);
            if (!isNaN(quantidade) && !isNaN(qtdePorPrato) && !isNaN(valorPorUnidade) && quantidade > 0) {
                const valorPorPrato = (qtdePorPrato / quantidade) * valorPorUnidade;
                document.getElementById('valorprato').value = valorPorPrato.toFixed(2);
            } else {
                document.getElementById('valorprato').value = 0;
            }
        }

        function atualizarValorPorUnidade() {
            const produto = document.getElementById('produto').value;
            fetch(`../Controller/obterValorCotacao.php?produto=${produto}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('valorunidade').value = data.valor;
                    calcularValorPorPrato();
                });
        }
    </script>
</head>
<body>

<header>
    <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
    <h1>Alterar Cardápio</h1>
</header>

<div class="container-cad">
    <form action="../Processamento/processamentoCAR.php" method="POST">
        <section id="conteudo">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($cardapio['codigo']); ?>">

            <label for="nome">Nome do Prato:</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($cardapio['nome']); ?>" required>

            <label for="produto">Produto:</label>
            <select id="produto" name="produto" required onchange="atualizarValorPorUnidade()">
                <?php while ($produto = mysqli_fetch_assoc($produtosCotados)): ?>
                    <option value="<?php echo htmlspecialchars($produto['codigo']); ?>" <?php echo $produto['codigo'] == $cardapio['produto'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($produto['nome']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="unidade">Unidade:</label>
            <select id="unidade" name="unidade" required>
                <?php while ($unidade = mysqli_fetch_assoc($unidades)): ?>
                    <option value="<?php echo htmlspecialchars($unidade['codigo']); ?>" <?php echo $unidade['codigo'] == $cardapio['unidade'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($unidade['sigla']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="quantidade">Quantidade por Unidade:</label>
            <input type="number" id="quantidade" name="quantidade" step="0.01" value="<?php echo htmlspecialchars($cardapio['quantidade']); ?>" required oninput="calcularValorPorPrato()">

            <label for="qtdeprato">Quantidade por Prato:</label>
            <input type="number" id="qtdeprato" name="qtdeprato" step="0.01" value="<?php echo htmlspecialchars($cardapio['qtdeprato']); ?>" required oninput="calcularValorPorPrato()">

            <label for="valorunidade">Valor por Unidade:</label>
            <input type="number" id="valorunidade" name="valorunidade" step="0.01" value="<?php echo htmlspecialchars($cardapio['valorunidade']); ?>" required oninput="calcularValorPorPrato()">

            <label for="valorprato">Valor por Prato:</label>
            <input type="number" id="valorprato" name="valorprato" step="0.01" value="<?php echo htmlspecialchars($cardapio['valorprato']); ?>" readonly>

            <button type="submit">Salvar Alterações</button>
        </section>
    </form>
    <a href="javascript:history.back()">Voltar</a>
</div>

<script>
    document.getElementById('quantidade').addEventListener('input', function (e) {
        let value = this.value;
        if (value.includes(',')) {
            this.value = value.replace(',', '.');
        }
    });

    document.getElementById('qtdeprato').addEventListener('input', function (e) {
        let value = this.value;
        if (value.includes(',')) {
            this.value = value.replace(',', '.');
        }
    });

    document.getElementById('valorunidade').addEventListener('input', function (e) {
        let value = this.value;
        if (value.includes(',')) {
            this.value = value.replace(',', '.');
        }
    });
</script>

</body>
</html>