<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter cardápios da manhã e da tarde
$cardapiosManha = $bd->retornarCardapiosManha();
$cardapiosTarde = $bd->retornarCardapiosTarde();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Cardápios</title>
    <link rel="stylesheet" href="../css/ver2.css"> 
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
       <h1>Ver Cardápios</h1>
    </header>
    
    <div id="container">
        <h1>Cardápios da Manhã</h1>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Produto</th>
                    <th>Unidade</th>
                    <th>Quantidade</th>
                    <th>Por Prato</th>
                    <th>Valor Unidade</th>
                    <th>Valor Prato</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($cardapio = mysqli_fetch_assoc($cardapiosManha)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cardapio['nome']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['produto']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['unidade']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['quantidade']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['qtdeprato']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['valorunidade']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['valorprato']); ?></td>
                        <td>
                            <form action="../Processamento/processamentoCAR.php" method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="deleteManha">
                                <input type="hidden" name="codigo" value="<?php echo $cardapio['codigo']; ?>">
                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este cardápio?');">Excluir</button>
                            </form>
                            <form action="alterarCAR.php" method="GET" style="display:inline;">
                                <input type="hidden" name="codigo" value="<?php echo $cardapio['codigo']; ?>">
                                <button type="submit">Alterar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h1>Cardápios da Tarde</h1>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Produto</th>
                    <th>Unidade</th>
                    <th>Quantidade</th>
                    <th>Por Prato</th>
                    <th>Valor Unidade</th>
                    <th>Valor Prato</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($cardapio = mysqli_fetch_assoc($cardapiosTarde)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cardapio['nome']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['produto']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['unidade']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['quantidade']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['qtdeprato']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['valorunidade']); ?></td>
                        <td><?php echo htmlspecialchars($cardapio['valorprato']); ?></td>
                        <td>
                            <form action="../Processamento/processamentoCAR.php" method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="deleteTarde">
                                <input type="hidden" name="codigo" value="<?php echo $cardapio['codigo']; ?>">
                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este cardápio?');">Excluir</button>
                            </form>
                            <form action="alterarCAR.php" method="GET" style="display:inline;">
                                <input type="hidden" name="codigo" value="<?php echo $cardapio['codigo']; ?>">
                                <button type="submit">Alterar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <a href="javascript:history.back()">Voltar</a>
    </div>
</body>
</html>