<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter semanas atuais e semanas vencidas
$semanasAtuais = $bd->retornarSemanasAtuais();
$semanasVencidas = $bd->retornarSemanasVencidas();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Semanas</title>
    <link rel="stylesheet" href="../css/ver.css">
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
        <h1>Ver Semanas</h1>
    </header>
    
    <div class="container">
        <h1>Semanas Atuais</h1>
        <table>
            <thead>
                <tr>
                    <th>Semana Início</th>
                    <th>Semana Fim</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($semana = mysqli_fetch_assoc($semanasAtuais)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($semana['semanaInicio']); ?></td>
                        <td><?php echo htmlspecialchars($semana['semanaFim']); ?></td>
                        <td><?php echo htmlspecialchars($semana['data']); ?></td>
                        <td>
                            <form action="../Processamento/processamentoSEMANA.php" method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="codigo" value="<?php echo $semana['codigo']; ?>">
                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir esta semana?');">Excluir</button>
                            </form>
                            <form action="alterarSEMANA.php" method="GET" style="display:inline;">
                                <input type="hidden" name="codigo" value="<?php echo $semana['codigo']; ?>">
                                <button type="submit">Alterar</button>
                            </form>
                            <form action="cadastroCOT.php" method="GET" style="display:inline;">
                                <input type="hidden" name="semanaCodigo" value="<?php echo $semana['codigo']; ?>">
                                <button type="submit">Cotação</button>
                            </form>
                            <form action="verCOT.php" method="GET" style="display:inline;">
                                <input type="hidden" name="codigoSemana" value="<?php echo $semana['codigo']; ?>">
                                <button type="submit">Ver</button>
                            </form>
                            <form action="verCOT2.php" method="GET" style="display:inline;">
                                <input type="hidden" name="codigoSemana" value="<?php echo $semana['codigo']; ?>">
                                <button type="submit">Ver Geral</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h1>Histórico de Semanas Vencidas</h1>
        <table>
            <thead>
                <tr>
                    <th>Semana Início</th>
                    <th>Semana Fim</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($semana = mysqli_fetch_assoc($semanasVencidas)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($semana['semanaInicio']); ?></td>
                        <td><?php echo htmlspecialchars($semana['semanaFim']); ?></td>
                        <td><?php echo htmlspecialchars($semana['data']); ?></td>
                        <td>
                        <form action="../Processamento/processamentoSEMANA.php" method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="codigo" value="<?php echo $semana['codigo']; ?>">
                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir esta semana?');">Excluir</button>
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