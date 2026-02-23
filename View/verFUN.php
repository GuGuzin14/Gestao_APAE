<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter todos os funcionários
$funcionarios = $bd->retornarFuncionario();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Funcionários</title>
    <link rel="stylesheet" href="../css/ver.css">
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo"> <!-- Altere o src para o caminho correto do seu logo -->
       <h1>Ver Funcionários</h1>
    </header>

    <div class="container">
        <h1>Funcionários Cadastrados</h1>
        <table>
            <thead>
                <tr>
                    <th>CPF</th>
                    <th>Nome</th>
                    <th>Sobrenome</th>
                    <th>Data de Nascimento</th>
                    <th>Endereço</th>
                    <th>Email</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php while ($funcionario = mysqli_fetch_assoc($funcionarios)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($funcionario['cpf']); ?></td>
                        <td><?php echo htmlspecialchars($funcionario['nome']); ?></td>
                        <td><?php echo htmlspecialchars($funcionario['sobrenome']); ?></td>
                        <td><?php echo htmlspecialchars($funcionario['dtnasc']); ?></td>
                        <td><?php echo htmlspecialchars($funcionario['endereco']); ?></td>
                        <td><?php echo htmlspecialchars($funcionario['email']); ?></td>
                        <td>
                        <form action="../Processamento/processamentoFUN.php" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="cpf" value="<?php echo $funcionario['cpf']; ?>">
                            <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este funcionário?');">Excluir</button>
                        </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="cadastroFUN.php">Cadastrar Novo Funcionario</a>
        <a href="alterarFUN.php">Alterar Funcionario</a>
        <a href="javascript:history.back()">Voltar</a>
    </div>
</body>
</html>
