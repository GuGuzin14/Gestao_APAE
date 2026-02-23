<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter todos os produtos
$produtos = $bd->retornarProdutos();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Produtos</title>
    <link rel="stylesheet" href="../css/ver.css"> 
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
       <h1>Ver Produtos</h1>
    </header>
    
    <div class="container">
        <h1>Produtos Cadastrados</h1>
        <form method="GET" action="verPRO.php">
            <input type="text" name="pesquisa" placeholder="Pesquisar por produtos...">
            <button type="submit">Pesquisar</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>Codigo</th>
                    <th>Nome</th>
                    <th>Área</th>
                    <th>Unidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($_GET['pesquisa'])) {
                    $termo = $_GET['pesquisa'];
                    $produtos = $bd->buscarProdutos($termo);
                } else {
                    $produtos = $bd->retornarProdutos();
                }

                while ($produto = mysqli_fetch_assoc($produtos)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($produto['codigo']); ?></td>
                        <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                        <td><?php echo htmlspecialchars($produto['nome_area']); ?></td>
                        <td><?php echo htmlspecialchars($produto['nome_unidade']); ?></td>
                        <td>
                            <form action="../Processamento/processamentoPRO.php" method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="codigo" value="<?php echo $produto['codigo']; ?>">
                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este produto?');">Excluir</button>
                            </form>
                            <form action="alterarPRO.php" method="GET" style="display:inline;">
                                <input type="hidden" name="codigo" value="<?php echo $produto['codigo']; ?>">
                                <button type="submit">Alterar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <a href="cadastroPRO.php">Cadastrar Novo Produto</a>
        <a href="javascript:history.back()">Voltar</a>
    </div>
</body>
</html>