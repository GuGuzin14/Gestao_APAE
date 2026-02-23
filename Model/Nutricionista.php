<?php

class Nutricionista {
    protected $cpf;
    protected $crn;
    protected $nome;
    protected $sobrenome;
    protected $dtnasc;
    protected $endereco;
    protected $telefone;
    protected $email;
    protected $senha;

    // Métodos getters e setters para as variáveis

    public function getCpf() {
        return $this->cpf;
    }

    public function setCpf($cpf) {
        $this->cpf = $cpf;
    }

    public function getCrn() {
        return $this->crn;
    }

    public function setCrn($crn) {
        $this->crn = $crn;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getSobrenome() {
        return $this->sobrenome;
    }

    public function setSobrenome($sobrenome) {
        $this->sobrenome = $sobrenome;
    }

    public function getDtnasc() {
        return $this->dtnasc;
    }

    public function setDtnasc($dtnasc) {
        $this->dtnasc = $dtnasc;
    }

    public function getEndereco() {
        return $this->endereco;
    }

    public function setEndereco($endereco) {
        $this->endereco = $endereco;
    }

    public function getTelefone() {
        return $this->telefone;
    }

    public function setTelefone($telefone) {
        $this->telefone = $telefone;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getSenha() {
        return $this->senha;
    }

    public function setSenha($senha) {
        $this->senha = $senha;
    }
}

?>