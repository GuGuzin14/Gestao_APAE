<?php
class UserModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function getUserByCredentials($email, $senha, $cargo) {
        $tabela = "";
        switch ($cargo) {
            case 'administrador':
                $tabela = "administrador";
                break;
            case 'funcionario':
                $tabela = "funcionario";
                break;
            case 'nutricionista':
                $tabela = "nutricionista";
                break;
            default:
                return false;
        }

        $sql = "SELECT * FROM $tabela WHERE email = ? AND senha = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $email, $senha);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>
