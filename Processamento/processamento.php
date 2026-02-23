<?php

session_start();
require('../Controller/Controlador.php');


$controlador = new Controlador();

//Login
if(isset($_POST['email']) && isset($_POST['senha'])){

    $_SESSION['estaLogado'] = TRUE;
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    //echo "Email: " . $email . "Senha: " . $senha;
    header('Location:../View/verADM.php');
    die();
}

//Cadastro de Funcionario
if (isset($_POST['FuncinputCpf']) && isset($_POST['FuncinputNome']) && 
    isset($_POST['FuncinputSobrenome']) && isset($_POST['FuncinputDtnasc']) && 
    isset($_POST['FuncinputEndereco']) && isset($_POST['FuncinputTelefone']) && isset($_POST['FuncinputEmail']) &&
    isset($_POST['FuncinputSenha'])) {

    $cpf = $_POST['FuncinputCPF'];
    $nome = $_POST['FuncinputNome'];
    $sobrenome = $_POST['FuncinputSobrenome'];
    $dtNasc = $_POST['FuncinputDtNasc'];
    $endereco = $_POST['FuncinputEndereco'];
    $telefone = $_POST['FuncinputTelefone'];
    $email = $_POST['FuncinputEmail'];
    $senha = $_POST['FuncinputSenha'];
    
    // Chama o método do objeto $controlador
    $controlador->inserirFuncionario($cpf, $nome, $sobrenome, $dtNasc, $endereco, $telefone, $email, $senha);

    header('Location:../view/cadastroCliente.php');
    die();
}

//Cadastro de Administrador
if (isset($_POST['ADMinputCpf']) && isset($_POST['ADMinputNome']) && 
    isset($_POST['ADMinputSobrenome']) && isset($_POST['ADMinputDtnasc']) && 
    isset($_POST['ADMinputEndereco']) && isset($_POST['ADMinputTelefone']) && isset($_POST['ADMinputEmail']) &&
    isset($_POST['ADMinputSenha'])) {

    $cpf = $_POST['ADMinputCpf'];    
    $nome = $_POST['ADMinputNome'];
    $sobrenome = $_POST['ADMinputSobrenome'];
    $dtnasc = $_POST['ADMinputDtnasc'];
    $endereco = $_POST['ADMinputEndereco'];
    $telefone = $_POST['ADMinputTelefone'];
    $email = $_POST['ADMinputEmail'];
    $senha = $_POST['ADMinputSenha'];
    
    // Chama o método do objeto $controlador
    $controlador->inserirAdministrador($cpf, $nome, $sobrenome, $dtnasc,$endereco, $telefone, $email, $senha);

    header('Location:../View/login.php');
    die();
}

//Cadastro de Produto
if(!empty($_POST['ProdinputNome']) && !empty($_POST['ProdinputArea']) && 
   !empty($_POST['ProdinputUnidade'])){

    $nome = $_POST['ProdinputNome'];
    $area = $_POST['ProdinputArea'];
    $unidade = $_POST['ProdinputUnidade'];
   

    $controlador->cadastrarProduto($nome,$fabricante,$descricao,$valor);
    
    header('Location:../view/cadastroProduto.php');
    die();
}


// Exclusão de Administrador
if (isset($_POST['acao']) && $_POST['acao'] == 'excluir' && isset($_POST['cpf'])) {
    $cpf = $_POST['cpf'];

    // Chama o método do objeto $controlador para excluir
    $resultado = $controlador->excluirAdministrador($cpf); // Chama o método público do controlador

    if ($resultado === true) {
        // Redirecionar após exclusão bem-sucedida
        header('Location: ../View/verADM.php');
    } else {
        // Caso haja erro, exibir a mensagem de erro
        echo "Erro ao excluir administrador.";
    }
    die();
}

// Alteração de Administrador
if (isset($_POST['acao']) && $_POST['acao'] == 'alterar' && isset($_POST['cpf'])) {
    $cpf = $_POST['cpf'];
    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $dtnasc = $_POST['dtnasc'];
    $endereco = $_POST['endereco'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Chama o método do controlador para alterar
    $resultado = $controlador->alterarAdministrador($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha); // Passe a senha como null se não estiver alterando

    if ($resultado === true) {
        header('Location: ../View/verADM.php');
    }
    die();
}



?>