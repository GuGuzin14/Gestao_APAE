<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/login.css">
    <link rel="icon" href="../img/logo.png" type="image/png">
    <title>APAE - Login</title>
</head>
<body>

    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo"> 
        <h1>Login</h1>
    </header>

    <div class="container">
    <!-- Mover a logo para fora do #conteudo -->
    <div class="logocolor">
        <img src="../img/logoAPAEcolor.png" alt="Logo APAE Colorida" class="logo">
    </div>
    
    <section id="conteudo">
        <form action="../Processamento/processamentoLogin.php" method="post">
            <input type="email" name="email" id="email" placeholder="Email" required>
            <input type="password" name="senha" id="senha" placeholder="Senha" required>
            <select name="cargo" id="role">
                <option value="" disabled selected>Selecione o cargo</option>
                <option value="administrador">Técnico</option>
                <option value="contador">Administrador</option>
                <option value="nutricionista">Nutricionista</option>
            </select>
            <button type="submit" id="cadastrar">Entrar</button>
        </form>
        <div class="links">
            <p id="esqueceu"><a href="../View/recuperarSenha.php">Esqueceu a senha?</a></p>
            <p id="conectado">
            </p>
            <p id="conta">Não possui uma conta? <a href='../View/selecioneCad.php'>Cadastre-se</a></p>
        </div>
    </section>
</div>


    <footer>
        <p>&copy; 2024 APAE. Todos os direitos reservados.</p>
    </footer>

</body>
</html>
