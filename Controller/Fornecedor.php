<?php
require_once "../Model/BancoDeDados.php";

class ControladorFornecedor {
    private static $bd;

    // Inicializa a conexão com o banco de dados
    public static function init() {
        if (is_null(self::$bd)) {
            self::$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');
        }
    }

    // Função para criar um fornecedor
    public static function criarFornecedor($dados) {
        self::init();
        extract($dados); // Extrai as variáveis do array $dados

        self::$bd->inserirFornecedor($nome, $endereco, $area, $telefone, $whatsapp, $email);

        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            header("Location: ../View/verFOR.php");
        } else {
            header("Location: ../View/homeCON.php");
        }
        exit();
    }

    // Função para atualizar um fornecedor
    public static function atualizarFornecedor($dados) {
        self::init();
        extract($dados); // Extrai as variáveis do array $dados

        self::$bd->atualizarFornecedor($codigo, $nome, $endereco, $area, $telefone, $whatsapp, $email);

        header("Location: ../View/verFOR.php");
        exit();
    }

    // Função para deletar um fornecedor
    public static function deletarFornecedor($codigo) {
        self::init();

        if (!empty($codigo)) {
            self::$bd->deletarFornecedor($codigo);
            header("Location: ../View/verFOR.php");
            exit();
        } else {
            echo "Código de fornecedor não fornecido!";
        }
    }

    // Função para listar todos os fornecedores
    public static function listarFornecedores() {
        self::init();
        $fornecedores = self::$bd->retornarFornecedores();
        echo json_encode($fornecedores);
        exit();
    }
}
?>
