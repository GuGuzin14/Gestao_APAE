<?php
require_once "../Model/BancoDeDados.php";
require_once "../vendor/autoload.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Controlador {

    private $bancoDeDados;

    public function __construct(){
        $this->bancoDeDados = new BancoDeDados("localhost", "root", "", "apae");
    }

    public function recuperarSenha($email) {
        // Verifica se o e-mail está cadastrado
        $usuario = $this->bancoDeDados->buscarUsuarioPorEmail($email);
    
        if ($usuario) {
            // Gera uma nova senha temporária
            $novaSenha = $this->gerarSenhaTemporaria();
    
            // Atualiza a senha temporária no banco de dados na tabela correta
            $this->bancoDeDados->atualizarSenha($usuario['email'], password_hash($novaSenha, PASSWORD_DEFAULT), $usuario['origem']);
    
            // Envia o e-mail com a nova senha
            $enviado = $this->enviarEmailRecuperacao($usuario['email'], $novaSenha);
    
            if ($enviado) {
                return "Nova senha enviada com sucesso para o e-mail.";
            } else {
                return "Erro ao enviar o e-mail." . $usuario['email'];
            }
        } else {
            return "E-mail não encontrado.";
        }
    }
    

    // Função que gera uma senha temporária
    private function gerarSenhaTemporaria($length = 8) {
        return substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, $length);
    }

    // Função que envia o e-mail com o PHPMailer
private function enviarEmailRecuperacao($email, $novaSenha){
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();  // Adiciona o protocolo SMTP
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'joao.luiz.souza.pereira@gmail.com';
        $mail->Password = 'khql xulg ysie badx';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8'; // Define o charset para UTF-8


        // Configurações do e-mail
        $mail->setFrom('joao.luiz.souza.pereira@gmail.com', 'João Luiz');
        $mail->addAddress($email);

        // Conteúdo do e-mail
        $mail->isHTML(true);
        $mail->Subject = 'Recuperação de Senha';
        $mail->Body    = "Sua nova senha é: <strong>{$novaSenha}</strong>";

        // Enviar o e-mail
        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Erro ao enviar e-mail: {$mail->ErrorInfo}");
        return false;
    }
}
}
?>