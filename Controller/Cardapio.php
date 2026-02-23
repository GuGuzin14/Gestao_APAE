<?php
require_once "../Model/BancoDeDados.php";
class ControladorCardapio {
    private static $bd;

    private static function init() {
        if (self::$bd == null) {
            self::$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');
        }
    }

    public static function retornarUnidades() {
        self::init();
        return self::$bd->retornarUnidades();
    }

    // Função para criar um novo cardápio na tabela da manhã
    public static function criarCardapioManha($dados) {
        self::init();
        extract($dados); // Extrai as variáveis do array $dados

        self::$bd->inserirCardapioManha($nome, $produto, $unidade, $quantidade, $qtdeprato, $valorunidade, $valorprato);

        // Redireciona para a página de visualização dos cardápios
        header("Location: ../View/verCAR.php");
        exit();
    }

    // Função para criar um novo cardápio na tabela da tarde
    public static function criarCardapioTarde($dados) {
        self::init();
        extract($dados); // Extrai as variáveis do array $dados

        self::$bd->inserirCardapioTarde($nome, $produto, $unidade, $quantidade, $qtdeprato, $valorunidade, $valorprato);

        // Redireciona para a página de visualização dos cardápios
        header("Location: ../View/verCAR.php");
        exit();
    }

    // Função para criar um novo cardápio em ambas as tabelas (manhã e tarde)
    public static function criarCardapioAmbos($dados) {
        self::init();
        extract($dados); // Extrai as variáveis do array $dados

        self::$bd->inserirCardapioManha($nome, $produto, $unidade, $quantidade, $qtdeprato, $valorunidade, $valorprato);
        self::$bd->inserirCardapioTarde($nome, $produto, $unidade, $quantidade, $qtdeprato, $valorunidade, $valorprato);

        // Redireciona para a página de visualização dos cardápios
        header("Location: ../View/verCAR.php");
        exit();
    }

    public static function atualizarCardapio($codigo, $dados) {
        self::init();
        self::$bd->atualizarCardapio($codigo, $dados);
    }

    // Função para deletar um cardápio da manhã
    public static function deletarCardapioManha($codigo) {
        self::init();
        self::$bd->deletarCardapioManha($codigo);
    }

    // Função para deletar um cardápio da tarde
    public static function deletarCardapioTarde($codigo) {
        self::init();
        self::$bd->deletarCardapioTarde($codigo);
    }
}