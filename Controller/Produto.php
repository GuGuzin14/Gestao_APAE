<?php
require_once "../Model/BancoDeDados.php";

class ControladorProduto {
    private static $bd;

    // Inicializa a conexão com o banco de dados
    public static function init() {
        if (is_null(self::$bd)) {
            self::$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');
        }
    }

    // Função para criar um novo produto
    public static function criarProduto($dados) {
        self::init();
        extract($dados); // Extrai variáveis do array $dados

        self::$bd->inserirProduto($codigo, $nome, $area, $unidade);

        header("Location: ../View/verPRO.php");
        exit();
    }

    // Função para atualizar um produto
    public static function atualizarProduto($dados) {
        self::init();
        extract($dados); // Extrai variáveis do array $dados

        self::$bd->atualizarProduto($codigo, $nome, $area, $unidade);

        header("Location: ../View/verPRO.php?mensagem=Atualização realizada com sucesso");
        exit();
    }

    // Função para deletar um produto
    public static function deletarProduto($codigo) {
        self::init();

        if (!empty($codigo)) {
            self::$bd->deletarProduto($codigo);
            header("Location: ../View/verPRO.php");
            exit();
        } else {
            echo "Código de produto não fornecido!";
        }
    }

    // Função para listar todos os produtos
    public static function listarProdutos() {
        self::init();
        $produtos = self::$bd->retornarProdutos();
        echo json_encode($produtos); // Retorna produtos como JSON
        exit();
    }

    // Função para buscar produtos
    public static function buscarProdutos($termo) {
        self::init();
        $produtos = self::$bd->buscarProdutos($termo);
        return $produtos;
    }
}
?>