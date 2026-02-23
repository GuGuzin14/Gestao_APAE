<?php
require_once "../Model/BancoDeDados.php";

class ControladorCotacao {
    private static $bd;

    // Construtor estático para inicializar o banco de dados
    public static function init() {
        if (is_null(self::$bd)) {
            self::$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');
        }
    }

    // Função para criar uma nova cotação
    public static function criarCotacao($dados) {
        self::init();
        extract($dados); // Extrai as variáveis do array $dados
    
        self::$bd->inserirCotacao($codigoSemana, $produto, $quantidade, $unidade, $fornecedor, $valor);
    
        // Redireciona para a página de visualização
        header("Location: ../View/verCOT.php");
        exit();
    }

    // Função para atualizar uma cotação existente
    public static function atualizarCotacao($codigo, $dados) {
        self::init();
        self::$bd->atualizarCotacao($codigo, $dados);
    }

    // Função para deletar uma cotação pelo código
    public static function deletarCotacao($codigo) {
        self::init();

        if (!empty($codigo)) {
            self::$bd->deletarCotacao($codigo);

            // Redireciona para a página de visualização
            header("Location: ../View/verCOT.php");
            exit();
        } else {
            echo "Código de cotação não fornecido!";
        }
    }

    // Função para retornar todas as cotações
    public static function retornarCotacoes() {
        self::init();
        return self::$bd->retornarCotacoes();
    }

    // Função para retornar uma cotação pelo código
    public static function retornarCotacaoPorCodigo($codigo) {
        self::init();
        return self::$bd->retornarCotacaoPorCodigo($codigo);
    }

    public static function retornarCotacoesPorSemana($codigoSemana) {
        self::init();
        return self::$bd->retornarCotacoesPorSemana($codigoSemana);
    }

    public static function retornarProdutos() {
        self::init();
        return self::$bd->retornarProdutos();
    }

    public static function retornarFornecedores() {
        self::init();
        return self::$bd->retornarFornecedores();
    }

    public static function retornarUnidades() {
        self::init();
        return self::$bd->retornarUnidades();
    }

    
}
?>