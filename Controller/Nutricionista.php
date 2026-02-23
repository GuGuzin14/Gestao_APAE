<?php
require_once "../Model/BancoDeDados.php";

class ControladorNutricionista {
    private static $bd;

    // Inicializa a conexão com o banco de dados
    public static function init() {
        if (is_null(self::$bd)) {
            self::$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');
        }
    }

    public static function criarNutricionista($dados) {
        self::init();
        session_start();
        extract($dados);
    
        if (self::$bd->verificarEmailExistenteNUT($email)) {
            echo "<script>alert('O e-mail já está cadastrado!'); window.history.back();</script>";
            exit();
        }
    
        self::$bd->inserirNutricionista($cpf, $crn, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha);
        header("Location: ../View/login.php");
        exit();
    }


public static function atualizarNutricionista($dados)
{
    self::init();
    extract($dados); // Extrai as variáveis do array $dados


    self::$bd->atualizarNutricionista($cpf, $crn, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha);
    header("Location: ../View/verNUT.php");
    exit();
}

    // Função para deletar um nutricionista
    public static function deletarNutricionista($cpf) {
        self::init();

        if (!empty($cpf)) {
            self::$bd->deletarNutricionista($cpf);
            header("Location: ../View/verNUT.php");
            exit();
        } else {
            echo "CPF do nutricionista não fornecido!";
        }
    }

    // Função para listar todos os nutricionistas
    public static function listarNutricionistas() {
        self::init();
        $nutricionistas = self::$bd->retornarNutricionistas();
        echo json_encode($nutricionistas);
        exit();
    }
}
?>
