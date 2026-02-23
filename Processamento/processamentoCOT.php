<?php
session_start();
require_once "../Controller/Cotacao.php";

// Verifica se há uma ação recebida via POST
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'create':
            $dados = [
                'codigoSemana' => $_POST['codigoSemana'],
                'produto' => $_POST['produto'],
                'fornecedor' => $_POST['fornecedor'],
                'valor' => $_POST['valor'],
                'quantidade' => $_POST['quantidade'],
                'unidade' => $_POST['unidade']
            ];
            ControladorCotacao::criarCotacao($dados);
            break;

            case 'update':
                $codigo = $_POST['codigo'];
                $dados = [
                    'produto' => $_POST['produto'],
                    'quantidade' => $_POST['quantidade'],
                    'unidade' => $_POST['unidade'],
                    'fornecedor' => $_POST['fornecedor'],
                    'valor' => $_POST['valor']
                ];
                ControladorCotacao::atualizarCotacao($codigo, $dados);
                header("Location: ../View/verCOT.php");
                exit();

        case 'delete':
            if (isset($_POST['codigo'])) {
                ControladorCotacao::deletarCotacao($_POST['codigo']);
            } else {
                echo "Código de cotação não fornecido!";
            }
            break;

        default:
            echo "Ação inválida!";
            break;
    }
}
?>