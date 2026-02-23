<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
require_once('../Controller/Controlador.php');
require_once "../vendor/autoload.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'recuperar_senha') {
    $controlador = new Controlador();
    $email = $_POST['email'];
    
    $mensagem = $controlador->recuperarSenha($email);
    echo $mensagem;
}
?>
