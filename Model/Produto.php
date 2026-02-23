<?php

class Produto {
    private $codigo;
    private $nome;
    private $area;
    private $unidade;

    public function __construct($codigo, $nome, $area, $unidade) {
        $this->codigo = $codigo;
        $this->nome = $nome;
        $this->area = $area;
        $this->unidade = $unidade;
    }

    // Getters e Setters

    public function getCodigo() {
        return $this->codigo;
    }

    public function setCodigo($codigo) {
        $this->codigo = $codigo;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getArea() {
        return $this->area;
    }

    public function setArea($area) {
        $this->area = $area;
    }

    public function getUnidade() {
        return $this->unidade;
    }

    public function setUnidade($unidade) {
        $this->unidade = $unidade;
    }
}