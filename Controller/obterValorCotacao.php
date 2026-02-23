<?php
require('../Model/BancoDeDados.php');

if (isset($_GET['produto'])) {
    $produtoCodigo = $_GET['produto'];
    $bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');
    $valor = $bd->retornarValorCotacaoPorProduto($produtoCodigo);

    echo json_encode(['valor' => $valor]);
} else {
    echo json_encode(['error' => 'Produto não especificado']);
}
?>