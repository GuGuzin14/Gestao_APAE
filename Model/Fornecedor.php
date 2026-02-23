<?php
class Fornecedor{
    protected $codigo;
    protected $nome;
    protected $endereco;
    protected $area;
    protected $telefone;
    protected $whatsapp;
    protected $email;


    public function __construct($codigo, $nome, $endereco, $area, $telefone, $whatsapp, $email){
        $this->codigo = $codigo;
        $this->nome = $nome;
        $this->endereco = $endereco;
        $this->area = $area;
        $this->telefone = $telefone;
        $this->whatsapp = $whatsapp;
        $this->email = $email;
    }

    public function getCodigo(){
     return $this->codigo;
    }
    public function getNome(){
        return $this->nome;
    }
    public function getEndereco(){
        return $this->endereco;
    }
    public function getArea(){
        return $this->area;
    }
    public function getTelefone(){
        return $this->telefone;
    }
    public function getWhatsapp(){
        return $this->whatsapp;
    }
    public function getEmail(){
        return $this->email;
    }

    public function setCodigo($codigo){
        $this->codigo = $codigo;
    }
    public function setNome($nome){
        $this->nome = $nome;
    }
    public function setEndereco($endereco){
        $this->endereco = $endereco;
    }
    public function setArea($area){
        $this->area = $area;
    }
    public function setTelefone($telefone){
        $this->telefone = $telefone;
    }
    public function setWhatsapp($whatsapp){
        $this->whatsapp = $whatsapp;
    }
    public function setEmail($email){
        $this->email = $email;
    }

}