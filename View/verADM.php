<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter todos os administradores
$administradores = $bd->retornarAdministradores();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Técnicos</title>
    <link rel="stylesheet" href="../css/ver.css"> 
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
       <h1>Ver Técnicos</h1>
    </header>
    <div class="container">
        <h1>Técnicos Cadastrados</h1>
        <form method="GET" action="verADM.php">
            <input type="text" name="pesquisa" placeholder="Pesquisar por administradores...">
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
                    $administradores = $bd->buscarAdministradores($termo, $campo);
                } else {
                    $administradores = $bd->retornarAdministradores();
                }

                if ($administradores) {
                    while ($administrador = mysqli_fetch_assoc($administradores)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($administrador['cpf']); ?></td>
                            <td><?php echo htmlspecialchars($administrador['nome']); ?></td>
                            <td><?php echo htmlspecialchars($administrador['sobrenome']); ?></td>
                            <td><?php echo htmlspecialchars($administrador['dtnasc']); ?></td>
                            <td><?php echo htmlspecialchars($administrador['endereco']); ?></td>
                            <td><?php echo htmlspecialchars($administrador['email']); ?></td>
                            <td>
                                <form action="../Processamento/processamentoADM.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="cpf" value="<?php echo $administrador['cpf']; ?>">
                                    <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este administrador?');">Excluir</button>
                                </form>
                                <form action="alterarADM.php" method="GET" style="display:inline;">
                                    <input type="hidden" name="cpf" value="<?php echo $administrador['cpf']; ?>">
                                    <button type="submit">Alterar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile;
                } else {
                    echo "<tr><td colspan='7'>Nenhum administrador encontrado.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="cadastroADM.php">Cadastrar Novo Técnico</a>
        <a href="javascript:history.back()">Voltar</a>
    </div>
</body>
</html>