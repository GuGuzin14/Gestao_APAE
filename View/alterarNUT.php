<?php
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

// Obter o CPF do nutricionista da URL
$cpf = isset($_GET['cpf']) ? $_GET['cpf'] : '';

// Obter os dados do nutricionista específico
$nutricionista = $bd->retornarNutricionistaPorCPF($cpf);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Nutricionista</title>
    <link rel="stylesheet" href="../css/Cadrastro.css"> 
</head>
<body>
    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo">
        <span>Alterar Nutricionista</span>
    </header>

    <div class="main-container">
        <div class="container">
            <?php if ($nutricionista): ?>
                <form action="../Processamento/processamentoNUT.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="cpf" value="<?php echo htmlspecialchars($nutricionista['cpf']); ?>">
                    
                    <label for="crn">CRN:</label>
                    <input type="text" id="crn" name="crn" value="<?php echo htmlspecialchars($nutricionista['crn']); ?>" required>
                    
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($nutricionista['nome']); ?>" required>
                    
                    <label for="sobrenome">Sobrenome:</label>
                    <input type="text" id="sobrenome" name="sobrenome" value="<?php echo htmlspecialchars($nutricionista['sobrenome']); ?>" required>
                    
                    <label for="dtnasc">Data de Nascimento:</label>
                    <input type="date" id="dtnasc" name="dtnasc" value="<?php echo htmlspecialchars(DateTime::createFromFormat('Y-m-d', $nutricionista['dtnasc'])->format('Y-m-d')); ?>" required>
                    
                    <label for="endereco">Endereço:</label>
                    <input type="text" id="endereco" name="endereco" value="<?php echo htmlspecialchars($nutricionista['endereco']); ?>" required>
                    
                    <label for="telefone">Telefone:</label>
                    <input type="text" id="telefone" name="telefone" value="<?php echo htmlspecialchars($nutricionista['telefone']); ?>" required>
                    
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($nutricionista['email']); ?>" required>
                    
                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha" value="<?php echo htmlspecialchars($nutricionista['senha']); ?>" required>
                    
                    <button type="submit" onclick="return confirm('Tem certeza que deseja editar este nutricionista?');">Editar</button>
                </form>
            <?php else: ?>
                <p>Nutricionista não encontrado.</p>
            <?php endif; ?>
            
            <div style="display: flex; justify-content: center; gap: 20px; width: 100%; margin-top: 20px;">
                <a href="cadastroNUT.php" class="button">Cadastrar Novo Nutricionista</a>
                <a href="javascript:history.back()" class="button">Voltar</a>
            </div>
        </div>
    </div>
</body>
</html>