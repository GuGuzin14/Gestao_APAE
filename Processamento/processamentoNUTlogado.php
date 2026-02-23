<?php
session_start();
require_once "../Controller/NutricionistaLogado.php";

// Verifica se uma ação foi enviada via POST
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'create':
            ControladorNutricionista::criarNutricionista($_POST);
            break;

        case 'update':
            ControladorNutricionista::atualizarNutricionista($_POST);
            break;

        case 'delete':
            if (isset($_POST['cpf'])) {
                ControladorNutricionista::deletarNutricionista($_POST['cpf']);
            } else {
                echo "CPF do nutricionista não fornecido!";
            }
            break;

        case 'list':
            ControladorNutricionista::listarNutricionistas();
            break;

        case 'search':
            if (isset($_POST['termo']) && isset($_POST['campo'])) {
                $nutricionistas = ControladorNutricionista::buscarNutricionistas($_POST['termo'], $_POST['campo']);
                echo json_encode($nutricionistas);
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