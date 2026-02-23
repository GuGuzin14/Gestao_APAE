<?php

require_once "../Model/BancoDeDados.php";

class AdministradorController
{
    private static $bd;

    // Inicializa a conexão com o banco de dados usando um método estático
    public static function init()
    {
        self::$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');
    }

    // Método para processar ações (create, update, delete)
    public static function processarRequisicao()
    {
        if (isset($_POST['action'])) {
            $action = $_POST['action'];

            switch ($action) {
                case 'create':
                    self::criarAdministrador();
                    break;
                case 'update':
                    self::atualizarAdministrador();
                    break;
                case 'delete':
                    self::deletarAdministrador();
                    break;
            }
        }
    }

    private static function criarAdministrador()
    {
        $cpf = $_POST['cpf'];
        $nome = $_POST['nome'];
        $sobrenome = $_POST['sobrenome'];
        $dtnasc = $_POST['dtnasc'];
        $endereco = $_POST['endereco'];
        $telefone = $_POST['telefone'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
    
        if (self::$bd->verificarEmailExistenteADM($email)) {
            echo "<script>alert('O e-mail já está cadastrado!'); window.history.back();</script>";
            exit(); // Interrompe a execução para garantir que o alerta seja exibido
        }
    
        self::$bd->inserirAdministrador($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha);
        header("Location: ../View/verADM.php");
        exit;
    }

    // Método estático para atualizar administrador
    private static function atualizarAdministrador()
    {
        $cpf = $_POST['cpf'];
        $nome = $_POST['nome'];
        $sobrenome = $_POST['sobrenome'];
        $dtnasc = $_POST['dtnasc'];
        $endereco = $_POST['endereco'];
        $telefone = $_POST['telefone'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];


        $resultado = self::$bd->atualizarAdministrador($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha);
        header("Location: ../View/verADM.php");
        exit();
    }

    // Método estático para deletar administrador
    private static function deletarAdministrador()
    {
        $cpf = $_POST['cpf'];
        if (isset($cpf) && !empty($cpf)) {
            self::$bd->deletarAdministrador($cpf);
            header("Location: ../View/verADM.php");
            exit();
        } else {
            echo "CPF de administrador não fornecido!";
        }
    }

    // Método estático para retornar todos os administradores
    public static function listarAdministradores()
    {
        return self::$bd->retornarAdministradores();
    }
}

// Inicializa a conexão ao banco e processa a requisição
AdministradorController::init();
AdministradorController::processarRequisicao();

$administradores = AdministradorController::listarAdministradores();
?>
