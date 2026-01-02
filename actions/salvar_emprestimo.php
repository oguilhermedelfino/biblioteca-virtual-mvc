<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isbn = $_POST['isbn'];
    $id_cliente = $_POST['id_cliente'];
    $id_usuario = $_POST['id_usuario'];

    include "../config/conexao.php";

    try {
        $pdo->beginTransaction();

        $sql_insert = "INSERT INTO emprestimo (isbn, id_cliente, id_usuario) 
                       VALUES (:isbn, :id_cliente, :id_usuario)";
        $stmt_insert = $pdo->prepare($sql_insert);
        $stmt_insert->execute([
            ':isbn' => $isbn,
            ':id_cliente' => $id_cliente,
            ':id_usuario' => $id_usuario
        ]);

        $sql_update = "UPDATE livros SET quant_exemplares = quant_exemplares - 1 WHERE isbn = :isbn";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute([':isbn' => $isbn]);

        $pdo->commit();
        
        header('Location: ../views/catalogo.php');

    } catch (PDOException $e) {
        $pdo->rollBack();
        echo "Erro ao realizar empréstimo: " . $e->getMessage();
    }
}
?>