<?php
include"config.php";
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $nome = htmlspecialchars($_POST['nome']);
        $sobrenome = htmlspecialchars($_POST['sobrenome']);
        $data_nascimento = $_POST['data_nascimento'];
        $email = htmlspecialchars($_POST['email']);
        $senha = htmlspecialchars($_POST['senha']);
        try{
            $valida = $conn->prepare("SELECT 1 FROM cadastro WHERE email= ?");
            $valida->bind_param('s', $email);
            $valida->execute();
            $valida->get_result();
            if($valida->num_rows > 0){
                echo "E-mail já cadastrado.";
                $valida-> close();
                $conn-> close();
                exit;
            }
        $valida->close();
        $hash_senha = password_hash($senha, PASSWORD_DEFAULT);
        $sql = $conn->prepare("INSERT INTO cadastro (nome, sobrenome, data_nascimento, email, senha)
                VALUES (?, ?, ?, ?, ?)");
                $sql-> bind_param('sssss', $nome, $sobrenome, $data_nascimento, $email, $hash_senha);
                $sql-> execute();
                $sql-> close();
        
            echo "Cadastro realizado com sucesso! <a href='loginket.html'>Login";
        } catch (mysqli_sql_exception $e) {
            echo "Erro ao cadastrar: " .$e->getMessage();
        }
        mysqli_close($conn);
    }
?>