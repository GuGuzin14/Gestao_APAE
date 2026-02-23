<?php

class BancoDeDados{
    private $host;
    private $login;
    private $senha;
    private $dataBase;

    public function __construct($host, $login, $senha, $dataBase){
        $this->host = $host;
        $this->login = $login;
        $this->senha = $senha;
        $this->dataBase = $dataBase;
    }

    public function conectarBD(){
        $conexao = mysqli_connect($this->host, $this->login, $this->senha, $this->dataBase);
        if(!$conexao){
            die("falha na conexão: " . mysqli_connect_error());
        }
        return $conexao;
    }

    // Funções para Gerenciar Administradores
    public function inserirAdministrador($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha){
        $conexao = $this->conectarBD();
        $consulta = "INSERT INTO administrador (cpf, nome, sobrenome, dtnasc, endereco, telefone, email, senha) 
                     VALUES ('$cpf','$nome','$sobrenome','$dtnasc','$endereco','$telefone','$email','$senha')";
        mysqli_query($conexao, $consulta);
    }

    public function retornarAdministradores(){
        $conexao = $this->conectarBD(); 
        $consulta = "SELECT * FROM administrador";
        $listaAdministradores = mysqli_query($conexao, $consulta);
        return $listaAdministradores;
    }

    public function buscarAdministrador($cpf) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM administrador WHERE cpf = '$cpf'"; // Consulta direta sem prepared statement
        $resultado = mysqli_query($conexao, $consulta);
    

        if ($resultado) {
            return mysqli_fetch_assoc($resultado); // Retorna o resultado da busca
        } else {
            return null; // Retorna null se não encontrar ou em caso de erro
        }
    }


    public function buscarAdministradores($termo, $campo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM administrador WHERE $campo LIKE '%$termo%'";
        return mysqli_query($conexao, $consulta);
    }

    public function atualizarAdministrador($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha) {
        $conexao = $this->conectarBD();
        $consulta = "UPDATE administrador SET nome='$nome', sobrenome='$sobrenome', 
                     dtnasc='$dtnasc', endereco='$endereco', telefone='$telefone', email='$email', senha='$senha' 
                     WHERE cpf='$cpf'";
        return mysqli_query($conexao, $consulta);
    }

    public function deletarAdministrador($cpf){
        $conexao = $this->conectarBD();
        $consulta = "DELETE FROM administrador WHERE cpf='$cpf'";
        mysqli_query($conexao, $consulta);
    }

    public function retornarAdministradorPorCpf($cpf) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM administrador WHERE cpf = ?";
        $stmt = $conexao->prepare($consulta);
        $stmt->bind_param("s", $cpf);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
        }

    // Funções para Gerenciar Nutricionistas
    public function inserirNutricionista($cpf, $crn, $nome, $sobrenome, $dataNascimento, $endereco, $telefone, $email, $senha){
        $conexao = $this->conectarBD();
        $consulta = "INSERT INTO nutricionista (cpf, crn, nome, sobrenome, dtnasc, endereco, telefone, email, senha) 
                     VALUES ('$cpf','$crn','$nome','$sobrenome','$dataNascimento','$endereco','$telefone','$email','$senha')";
        mysqli_query($conexao, $consulta);
    }

    public function retornarNutricionistas(){
        $conexao = $this->conectarBD(); 
        $consulta = "SELECT * FROM nutricionista";
        $listaNutricionistas = mysqli_query($conexao, $consulta);
        return $listaNutricionistas;
    }

    public function buscarNutricionista($cpf) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM nutricionista WHERE cpf = '$cpf'"; // Consulta direta sem prepared statement
        $resultado = mysqli_query($conexao, $consulta);
    
        if ($resultado) {
            return mysqli_fetch_assoc($resultado); // Retorna o resultado da busca
        } else {
            return null; // Retorna null se não encontrar ou em caso de erro
        }
    }

    public function buscarNutricionistas($termo, $campo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM nutricionista WHERE $campo LIKE '%$termo%'";
        return mysqli_query($conexao, $consulta);
    }

    public function atualizarNutricionista($cpf, $crn, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha) {
        $conexao = $this->conectarBD();
        $consulta = "UPDATE nutricionista SET cpf='$cpf', crn='$crn', nome='$nome', sobrenome='$sobrenome', 
                     dtnasc='$dtnasc', endereco='$endereco', telefone='$telefone', email='$email', senha='$senha' 
                     WHERE cpf='$cpf'";
        return mysqli_query($conexao, $consulta);
    }

    public function deletarNutricionista($cpf){
        $conexao = $this->conectarBD();
        $consulta = "DELETE FROM nutricionista WHERE cpf='$cpf'";
        mysqli_query($conexao, $consulta);
    }

    public function retornarNutricionistaPorCpf($cpf) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM nutricionista WHERE cpf = ?";
        $stmt = $conexao->prepare($consulta);
        $stmt->bind_param("s", $cpf);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // Funções para Gerenciar Fornecedores
    public function inserirFornecedor($nome, $endereco, $area, $telefone, $whatsapp, $email) {
        $conexao = $this->conectarBD();
        $consulta = "INSERT INTO fornecedor (nome, endereco, area, telefone, whatsapp, email) 
                     VALUES ('$nome','$endereco','$area','$telefone','$whatsapp','$email')";
        mysqli_query($conexao, $consulta);
    }

    public function retornarFornecedores() {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM fornecedor";
        $resultado = mysqli_query($conexao, $consulta);
        return $resultado;
    }

    public function buscarFornecedor($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM fornecedor WHERE codigo='$codigo'";
        $resultado = mysqli_query($conexao, $consulta);
        return mysqli_fetch_assoc($resultado);
    }

    public function buscarFornecedores($termo, $campo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM fornecedor WHERE $campo LIKE '%$termo%'";
        return mysqli_query($conexao, $consulta);
    }

    public function atualizarFornecedor($codigo, $nome, $endereco, $area, $telefone, $whatsapp, $email) {
        $conexao = $this->conectarBD();
        $consulta = "UPDATE fornecedor SET nome='$nome', endereco='$endereco', area='$area', telefone='$telefone', 
                     whatsapp='$whatsapp', email='$email' WHERE codigo='$codigo'";
        return mysqli_query($conexao, $consulta);
    }

    public function deletarFornecedor($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "DELETE FROM fornecedor WHERE codigo='$codigo'";
        mysqli_query($conexao, $consulta);
    }

    public function retornarFornecedorPorCodigo($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM fornecedor WHERE codigo = ?";
        $stmt = $conexao->prepare($consulta);
        $stmt->bind_param("i", $codigo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc(); 
        }


        // Funções para Gerenciar Contadores
    public function inserirContador($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha){
        $conexao = $this->conectarBD();
        $consulta = "INSERT INTO contador (cpf, nome, sobrenome, dtnasc, endereco, telefone, email, senha) 
                     VALUES ('$cpf','$nome','$sobrenome','$dtnasc','$endereco','$telefone','$email','$senha')";
        mysqli_query($conexao, $consulta);
    }

    public function retornarContador(){
        $conexao = $this->conectarBD(); 
        $consulta = "SELECT * FROM contador";
        $listaContadores = mysqli_query($conexao, $consulta);
        return $listaContadores;
    }

    public function buscarContadores($termo, $campo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM contador WHERE $campo LIKE '%$termo%'";
        return mysqli_query($conexao, $consulta);
    }
    
    public function buscarContador($cpf) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM contador WHERE cpf='$cpf'";
        $resultado = mysqli_query($conexao, $consulta);
        
        return mysqli_fetch_assoc($resultado); // Retorna o resultado corretamente
    }

    public function atualizarContador($cpf, $nome, $sobrenome, $dtnasc, $endereco, $telefone, $email, $senha) {
        $conexao = $this->conectarBD();
        $consulta = "UPDATE contador SET nome='$nome', sobrenome='$sobrenome', 
                     dtnasc='$dtnasc', endereco='$endereco', telefone='$telefone', email='$email', senha='$senha' 
                     WHERE cpf='$cpf'";
        return mysqli_query($conexao, $consulta);
    }

    public function deletarContador($cpf){
        $conexao = $this->conectarBD();
        $consulta = "DELETE FROM contador WHERE cpf='$cpf'";
        mysqli_query($conexao, $consulta);
    }

    public function retornarContadorPorCpf($cpf) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM contador WHERE cpf = ?";
        $stmt = $conexao->prepare($consulta);
        $stmt->bind_param("s", $cpf);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
        }
    

    // Funções para Gerenciar Fornecedores
    public function inserirProduto($codigo, $nome, $area, $unidade) {
        $conexao = $this->conectarBD();
        $consulta = "INSERT INTO produto (codigo, nome, area_codigo, unidade_codigo) 
                     VALUES ('$codigo','$nome','$area','$unidade')";
        mysqli_query($conexao, $consulta);
    }

    public function retornarProdutos() {
        $conexao = $this->conectarBD();
        $consulta = "
            SELECT p.codigo, p.nome, a.area AS nome_area, u.unidade AS nome_unidade 
            FROM produto p
            INNER JOIN area a ON p.area_codigo = a.codigo
            INNER JOIN unidade u ON p.unidade_codigo = u.codigo
        ";
        return mysqli_query($conexao, $consulta);
    }

    public function buscarProdutos($termo) {
        $conexao = $this->conectarBD();
        $consulta = "
            SELECT p.codigo, p.nome, a.area AS nome_area, u.unidade AS nome_unidade 
            FROM produto p
            INNER JOIN area a ON p.area_codigo = a.codigo
            INNER JOIN unidade u ON p.unidade_codigo = u.codigo
            WHERE p.nome LIKE '%$termo%'
        ";
        return mysqli_query($conexao, $consulta);
    }

    public function buscarProduto($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM produto WHERE codigo='$codigo'";
        $resultado = mysqli_query($conexao, $consulta);
        return mysqli_fetch_assoc($resultado);
    }
    public function atualizarProduto($codigo, $nome, $area, $unidade) {
        $conexao = $this->conectarBD();
        $consulta = "UPDATE produto SET nome='$nome', area_codigo='$area', unidade_codigo='$unidade' WHERE codigo='$codigo'";
        return mysqli_query($conexao, $consulta);
    }

    public function deletarProduto($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "DELETE FROM produto WHERE codigo='$codigo'";
        mysqli_query($conexao, $consulta);
    }

    public function retornarProduto() {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM produto";
        $resultado = mysqli_query($conexao, $consulta);
        return $resultado;
    }

    public function retornarProdutoPorCodigo($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM produto WHERE codigo = ?";
        $stmt = $conexao->prepare($consulta);
        $stmt->bind_param("i", $codigo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc(); 
        }

        public function retornarProdutosCotados() {
            $conexao = $this->conectarBD();
            $consulta = "
                SELECT DISTINCT p.codigo, p.nome 
                FROM produto p
                INNER JOIN cotacao c ON p.codigo = c.produto_codigo
            ";
            return mysqli_query($conexao, $consulta);
        }
    
    // Funções para Gerenciar Semanas
    public function inserirSemana($semanaInicio, $semanaFim, $data) {
        $conexao = $this->conectarBD();
        $consulta = "INSERT INTO semanacotacao (semanaInicio, semanaFim, data) 
                     VALUES ('$semanaInicio','$semanaFim','$data')";
        mysqli_query($conexao, $consulta);
    }

    public function atualizarSemana($codigo, $semanaInicio, $semanaFim, $data) {
        $conexao = $this->conectarBD();
        $consulta = "UPDATE semanacotacao SET semanaInicio='$semanaInicio', semanaFim='$semanaFim', data='$data' WHERE codigo='$codigo'";
        return mysqli_query($conexao, $consulta);
    }

    public function deletarSemana($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "DELETE FROM semanacotacao WHERE codigo='$codigo'";
        mysqli_query($conexao, $consulta);
    }

    public function retornarSemanas() {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM semanacotacao";
        return mysqli_query($conexao, $consulta);
    }

    public function retornarSemanasAtuais() {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM semanacotacao WHERE YEARWEEK(semanaInicio, 1) = YEARWEEK(CURDATE(), 1)";
        return mysqli_query($conexao, $consulta);
    }

    public function retornarSemanasVencidas() {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM semanacotacao WHERE semanaFim < CURDATE()";
        return mysqli_query($conexao, $consulta);
    }
    public function buscarSemana($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM semanacotacao WHERE codigo='$codigo'";
        $resultado = mysqli_query($conexao, $consulta);
        return mysqli_fetch_assoc($resultado);
    }

    public function verificarSemanaExistente($semanaInicio, $semanaFim) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT COUNT(*) as count FROM semanacotacao WHERE semanaInicio = '$semanaInicio' AND semanaFim = '$semanaFim'";
        $resultado = mysqli_query($conexao, $consulta);
        $row = mysqli_fetch_assoc($resultado);
        return $row['count'] > 0;
    }

    // Funções para Gerenciar Cotações
public function inserirCotacao($codigoSemana, $produto, $quantidade, $unidade, $fornecedor, $valor) {
    $conexao = $this->conectarBD();
    $consulta = "INSERT INTO cotacao (codigo_semana, produto_codigo,quantidade, unidade_codigo, fornecedor_codigo, valor) 
                VALUES ('$codigoSemana','$produto','$quantidade', '$unidade','$fornecedor','$valor')";
    mysqli_query($conexao, $consulta);
}

    public function retornarCotacoes() {
        $conexao = $this->conectarBD();
        $consulta = "SELECT 
                        c.codigo,
                        c.valor,
                        s.semanaInicio,
                        s.semanaFim,
                        p.nome AS produto, 
                        f.nome AS fornecedor
                    FROM cotacao c
                    JOIN semanacotacao s ON c.codigo_semana = s.codigo
                    JOIN produto p ON c.produto_codigo = p.codigo
                    JOIN fornecedor f ON c.fornecedor_codigo = f.codigo
                    ORDER BY c.valor ASC"; 
        return mysqli_query($conexao, $consulta);
    }

    public function buscarCotacao($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM cotacao WHERE codigo='$codigo'";
        $resultado = mysqli_query($conexao, $consulta);
        return mysqli_fetch_assoc($resultado);
    }

    // public function atualizarCotacao($codigo, $semana, $produto, $fornecedor, $valor) {
    //     $conexao = $this->conectarBD();
    //     $consulta = "UPDATE cotacao SET semana_codigo='$semana', produto_codigo='$produto', fornecedor_codigo='$fornecedor', valor='$valor' WHERE codigo='$codigo'";
    //     return mysqli_query($conexao, $consulta);
    // }

    public function deletarCotacao($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "DELETE FROM cotacao WHERE codigo='$codigo'";
        mysqli_query($conexao, $consulta);
    }

    public function retornarCotacaoPorCodigo($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM cotacao WHERE codigo = ?";
        $stmt = $conexao->prepare($consulta);
        $stmt->bind_param("i", $codigo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    public function atualizarCotacao($codigo, $dados) {
        $conexao = $this->conectarBD();
        $consulta = "UPDATE cotacao 
                     SET produto_codigo = ?, 
                         fornecedor_codigo = ?, 
                         valor = ?, 
                         quantidade = ?, 
                         unidade_codigo = ? 
                     WHERE codigo = ?";
        $stmt = $conexao->prepare($consulta);
        if (!$stmt) {
            die("Erro na preparação da consulta: " . $conexao->error);
        }
        $stmt->bind_param(
            "iisiii", // Tipos: i = inteiro, s = string
            $dados['produto'], 
            $dados['fornecedor'], 
            $dados['valor'], 
            $dados['quantidade'], 
            $dados['unidade'], 
            $codigo // Incluído como o sexto parâmetro
        );
        if (!$stmt->execute()) {
            die("Erro ao atualizar cotação: " . $stmt->error);
        }
        return true;
    }

   
    public function retornarCotacoesPorSemana($codigoSemana) {
        // Conecta ao banco de dados
        $conexao = $this->conectarBD();
        
        // Consulta SQL com as junções e ordenação por valor e nome do produto
        $consulta = "
            SELECT 
                c.codigo, 
                c.valor, 
                s.semanaInicio, 
                s.semanaFim, 
                c.quantidade,
                u.unidade AS unidade_nome, 
                u.sigla AS unidade_sigla,
                p.nome AS produto, 
                f.nome AS fornecedor 
            FROM 
                cotacao c
            JOIN 
                semanacotacao s ON c.codigo_semana = s.codigo
            JOIN 
                produto p ON c.produto_codigo = p.codigo
            JOIN 
                fornecedor f ON c.fornecedor_codigo = f.codigo
            JOIN 
                unidade u ON c.unidade_codigo = u.codigo
            WHERE 
                c.codigo_semana = '$codigoSemana'
            ORDER BY 
                c.valor ASC, 
                p.nome ASC
        ";
        
        // Executa a consulta e retorna o resultado
        $resultado = mysqli_query($conexao, $consulta);
        return $resultado;
    }
    
        public function retornarUnidade() {
            $conexao = $this->conectarBD();
            $consulta = "SELECT * FROM unidade";
            return mysqli_query($conexao, $consulta);
        }
            
     // Funções para Gerenciar Áreas
     public function retornarAreas() {
        $conexao = $this->conectarBD();
        $consulta = "SELECT codigo, area FROM area";
        return mysqli_query($conexao, $consulta);
    }

    public function buscarAreas($termo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT codigo, area FROM area WHERE area LIKE '%$termo%'";
        return mysqli_query($conexao, $consulta);
    }

    public function inserirArea($area) {
        $conexao = $this->conectarBD();
        $consulta = "INSERT INTO area (area) 
                     VALUES ('$area')";
        mysqli_query($conexao, $consulta);
    }

    public function deletarArea($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "DELETE FROM area WHERE codigo='$codigo'"; 
        mysqli_query($conexao, $consulta);
    }

    public function atualizarArea($codigo, $area) {
        $conexao = $this->conectarBD();
        $consulta = "UPDATE area SET area='$area' WHERE codigo='$codigo'";
        return mysqli_query($conexao, $consulta);
    }
    public function retornarAreaPorCodigo($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM area WHERE codigo = ?";
        $stmt = $conexao->prepare($consulta);
        $stmt->bind_param("i", $codigo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc(); 
        }
    

    // Funções para Gerenciar Unidades
    public function inserirUnidade($unidade, $sigla) {
        $conexao = $this->conectarBD();
        $consulta = "INSERT INTO unidade (unidade, sigla) 
                     VALUES ('$unidade', '$sigla')";
        mysqli_query($conexao, $consulta);
    }
    public function retornarUnidades() {
        $conexao = $this->conectarBD();
        $consulta = "SELECT codigo, unidade, sigla FROM unidade";
        return mysqli_query($conexao, $consulta);
    }
    public function buscarUnidades($termo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT codigo, unidade, sigla FROM unidade WHERE unidade LIKE '%$termo%'";
        return mysqli_query($conexao, $consulta);
    }
    public function atualizarUnidade($codigo, $unidade, $sigla) {
        $conexao = $this->conectarBD();
        $consulta = "UPDATE unidade SET unidade='$unidade', sigla='$sigla' WHERE codigo='$codigo'";
        return mysqli_query($conexao, $consulta);
    }

    public function deletarUnidade($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "DELETE FROM unidade WHERE codigo='$codigo'";
        mysqli_query($conexao, $consulta);
    }

    public function retornarUnidadePorCodigo($codigo) {
        $conexao = $this->conectarBD();
        $consulta = "SELECT * FROM unidade WHERE codigo = ?";
        $stmt = $conexao->prepare($consulta);
        $stmt->bind_param("i", $codigo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc(); 
    }
        // Funções para Gerenciar Cardápios
        public function inserirCardapioManha($nome, $produto, $unidade, $quantidade, $qtdeprato, $valorunidade, $valorprato) {
            $conexao = $this->conectarBD();
            $consulta = "INSERT INTO cardapiomanha (nome, produto, unidade, quantidade, qtdeprato, valorunidade, valorprato) 
                         VALUES ('$nome','$produto','$unidade','$quantidade','$qtdeprato','$valorunidade','$valorprato')";
            mysqli_query($conexao, $consulta);
        }
        
        public function inserirCardapioTarde($nome, $produto, $unidade, $quantidade, $qtdeprato, $valorunidade, $valorprato) {
            $conexao = $this->conectarBD();
            $consulta = "INSERT INTO cardapiotarde (nome, produto, unidade, quantidade, qtdeprato, valorunidade, valorprato) 
                         VALUES ('$nome','$produto','$unidade','$quantidade','$qtdeprato','$valorunidade','$valorprato')";
            mysqli_query($conexao, $consulta);
        }
        
        public function atualizarCardapioManha($codigo, $nome, $produto, $unidade, $quantidade, $qtdeprato, $valorunidade, $valorprato) {
            $conexao = $this->conectarBD();
            $consulta = "UPDATE cardapiomanha SET nome='$nome', produto='$produto', unidade='$unidade', quantidade='$quantidade', qtdeprato='$qtdeprato', valorunidade='$valorunidade', valorprato='$valorprato' WHERE codigo='$codigo'";
            return mysqli_query($conexao, $consulta);
        }
        
        public function atualizarCardapioTarde($codigo, $nome, $produto, $unidade, $quantidade, $qtdeprato, $valorunidade, $valorprato) {
            $conexao = $this->conectarBD();
            $consulta = "UPDATE cardapiotarde SET nome='$nome', produto='$produto', unidade='$unidade', quantidade='$quantidade', qtdeprato='$qtdeprato', valorunidade='$valorunidade', valorprato='$valorprato' WHERE codigo='$codigo'";
            return mysqli_query($conexao, $consulta);
        }
        
       
        public function atualizarCardapio($codigo, $dados) {
            $conexao = $this->conectarBD();
            $consulta = "UPDATE cardapiomanha SET nome = ?, produto = ?, unidade = ?, quantidade = ?, qtdeprato = ?, valorunidade = ?, valorprato = ? WHERE codigo = ?";
            $stmt = $conexao->prepare($consulta);
            if (!$stmt) {
                die("Erro na preparação da consulta: " . $conexao->error);
            }
            $stmt->bind_param(
                "ssiidddi", // Tipos ajustados: d para valores decimais
                $dados['nome'], 
                $dados['produto'], 
                $dados['unidade'], 
                $dados['quantidade'], 
                $dados['qtdeprato'], 
                $dados['valorunidade'], // Decimal
                $dados['valorprato'],   // Decimal
                $codigo
            );
            if (!$stmt->execute()) {
                die("Erro ao atualizar cardápio: " . $stmt->error);
            }
            return true;
        }
public function deletarCardapioManha($codigo) {
    $conexao = $this->conectarBD();
    $consulta = "DELETE FROM cardapiomanha WHERE codigo='$codigo'";
    mysqli_query($conexao, $consulta);
}
public function deletarCardapioTarde($codigo) {
    $conexao = $this->conectarBD();
    $consulta = "DELETE FROM cardapiotarde WHERE codigo='$codigo'";
    mysqli_query($conexao, $consulta);
}
public function retornarCardapiosManha() {
    $conexao = $this->conectarBD();
    $consulta = "SELECT cm.codigo, cm.nome, p.nome AS produto, cm.unidade, cm.quantidade, cm.qtdeprato, cm.valorunidade, cm.valorprato
                 FROM cardapiomanha cm
                 JOIN produto p ON cm.produto = p.codigo";
    return mysqli_query($conexao, $consulta);
}

public function retornarCardapiosTarde() {
    $conexao = $this->conectarBD();
    $consulta = "SELECT ct.codigo, ct.nome, p.nome AS produto, ct.unidade, ct.quantidade, ct.qtdeprato, ct.valorunidade, ct.valorprato
                 FROM cardapiotarde ct
                 JOIN produto p ON ct.produto = p.codigo";
    return mysqli_query($conexao, $consulta);
}
public function retornarCardapioManhaPorCodigo($codigo) {
    $conexao = $this->conectarBD();
    $consulta = "SELECT * FROM cardapiomanha WHERE codigo = ?";
    $stmt = $conexao->prepare($consulta);
    $stmt->bind_param("i", $codigo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->fetch_assoc(); 
    }


public function retornarCardapioTardePorCodigo($codigo) {
    $conexao = $this->conectarBD();
    $consulta = "SELECT * FROM cardapiotarde WHERE codigo = ?";
    $stmt = $conexao->prepare($consulta);
    $stmt->bind_param("i", $codigo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->fetch_assoc(); 
    }

    // public function retornarUnidades() {
    //     $conexao = $this->conectarBD();
    //     $consulta = "SELECT sigla FROM unidade";
    //     $resultado = mysqli_query($conexao, $consulta);
    //     return $resultado;
    // }


// public function atualizarCardapio($codigo, $dados) {
//     $conexao = $this->conectarBD();
//     $consulta = "UPDATE cardapiomanha SET nome = ?, produto = ? WHERE codigo = ?";
//     $stmt = $conexao->prepare($consulta);
//     $stmt->bind_param("ssi", $dados['nome'], $dados['produto'], $codigo);
//     return $stmt->execute();
// }

public function retornarValorCotacaoPorProduto($produtoCodigo) {
    $conexao = $this->conectarBD();
    $consulta = "SELECT valor FROM cotacao WHERE produto_codigo = '$produtoCodigo' ORDER BY codigo DESC LIMIT 1";
    $resultado = mysqli_query($conexao, $consulta);
    $cotacao = mysqli_fetch_assoc($resultado);
    return $cotacao ? $cotacao['valor'] : 0;
}
    
//Função para Logar com Cargo
public function buscarUsuarioPorEmail($email) {
    $conexao = $this->conectarBD();
    $sql = "
        SELECT email, 'administrador' AS origem FROM administrador WHERE email = ?
        UNION
        SELECT email, 'contador' AS origem FROM contador WHERE email = ?
        UNION
        SELECT email, 'nutricionista' AS origem FROM nutricionista WHERE email = ?"
        ;
    
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sss", $email, $email, $email);
    $stmt->execute();
    
    return $stmt->get_result()->fetch_assoc();
}

//Função para alterar senha
public function atualizarSenha($email, $novaSenha, $origem) {
    $conexao = $this->conectarBD();
    $consulta = "UPDATE $origem SET senha=? WHERE email=?";
    $stmt = $conexao->prepare($consulta);
    $stmt->bind_param("ss", $novaSenha, $email);
    return $stmt->execute();
}



public function retornarCotacoesMaisBaratoCaro($codigoSemana) {
    $conexao = $this->conectarBD();

    $consulta = "
        SELECT 
            p.nome AS produto,
            MIN(c.valor) AS menor_valor,
            MAX(c.valor) AS maior_valor
        FROM 
            cotacao c
        JOIN 
            produto p ON c.produto_codigo = p.codigo
        WHERE 
            c.codigo_semana = '$codigoSemana'
        GROUP BY 
            p.nome
    ";

    $resultado = mysqli_query($conexao, $consulta);
    return $resultado;
}

public function verificarEmailExistenteADM($email) {
    $conexao = $this->conectarBD();
    $consulta = "SELECT * FROM administrador WHERE email = '$email'";
    $resultado = mysqli_query($conexao, $consulta);

    if (mysqli_num_rows($resultado) > 0) {
        return true; // Email já existe
    }
    return false; // Email não existe
}

public function verificarEmailExistenteNUT($email) {
    $conexao = $this->conectarBD();
    $consulta = "SELECT * FROM nutricionista WHERE email = '$email'";
    $resultado = mysqli_query($conexao, $consulta);

    if (mysqli_num_rows($resultado) > 0) {
        return true; // Email já existe
    }
    return false; // Email não existe
}

public function verificarEmailExistenteCON($email) {
    $conexao = $this->conectarBD();
    $consulta = "SELECT * FROM contador WHERE email = '$email'";
    $resultado = mysqli_query($conexao, $consulta);

    if (mysqli_num_rows($resultado) > 0) {
        return true; // Email já existe
    }
    return false; // Email não existe
}


}


?>