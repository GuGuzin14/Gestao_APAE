<?php
require_once "../Model/BancoDeDados.php";

class ControladorSemana {
    private static $bd;

    // Construtor estático para inicializar o banco de dados
    public static function init() {
        if (is_null(self::$bd)) {
            self::$bd = new BancoDeDados('127.0.0.1', 'root', '', 'apae');
        }
    }

    // Função para criar uma nova semana
    public static function criarSemana($dados) {
        self::init();
        extract($dados); // Extrai as variáveis do array $dados
    
        // Verificar se a semana já foi cadastrada
        if (self::$bd->verificarSemanaExistente($semanaInicio, $semanaFim)) {
            $_SESSION['erro'] = "A semana já foi cadastrada!";
            header("Location: ../View/cadastroSEMANA.php");
            exit();
        }
    
        self::$bd->inserirSemana($semanaInicio, $semanaFim, $data);
    
        // Redireciona para a página de visualização
        header("Location: ../View/verSEMANA.php");
        exit();
    }

    // Função para atualizar uma semana existente
    public static function atualizarSemana($dados) {
        self::init();
        extract($dados); // Extrai as variáveis do array $dados

        self::$bd->atualizarSemana($codigo, $semanaInicio, $semanaFim, $data);

        // Redireciona para a página de visualização
        header("Location: ../View/verSEMANA.php");
        exit();
    }

    // Função para deletar uma semana pelo código
    public static function deletarSemana($codigo) {
        self::init();

        if (!empty($codigo)) {
            self::$bd->deletarSemana($codigo);

            // Redireciona para a página de visualização
            header("Location: ../View/verSEMANA.php");
            exit();
        } else {
            echo "Código da semana não fornecido!";
        }
    }

    // Função para retornar semanas atuais
    public static function retornarSemanasAtuais() {
        self::init();
        return self::$bd->retornarSemanasAtuais();
    }

    // Função para retornar semanas vencidas
    public static function retornarSemanasVencidas() {
        self::init();
        return self::$bd->retornarSemanasVencidas();
    }
}
?>