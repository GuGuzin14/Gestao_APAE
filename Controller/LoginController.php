<?php
class LoginController {
    private $UserModel;

    public function __construct($UserModel) {
        $this->UserModel = $UserModel;
    }

    // Função para realizar login
    public function login($email, $senha, $cargo) {
        $usuario = $this->UserModel->buscarUsuarioPorEmailESenha($email, $senha);

        if ($usuario && $usuario['role'] === $cargo) {
            session_start();
            $_SESSION['logged_in'] = true;
            $_SESSION['user_role'] = $usuario['role'];
            $_SESSION['user_id'] = $usuario['id'];

            $this->redirecionarUsuario($usuario['role']);
        } else {
            $this->redirecionarComErro("Credenciais inválidas ou cargo incorreto");
        }
    }

    private function redirecionarUsuario($role) {
        switch ($role) {
            case 'admin':
                header("Location: ../View/homeADM.php");
                break;
            case 'contador':
                header("Location: ../View/homeCON.php");
                break;
            case 'nutricionista':
                header("Location: ../View/homeNUT.php");
                break;
            default:
                $this->redirecionarComErro("Cargo inválido");
                break;
        }
        exit();
    }

    private function redirecionarComErro($mensagem) {
        header("Location: ../View/login.php?erro=" . urlencode($mensagem));
        exit();
    }
}
?>