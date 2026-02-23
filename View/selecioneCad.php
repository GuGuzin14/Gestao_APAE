<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/selecionar.css">
    <link rel="icon" href="../img/logo.png" type="image/png">
    <title>APAE - Selecione um cadrastro</title>
</head>
<body>

    <header>
        <img src="../img/logoAPAE.png" alt="Logo APAE" class="logo"> 
        <h1>Selecione um cadrastro</h1>
    </header>

    <section id="conteudo">
        <h1>Selecione o que deseja cadastrar</h1>
        <form id="cadastroForm" method="post">
            <select name="cadastro" id="cadastro">
                <option value="administrador">Técnico de TI</option>
                <option value="funcionario">Administrador</option>
                <option value="nutricionista">Nutricionista</option>
            </select>

            <button type="submit" id="button">Selecionar</button>
        </form>
    </section>

    <script>
        document.getElementById('cadastroForm').addEventListener('submit', function(event) {
            event.preventDefault();
            var selectedValue = document.getElementById('cadastro').value;
            var actionUrl = '';

            switch(selectedValue) {
                case 'administrador':
                    actionUrl = 'cadastroADM.php';
                    break;
                case 'funcionario':
                    actionUrl = 'cadastroCON.php';
                    break;
                case 'nutricionista':
                    actionUrl = 'cadastroNUT.php';
                    break;
            }

            this.action = actionUrl;
            this.submit();
        });
    </script>

</body>
</html>