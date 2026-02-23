<?php
session_start();
require_once "../Controller/ContadorLogado.php";

// Verifica se há uma ação recebida via POST
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'create':
            ControladorContador::criarContador($_POST);
            break;

        case 'update':
            ControladorContador::atualizarContador($_POST);
            break;

        case 'delete':
            if (isset($_POST['cpf'])) {
                ControladorContador::deletarContador($_POST['cpf']);
            } else {
                echo "CPF do contador não fornecido!";
            }
            break;

        case 'list':
            ControladorContador::listarContadores();
            break;

        case 'search':
            if (isset($_POST['termo']) && isset($_POST['campo'])) {
                $contadores = ControladorContador::buscarContadores($_POST['termo'], $_POST['campo']);
                echo json_encode($contadores);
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