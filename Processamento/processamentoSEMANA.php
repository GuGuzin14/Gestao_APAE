<?php
session_start();
require_once "../Controller/Semana.php";

// Verifica se há uma ação recebida via POST
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'createSemana':
            ControladorSemana::criarSemana($_POST);
            break;

        case 'update':
            ControladorSemana::atualizarSemana($_POST);
            break;

        case 'delete':
            if (isset($_POST['codigo'])) {
                ControladorSemana::deletarSemana($_POST['codigo']);
            } else {
                echo "Código da semana não fornecido!";
            }
            break;

        default:
            echo "Ação inválida!";
            break;
    }
}
?>