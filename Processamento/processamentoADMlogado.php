<?php
session_start();
require_once "../Controller/AdministradorLogado.php";

// Verifica se há uma ação recebida via POST
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'create':
            ControladorAdministrador::criarAdministrador($_POST);
            break;

        case 'update':
            ControladorAdministrador::atualizarAdministrador($_POST);
            break;

        case 'delete':
            if (isset($_POST['cpf'])) {
                ControladorAdministrador::deletarAdministrador($_POST['cpf']);
            } else {
                echo "CPF de administrador não fornecido!";
            }
            break;

        case 'list':
            ControladorAdministrador::listarAdministradores();
            break;

        default:
            echo "Ação inválida!";
            break;
    }
}
?>
