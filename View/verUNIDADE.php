<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter todas as unidades
$unidades = $bd->retornarUnidades();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Unidades</title>
    <link rel="stylesheet" href="../css/ver.css">
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
       <h1>Ver Unidades</h1>
    </header>
    
    <div class="container">
        <h1>Unidades Cadastradas</h1>
        <form method="GET" action="verUNIDADE.php">
            <input type="text" name="pesquisa" placeholder="Pesquisar por unidades...">
            <button type="submit">Pesquisar</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>Codigo</th>
                    <th>Unidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($_GET['pesquisa'])) {
                    $termo = $_GET['pesquisa'];
                    $unidades = $bd->buscarUnidades($termo);
                } else {
                    $unidades = $bd->retornarUnidades();
                }

                while ($unidade = mysqli_fetch_assoc($unidades)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($unidade['codigo']); ?></td>
                        <td><?php echo htmlspecialchars($unidade['unidade']); ?></td>
                        <td>
                            <form action="../Processamento/processamentoUNIDADE.php" method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="codigo" value="<?php echo $unidade['codigo']; ?>">
                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir esta unidade?');">Excluir</button>
                            </form>
                            <form action="alterarUNIDADE.php" method="GET" style="display:inline;">
                                <input type="hidden" name="codigo" value="<?php echo $unidade['codigo']; ?>">
                                <button type="submit">Alterar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <a href="cadastroUNIDADE.php">Cadastrar Nova Unidade</a>
        <a href="javascript:history.back()">Voltar</a>
    </div>
</body>
</html>