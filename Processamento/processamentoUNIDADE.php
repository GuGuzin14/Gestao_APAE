<?php
// Conexão com o banco de dados
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Cadastro de unidade
    if ($action == 'create') {
        $unidade = $_POST['unidade'];
        $sigla = $_POST['sigla'];

        // Inserir unidade
        $bd->inserirUnidade($unidade, $sigla);
        
        // Redireciona de volta para a página de visualização
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            header("Location: ../View/verUNIDADE.php");
        } else {
            header("Location: ../View/verUNIDADE.php");
        }
        exit();
    }

    // Excluir unidade
    if ($action == 'delete') {
        if (isset($_POST['codigo']) && !empty($_POST['codigo'])) {
            $codigo = $_POST['codigo'];
            $bd->deletarUnidade($codigo);
            header("Location: ../View/verUNIDADE.php");
            exit();
        } else {
            echo "Código de unidade não fornecido!";
        }
    }

    // Atualizar unidade
    if ($action == 'update') {
        $codigo = $_POST['codigo'];
        $unidade = $_POST['unidade'];
        $sigla = $_POST['sigla'];

        // Atualizar os dados da unidade
        $bd->atualizarUnidade($codigo, $unidade, $sigla);
        
        // Redireciona de volta para a página de visualização
        header("Location: ../View/verUNIDADE.php");
        exit();
    }

    // Buscar unidades
    if ($action == 'search') {
        if (isset($_POST['termo'])) {
            $unidades = $bd->buscarUnidades($_POST['termo']);
            echo json_encode($unidades);
        } else {
            echo "Termo de pesquisa não fornecido!";
        }
    }
}
?>