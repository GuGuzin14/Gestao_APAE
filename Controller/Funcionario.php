<?php
require_once "../Model/BancoDeDados.php";

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'create':
            $cpf = $_POST['cpf'];
            $nome = $_POST['nome'];
            $sobrenome = $_POST['sobrenome'];
            $dtnasc = $_POST['dtnasc'];
            $endereco = $_POST['endereco'];
            $telefone = $_POST['telefone'];
            $email = $_POST['email'];
            $senha = $_POST['senha'];

            $bd->inserirFuncionario($cpf, $nome, $sobrenome, $dtnasc, $endereco,$telefone, $email, $senha);
            header("Location:../View/cadastroFUN.php");
            exit;

        case 'update':
            $cpf = $_POST['cpf'];
            $nome = $_POST['nome'];
            $sobrenome = $_POST['sobrenome'];
            $dtnasc = $_POST['dtnasc'];
            $endereco = $_POST['endereco'];
            $telefone = $_POST['telefone'];
            $email = $_POST['email'];
            $senha = $_POST['senha'];

            $resultado = $bd->atualizarFuncionario($cpf, $nome, $sobrenome, $dtnasc, $endereco,$telefone, $email, $senha);
            header("Location: ../View/verFUN.php");
            exit();

        case 'delete':
            $cpf = $_POST['cpf'];
            if (isset($cpf) && !empty($cpf)) {
                $bd->deletarFuncionario($cpf);
                header("Location: ../View/verFUN.php");
                exit();
            } else {
                echo "CPF de administrador não fornecido!";
            }
            break;
    }
}

$administradores = $bd->retornarAdministradores();
?>