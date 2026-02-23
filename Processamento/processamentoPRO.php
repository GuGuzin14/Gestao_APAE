<?php
session_start();
require_once "../Controller/Produto.php";

// Verifica se uma ação foi enviada via POST
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'create':
            ControladorProduto::criarProduto($_POST);
            break;

        case 'update':
            ControladorProduto::atualizarProduto($_POST);
            break;

        case 'delete':
            if (isset($_POST['codigo'])) {
                ControladorProduto::deletarProduto($_POST['codigo']);
            } else {
                echo "Código de produto não fornecido!";
            }
            break;

        case 'list':
            ControladorProduto::listarProdutos();
            break;

        case 'search':
            if (isset($_POST['termo'])) {
                $produtos = ControladorProduto::buscarProdutos($_POST['termo']);
                echo json_encode($produtos);
            } else {
                echo "Termo de pesquisa não fornecido!";
            }
            break;

        default:
            echo "Ação inválida!";
            break;
    }
}
?>