<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter todos os fornecedores
$fornecedores = $bd->retornarFornecedores();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Fornecedores</title>
    <link rel="stylesheet" href="../css/ver.css"> 
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
       <h1>Ver Fornecedores</h1>
    </header>
    
    <div class="container">
        <h1>Fornecedores Cadastrados</h1>
        <form method="GET" action="verFOR.php">
            <input type="text" name="pesquisa" placeholder="Pesquisar por fornecedores...">
            <select name="campo">
                <option value="codigo">Código</option>
                <option value="nome">Nome</option>
                <option value="area">Área</option>
                <option value="email">Email</option>
            </select>
            <button type="submit">Pesquisar</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>Codigo</th>
                    <th>Nome</th>
                    <th>Endereço</th>
                    <th>Área</th>
                    <th>Telefone</th>
                    <th>WhatsApp</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($_GET['pesquisa']) && isset($_GET['campo'])) {
                    $termo = $_GET['pesquisa'];
                    $campo = $_GET['campo'];
                    $fornecedores = $bd->buscarFornecedores($termo, $campo);
                } else {
                    $fornecedores = $bd->retornarFornecedores();
                }

                while ($fornecedor = mysqli_fetch_assoc($fornecedores)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fornecedor['codigo']); ?></td>
                        <td><?php echo htmlspecialchars($fornecedor['nome']); ?></td>
                        <td><?php echo htmlspecialchars($fornecedor['endereco']); ?></td>
                        <td><?php echo htmlspecialchars($fornecedor['area']); ?></td>
                        <td><?php echo htmlspecialchars($fornecedor['telefone']); ?></td>
                        <td><?php echo htmlspecialchars($fornecedor['whatsapp']); ?></td>
                        <td><?php echo htmlspecialchars($fornecedor['email']); ?></td>
                        <td>
                            <form action="../Processamento/processamentoFOR.php" method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="codigo" value="<?php echo $fornecedor['codigo']; ?>">
                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este fornecedor?');">Excluir</button>
                            </form>
                            <form action="alterarFOR.php" method="GET" style="display:inline;">
                                <input type="hidden" name="codigo" value="<?php echo $fornecedor['codigo']; ?>">
                                <button type="submit">Alterar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="cadastroFOR.php" class="button">Cadastrar novo Fornecedor</a><br>
        <a href="javascript:history.back()" class="button">Voltar</a>
    </div>
</body>
</html>