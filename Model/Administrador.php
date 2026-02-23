<?php   

class Administrador{

    protected $cpf;
    protected $nome;
    protected $sobrenome;
    protected $dtnasc;
    protected $endereco;
    protected $telefone;
    protected $email;
    protected $senha;


    public function __construct($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha){
        $this->cpf = $cpf;
        $this->nome = $nome;
        $this->sobrenome = $sobrenome;
        $this->dtnasc = $dtnasc;
        $this->endereco = $endereco;
        $this->telefone = $telefone;
        $this->email = $email;
        $this->senha = $senha;
    }

    public function getCpf(){
        return $this->cpf;
    }
    public function getNome(){
        return $this->nome;
    }
    public function getSobrenome(){
        return $this->sobrenome;
    }
    public function getDtnasc(){
        return $this->dtnasc;
    }
    public function getEndereco(){
        return $this->endereco;
    }
    public function getTelefone(){
        return $this->telefone;
    }
    public function getEmail(){
        return $this->email;
    }
    public function getsenha(){
        return $this->senha;
    }
    public function setCpf($nome){
        $this->cpf = $nome;
    }
    public function setNome($nome){
        $this->nome = $nome;
    }
    public function setSobrenome($sobrenome){
        $this->sobrenome = $sobrenome;
    }
    public function setDtnasc($dtnasc){
        $this->dtnasc = $dtnasc;
    }
    public function setEndereco($endereco){
        $this->endereco = $endereco;
    }
    public function setTelefone($telefone){
        $this->telefone = $telefone;
    }
    public function setEmail($email){
        $this->email = $email;
    }
    public function setSenha($senha){
        $this->senha = $senha;
    }

}