<?php
class Cotacao {

    private $codigo;
    private $semana;
    private $produto;
    private $fornecedor;
    private $valor;

    public function __construct($codigo, $semana, $produto, $fornecedor, $valor) {
        $this->codigo = $codigo;
        $this->semana = $semana;
        $this->produto = $produto;
        $this->fornecedor = $fornecedor;
        $this->valor = $valor;
    }

    // Getters e Setters
    public function getCodigo() {
        return $this->codigo;
    }

    public function setCodigo($codigo) {
        $this->codigo = $codigo;
    }

    public function getSemana() {
        return $this->semana;
    }

    public function setSemana($semana) {
        $this->semana = $semana;
    }

    public function getProduto() {
        return $this->produto;
    }

    public function setProduto($produto) {
        $this->produto = $produto;
    }

    public function getFornecedor() {
        return $this->fornecedor;
    }

    public function setFornecedor($fornecedor) {
        $this->fornecedor = $fornecedor;
    }

    public function getValor() {
        return $this->valor;
    }

    public function setValor($valor) {
        $this->valor = $valor;
    }
    public static function atualizarCotacao($codigo, $dados) {
        self::init();
        self::$bd->atualizarCotacao($codigo, $dados);
    }
}
?>