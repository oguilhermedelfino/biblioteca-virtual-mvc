<?php

$nome = $_POST['nome'];
$email = $_POST['email'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];
$data = $_POST['data'];
$cep = $_POST['cep'];

include "../config/conexao.php";

try {
    $sql = "INSERT INTO cliente (nome, email, cpf, telefone, data_nasc, endereco)
            VALUES (:nome, :email, :cpf, :telefone, :data, :cep)";
            
    $stmt = $pdo->prepare($sql);
    
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':cpf', $cpf);
    $stmt->bindValue(':telefone', $telefone);
    $stmt->bindValue(':data', $data);
    $stmt->bindValue(':cep', $cep);

    if ($stmt->execute()) {
        echo "Cadastro realizado com sucesso!";
        echo "<br> <a href='../views/form_cliente.php'>Voltar</a>";
    } else {
        echo "Erro ao cadastrar.";
    }
} catch (PDOException $e) {
    echo "Erro técnico: " . $e->getMessage();
}
?>