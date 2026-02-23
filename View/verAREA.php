<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter todas as áreas
$areas = $bd->retornarAreas();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Áreas</title>
    <link rel="stylesheet" href="../css/ver.css"> 
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
       <h1>Ver Áreas</h1>
    </header>
    
    <div class="container">
        <h1>Áreas Cadastradas</h1>
        <form method="GET" action="verAREA.php">
            <input type="text" name="pesquisa" placeholder="Pesquisar por áreas...">
            <button type="submit">Pesquisar</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>Codigo</th>
                    <th>Área</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($_GET['pesquisa'])) {
                    $termo = $_GET['pesquisa'];
                    $areas = $bd->buscarAreas($termo);
                } else {
                    $areas = $bd->retornarAreas();
                }

                while ($area = mysqli_fetch_assoc($areas)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($area['codigo']); ?></td>
                        <td><?php echo htmlspecialchars($area['area']); ?></td>
                        <td>
                            <form action="../Processamento/processamentoAREA.php" method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="codigo" value="<?php echo $area['codigo']; ?>">
                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir esta área?');">Excluir</button>
                            </form>
                            <form action="alterarAREA.php" method="GET" style="display:inline;">
                                <input type="hidden" name="codigo" value="<?php echo $area['codigo']; ?>">
                                <button type="submit">Alterar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="cadastroAREA.php">Cadastrar nova Área</a>
        <a href="javascript:history.back()">Voltar</a>
    </div>
</body>
</html>