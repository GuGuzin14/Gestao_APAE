<?php
class Semana{
    protected $codigo;
    protected $produto;
    protected $area;
    protected $unidade;
    protected $semanaInicio;
    protected $semanaFim;
    protected $data;
    protected $fornecedor;
    protected $valor;

    public function __construct($codigo, $semanaInicio, $semanaFim, $data){
        $this->codigo = $codigo;
        $this->semanaInicio = $semanaInicio;
        $this->semanaFim = $semanaFim;
        $this->data = $data;
    }

    public function getCodigo(){
        return $this->codigo;
    }
    public function getProduto(){
        return $this->produto;
    }
    public function getSemanaInicio(){
        return $this->semanaInicio;
    }
    public function getSemanaFim(){
        return $this->semanaFim;
    }
    public function getData(){
        return $this->data;
    }

    public function setCodigo($codigo){
        $this->codigo = $codigo;
    }
    public function setSemanaInicio($semanaInicio){
        $this->semanaInicio = $semanaInicio;
    }
    public function setSemanaFim($semanaFim){
        $this->semanaFim = $semanaFim;
    }
    public function setData($data){
        $this->data = $data;
    }
   
}