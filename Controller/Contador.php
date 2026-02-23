<?php
require_once "../Model/BancoDeDados.php";

class ControladorContador {
    private static $bd;

    // Inicializa a conexão com o banco de dados
    public static function init() {
        if (is_null(self::$bd)) {
            self::$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');
        }
    }

    public static function criarContador($dados) {
        self::init();
        extract($dados); // Extrai variáveis do array $dados
    
        // Verifica se o e-mail já existe no banco de dados
        if (self::$bd->verificarEmailExistenteCON($email)) {
            echo "<script>alert('O e-mail já está cadastrado!'); window.history.back();</script>";
            exit(); // Interrompe a execução para garantir que o alerta seja exibido
        }
    
        // Insere o contador no banco de dados
        self::$bd->inserirContador($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha);
    
        // Redireciona após o cadastro
        header("Location: ../View/login.php");
        exit();
    }

public static function atualizarContador($dados)
{
    self::init();
    extract($dados); // Extrai as variáveis do array $dados


    self::$bd->atualizarContador($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha);
    header("Location: ../View/verCON.php");
    exit();
}

    // Função para deletar um contador
    public static function deletarContador($cpf) {
        self::init();

        if (!empty($cpf)) {
            self::$bd->deletarContador($cpf);
            header("Location: ../View/verCON.php");
            exit();
        } else {
            echo "CPF do contador não fornecido!";
        }
    }

    // Função para listar todos os contadores
    public static function listarContadores() {
        self::init();
        $contadores = self::$bd->listarContadores();
        echo json_encode($contadores);
        exit();
    }
}
?>