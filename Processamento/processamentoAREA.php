<?php
// Conexão com o banco de dados
session_start();
require('../Model/BancoDeDados.php');

$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Cadastro de área
    if ($action == 'create') {
        $area = $_POST['area'];

        // Inserir área
        $bd->inserirArea($area);
        
        // Redireciona de volta para a página de visualização
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            header("Location: ../View/verAREA.php");
        } else {
            header("Location: ../View/verAREA.php");
        }
        exit();
    }

    // Excluir área
    if ($action == 'delete') {
        if (isset($_POST['codigo']) && !empty($_POST['codigo'])) {
            $codigo = $_POST['codigo'];
            $bd->deletarArea($codigo);
            header("Location: ../View/verAREA.php");
            exit();
        } else {
            echo "Código de área não fornecido!";
        }
    }

    // Atualizar área
    if ($action == 'update') {
        $codigo = $_POST['codigo'];
        $area = $_POST['area'];

        // Atualizar os dados da área
        $bd->atualizarArea($codigo, $area);
        
        // Redireciona de volta para a página de visualização
        header("Location: ../View/verAREA.php");
        exit();
    }

    // Buscar áreas
    if ($action == 'search') {
        if (isset($_POST['termo'])) {
            $areas = $bd->buscarAreas($_POST['termo']);
            echo json_encode($areas);
        } else {
            echo "Termo de pesquisa não fornecido!";
        }
    }
}
?>