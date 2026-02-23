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
                <li><a href="cadastroCONlogado.php">Cadastro Administrador</a></li>
                <li><a href="cadastroFOR.php">Cadastro Fornecedor</a></li>
                <li><a href="cadastroAREA.php">Cadastro de Área</a></li>
                <li><a href="cadastroUNIDADE.php">Cadastro de Unidade</a></li>
                <li><a href="cadastroPRO.php">Cadastro de Produto</a></li>
            </div>
        </ul>
        <ul>
            <li><strong onclick="toggleSection('cotacoes')">Cotações</strong></li>
            <div id="cotacoes" class="sidebar-section">
                <li><a href="cadastroSEMANA.php">Cadastro Cotação</a></li>
                <li><a href="verCOT.php">Ver Cotações</a></li>
            </div>
        <ul>
            <li><strong onclick="toggleSection('visualizacoes')">Visualizações</strong></li>
            <div id="visualizacoes" class="sidebar-section">
                <li><a href="verCON.php">Ver Administradores</a></li>
                <li><a href="verFOR.php">Ver Fornecedores</a></li>
                <li><a href="verAREA.php">Ver Áreas</a></li>
                <li><a href="verUNIDADE.php">Ver Unidades</a></li>
                <li><a href="verPRO.php">Ver Produtos</a></li>
            </div>
        </ul>
    </nav>

    <?php
        session_start();
        require('../Model/BancoDeDados.php');
        $bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');
        if (!isset($_SESSION['cpf_usuario'])) {
            echo "Usuário não autenticado";
            exit;
        }
        $cpfUsuario = $_SESSION['cpf_usuario'];
        $contador = $bd->buscarContador($cpfUsuario);  // Chama o método correto para buscar o contador
        if ($contador) {
            $nomeContador = $contador['nome'];
        } else {
            $nomeContador = "Contador não encontrado";
        }
        ?>
        <section id="conteudo">
            <h1>Bem-vindo Administrador <?php echo htmlspecialchars($nomeContador); ?>, ao Sistema de Gestão da APAE</h1>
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