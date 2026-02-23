<?php
session_start();
require('../Model/BancoDeDados.php');
require_once "../Controller/Cardapio.php";

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Buscar produtos que já foram cotados na tabela de cotação
$produtosCotados = $bd->retornarProdutosCotados();
$unidades = ControladorCardapio::retornarUnidades();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Cardápio</title>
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
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo"> <!-- Altere o src para o caminho correto do seu logo -->
       <h1>Cadastro de Cardápio</h1>
    </header>

    <div class="container-cad">

        <form action="../Processamento/processamentoCAR.php" method="POST">
        <section id="conteudo">

        <label for="quantidade">Prato</label>
        <br>
            <input type="text" id="nome" name="nome" placeholder="Nome do Prato" required>
            <br>
            <label for="produto">Produto</label>
            <select id="produto" name="produto" placeholder="Produto" required onchange="atualizarValorPorUnidade()">
                <?php while ($produto = mysqli_fetch_assoc($produtosCotados)): ?>
                    <option value="<?php echo htmlspecialchars($produto['codigo']); ?>">
                        <?php echo htmlspecialchars($produto['nome']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <label for="unidade">Unidade</label>
            <select id="unidade" name="unidade" required>
                <?php while ($unidade = mysqli_fetch_assoc($unidades)): ?>
                    <option value="<?php echo htmlspecialchars($unidade['codigo']); ?>">
                        <?php echo htmlspecialchars($unidade['sigla']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="quantidade">Quantidade por Unidade:</label>
            <input type="number" id="quantidade" name="quantidade" step="0.01" required oninput="calcularValorPorPrato()">

            <label for="qtdeprato">Quantidade por Prato:</label>
            <input type="number" id="qtdeprato" name="qtdeprato" step="0.01" required oninput="calcularValorPorPrato()">
            <br>
            <label for="valorunidade">Valor Unidade:</label>
            <input type="number" id="valorunidade" name="valorunidade" step="0.01" required oninput="calcularValorPorPrato()">
            <br>
            <label for="valorprato">Valor por Prato:</label>
            <input type="number" id="valorprato" name="valorprato" step="0.01" readonly>

            <button type="submit" name="action" value="createManha">Cadastrar Cardápio Manhã</button>
            <button type="submit" name="action" value="createTarde">Cadastrar Cardápio Tarde</button>
            <button type="submit" name="action" value="createAmbos">Cadastrar Manhã e Tarde</button>
            
            <br>
            <a href="javascript:history.back()">Voltar</a>
        </section>                 
           
        </form>
        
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