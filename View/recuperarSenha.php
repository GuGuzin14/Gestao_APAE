<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/Cadrastro.css">
    <link rel="icon" href="../img/logo.png" type="image/png">
    <title>APAE - recuperar senha</title>
</head>
<body>

    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo"> 
        <h1>recuperar senha</h1>
    </header>


    <section id="conteudo">
        <form action="../Processamento/processamentoSenha.php" method="POST">
            <input type="email" id="email" name="email" placeholder="Digite seu e-mail cadastrado:" required>
            <input type="hidden" name="acao" value="recuperar_senha">
             <button type="submit" id="cadastrar" value="Recuperar Senha">Recuperar Senha</button>
        </form>
        <p><a href="login.php">Voltar para o login</a></p>
    </section>
</body>
</html>