<?php
session_start();
require_once "../Controller/Cardapio.php";

// Verifica se há uma ação recebida via POST
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'createManha':
            ControladorCardapio::criarCardapioManha($_POST);
            break;

        case 'createTarde':
            ControladorCardapio::criarCardapioTarde($_POST);
            break;

        case 'createAmbos':
            ControladorCardapio::criarCardapioAmbos($_POST);
            break;

        case 'deleteManha':
            if (isset($_POST['codigo'])) {
                ControladorCardapio::deletarCardapioManha($_POST['codigo']);
                header("Location: ../View/verCAR.php");
                exit();
            } else {
                echo "Código do cardápio não fornecido!";
            }
            break;

        case 'deleteTarde':
            if (isset($_POST['codigo'])) {
                ControladorCardapio::deletarCardapioTarde($_POST['codigo']);
                header("Location: ../View/verCAR.php");
                exit();
            } else {
                echo "Código do cardápio não fornecido!";
            }
            break;

        default:
            echo "Ação inválida!";
            break;
    }
}

if (isset($_POST['action']) && $_POST['action'] == 'update') {
    $codigo = $_POST['codigo'];
    $dados = [
        'nome' => $_POST['nome'],
        'produto' => $_POST['produto'],
        'unidade' => $_POST['unidade'],
        'quantidade' => $_POST['quantidade'],
        'qtdeprato' => $_POST['qtdeprato'],
        'valorunidade' => $_POST['valorunidade'],
        'valorprato' => $_POST['valorprato']
    ];

    ControladorCardapio::atualizarCardapio($codigo, $dados);
    header("Location: ../View/verCAR.php");
    exit();
}
?>