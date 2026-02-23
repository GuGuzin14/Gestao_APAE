<?php
// Conexão com o banco de dados
session_start();
require('../Controller/Controlador.php');

$controlador = new Controlador();

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');


if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Cadastro de funcionario
    if ($action == 'create') {
        $cpf = $_POST['cpf'];
        $nome = $_POST['nome'];
        $sobrenome = $_POST['sobrenome'];
        $dtnasc = $_POST['dtnasc'];
        $endereco = $_POST['endereco'];
        $telefone = $_POST['telefone'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        // Inserir funcionario
        $bd->inserirFuncionario($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha);
        
        // Redireciona de volta para a página de visualização
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            header("Location: ../View/verFUN.php");
        } else {
            header("Location: ../View/homeFUN.php");
        }
        exit();
    }

    if ($action == 'delete') {
        var_dump($_POST['cpf']); // Adicione isto para verificar o valor enviado
        if (isset($_POST['cpf']) && !empty($_POST['cpf'])) {
            $cpf = $_POST['cpf'];
            $bd->deletarFuncionario($cpf);
            header("Location: ../View/verFUN.php");
            exit();
        } else {
            echo "Código de fornecedor não fornecido!";
        }
    }

    // Atualizar funcionario
    if ($action == 'update') {
        $cpf = $_POST['cpf'];
        $nome = $_POST['nome'];
        $sobrenome = $_POST['sobrenome'];
        $dtnasc = $_POST['dtnasc'];
        $endereco = $_POST['endereco'];
        $telefone = $_POST['telefone'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        // Atualizar os dados do funcionario
        $bd->atualizarFuncionario($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha);
        
        // Redireciona de volta para a página de visualização
        header("Location: ../View/verFUN.php");
        exit();
    }

    // Função para listar todos os funcionarios
    if ($action == 'list') {
        $funcionarios = $bd->listarFuncionarios();
        echo json_encode($funcionarios);
        exit();
    }
}
?>
