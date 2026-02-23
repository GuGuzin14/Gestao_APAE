<?php
session_start();
require_once "../Controller/Fornecedor.php";

// Verifica se uma ação foi enviada via POST
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'create':
            ControladorFornecedor::criarFornecedor($_POST);
            break;

        case 'update':
            ControladorFornecedor::atualizarFornecedor($_POST);
            break;

        case 'delete':
            if (isset($_POST['codigo'])) {
                ControladorFornecedor::deletarFornecedor($_POST['codigo']);
            } else {
                echo "Código do fornecedor não fornecido!";
            }
            break;

        case 'list':
            ControladorFornecedor::listarFornecedores();
            break;

        case 'search':
            if (isset($_POST['termo']) && isset($_POST['campo'])) {
                $fornecedores = ControladorFornecedor::buscarFornecedores($_POST['termo'], $_POST['campo']);
                echo json_encode($fornecedores);
            } else {
                echo "Termo de pesquisa ou campo não fornecido!";
            }
            break;

        default:
            echo "Ação inválida!";
            break;
    }
}
?>