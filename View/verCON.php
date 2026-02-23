<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter todos os contadores
$contadores = $bd->retornarContador();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Administradores</title>
    <link rel="stylesheet" href="../css/ver.css"> 
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
       <h1>Ver Administradores</h1>
    </header>

    <div class="container">
        <h1>Administradores Cadastrados</h1>
        <form method="GET" action="verCON.php">
            <input type="text" name="pesquisa" placeholder="Pesquisar por contadores...">
            <select name="campo">
                <option value="nome">Nome</option>
                <option value="sobrenome">Sobrenome</option>
                <option value="email">Email</option>
            </select>
            <button type="submit">Pesquisar</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>CPF</th>
                    <th>Nome</th>
                    <th>Sobrenome</th>
                    <th>Data de Nascimento</th>
                    <th>Endereço</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($_GET['pesquisa']) && isset($_GET['campo'])) {
                    $termo = $_GET['pesquisa'];
                    $campo = $_GET['campo'];
                    $contadores = $bd->buscarContadores($termo, $campo);
                } else {
                    $contadores = $bd->retornarContador();
                }

                if ($contadores) {
                    while ($contador = mysqli_fetch_assoc($contadores)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($contador['cpf']); ?></td>
                            <td><?php echo htmlspecialchars($contador['nome']); ?></td>
                            <td><?php echo htmlspecialchars($contador['sobrenome']); ?></td>
                            <td><?php echo htmlspecialchars($contador['dtnasc']); ?></td>
                            <td><?php echo htmlspecialchars($contador['endereco']); ?></td>
                            <td><?php echo htmlspecialchars($contador['email']); ?></td>
                            <td>
                                <form action="../Processamento/processamentoCON.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="cpf" value="<?php echo $contador['cpf']; ?>">
                                    <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este contador?');">Excluir</button>
                                </form>
                                <form action="alterarCON.php" method="GET" style="display:inline;">
                                    <input type="hidden" name="cpf" value="<?php echo $contador['cpf']; ?>">
                                    <button type="submit">Alterar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile;
                } else {
                    echo "<tr><td colspan='7'>Nenhum contador encontrado.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="cadastroCON.php">Cadastrar Novo Administrador</a>
        <a href="javascript:history.back()">Voltar</a>
    </div>
</body>
</html>