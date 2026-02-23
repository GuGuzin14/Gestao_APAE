<?php
session_start();

// Configurações do banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "apae";

// Conectar ao banco de dados
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $cargo = $_POST['cargo'];

    $usuario = null;

    // Verificar em qual tabela procurar com base no cargo
    if ($cargo === 'administrador') {
        $stmt = $conn->prepare("SELECT * FROM administrador WHERE email = ?");
    } elseif ($cargo === 'contador') {
        $stmt = $conn->prepare("SELECT * FROM contador WHERE email = ?");
    } elseif ($cargo === 'nutricionista') {
        $stmt = $conn->prepare("SELECT * FROM nutricionista WHERE email = ?");
    } else {
        die("Cargo inválido selecionado.");
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();

        // Verificar se a senha está criptografada
        if (password_verify($senha, $usuario['senha'])) {
            // Senha correta e criptografada
            $_SESSION['cpf_usuario'] = $usuario['cpf']; // Ajuste conforme a necessidade

            // Redirecionar para a página correta com base no cargo
            if ($cargo === 'administrador') {
                header('Location: ../View/homeADM.php');
            } elseif ($cargo === 'contador') {
                header('Location: ../View/homeCON.php');
            } elseif ($cargo === 'nutricionista') {
                header('Location: ../View/homeNUT.php');
            }
            exit;
        } elseif ($senha === $usuario['senha']) {
            // Senha correta em texto simples
            $_SESSION['cpf_usuario'] = $usuario['cpf']; // Ajuste conforme a necessidade

            // Redirecionar para a página correta com base no cargo
            if ($cargo === 'administrador') {
                header('Location: ../View/homeADM.php');
            } elseif ($cargo === 'contador') {
                header('Location: ../View/homeCON.php');
            } elseif ($cargo === 'nutricionista') {
                header('Location: ../View/homeNUT.php');
            }
            exit;
        } else {
            // Senha incorreta
            echo "Credenciais inválidas. Tente novamente.";
        }
    } else {
        echo "Usuário não encontrado.";
    }

    $stmt->close();
}
$conn->close();
?>