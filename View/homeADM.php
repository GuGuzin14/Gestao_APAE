<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link href='http://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <link rel="icon" href="../img/logo.png" type="image/png">
    <title>APAE - Home</title>
</head>
<body>

    <header>
        <section class="logo">
            <img src="../img/logoAPAE.png" alt="APAE">
        </section>
        <a href="login.php">Sair</a>
    </header>

    <!-- Botão de menu -->
    <button class="menu-btn" onclick="toggleSidebar()">☰ Menu</button>

    <nav id="sidebar" class="sidebar">
        <ul>
            <li><strong onclick="toggleSection('cadastros')">Cadastros</strong></li>
            <div id="cadastros" class="sidebar-section">
                <li><a href="cadastroNUTlogado.php">Cadastro Nutricionista</a></li>   
                <li><a href="cadastroADMlogado.php">Cadastro Técnico</a></li>
                <li><a href="cadastroCONlogado.php">Cadastro Administrador</a></li>
            </div>
        </ul>
        <ul>
            <li><strong onclick="toggleSection('visualizacoes')">Visualizações</strong></li>
            <div id="visualizacoes" class="sidebar-section">
                <li><a href="verNUT.php">Ver Nutricionistas</a></li>
                <li><a href="verADM.php">Ver Técnicos</a></li>
                <li><a href="verCON.php">Ver Administradores</a></li>
            </div>
        </ul>
    </nav>

    <?php
            session_start();
            require('../Model/BancoDeDados.php');

            $bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

            // Verifica se o usuário está autenticado
            if (!isset($_SESSION['cpf_usuario'])) {
                echo "Usuário não autenticado";
                exit;
            }

            // Recupera o CPF do usuário da sessão
            $cpfUsuario = $_SESSION['cpf_usuario'];

            // Busca o administrador no banco de dados
            $administrador = $bd->buscarAdministrador($cpfUsuario);

            if ($administrador) {
                $nomeAdministrador = $administrador['nome'];
            } else {
                $nomeAdministrador = "ADM não encontrado";
            }
            ?>

            <section id="conteudo">
                <h1>Bem-vindo Técnico <?php echo htmlspecialchars($nomeAdministrador); ?>, ao Sistema de Gestão da APAE </h1>
                <p>Utilize o menu no canto superior esquerdo</p>
            </section>
    <script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const conteudo = document.getElementById('conteudo');
        const menuBtn = document.querySelector('.menu-btn');

        // Alternar a classe "open" para abrir/fechar a sidebar
        sidebar.classList.toggle('open');
        conteudo.classList.toggle('open');

        // Esconder o botão quando a sidebar estiver aberta
        if (sidebar.classList.contains('open')) {
            menuBtn.style.display = 'none';  // Esconde o botão
        } else {
            menuBtn.style.display = 'block'; // Mostra o botão novamente
        }
    }

    function toggleSection(sectionId) {
        const section = document.getElementById(sectionId);
        section.classList.toggle('open');
    }

    document.querySelectorAll('section').forEach(section => {
        section.addEventListener('click', () => {
            section.classList.toggle('open');
        });
    });
    </script>
    
</body>
</html>