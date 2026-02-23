<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter todos os nutricionistas
$nutricionistas = $bd->retornarNutricionistas();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Nutricionistas</title>
    <link rel="stylesheet" href="../css/ver.css">
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
       <h1>Ver Nutricionistas</h1>
    </header>
    
    <div class="container">
        <h1>Nutricionistas Cadastrados</h1>
        <form method="GET" action="verNUT.php">
            <input type="text" name="pesquisa" placeholder="Pesquisar por nutricionistas...">
            <select name="campo">
                <option value="crn">CRN</option>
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
                    <th>CRN</th>
                    <th>Nome</th>
                    <th>Sobrenome</th>
                    <th>Data de Nascimento</th>
                    <th>Endereço</th>
                    <th>Telefone</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($_GET['pesquisa']) && isset($_GET['campo'])) {
                    $termo = $_GET['pesquisa'];
                    $campo = $_GET['campo'];
                    $nutricionistas = $bd->buscarNutricionistas($termo, $campo);
                } else {
                    $nutricionistas = $bd->retornarNutricionistas();
                }

                while ($nutricionista = mysqli_fetch_assoc($nutricionistas)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($nutricionista['cpf']); ?></td>
                        <td><?php echo htmlspecialchars($nutricionista['crn']); ?></td>
                        <td><?php echo htmlspecialchars($nutricionista['nome']); ?></td>
                        <td><?php echo htmlspecialchars($nutricionista['sobrenome']); ?></td>
                        <td><?php echo htmlspecialchars($nutricionista['dtnasc']); ?></td>
                        <td><?php echo htmlspecialchars($nutricionista['endereco']); ?></td>
                        <td><?php echo htmlspecialchars($nutricionista['telefone']); ?></td>
                        <td><?php echo htmlspecialchars($nutricionista['email']); ?></td>
                        <td>
                            <form action="alterarNUT.php" method="GET" style="display:inline;">
                                <input type="hidden" name="cpf" value="<?php echo $nutricionista['cpf']; ?>">
                                <button type="submit">Alterar</button>
                            </form>
                            <form action="../Processamento/processamentoNUT.php" method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="cpf" value="<?php echo $nutricionista['cpf']; ?>">
                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este nutricionista?');">Excluir</button>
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