<?php
    $isbn = $_POST['isbn'];

    include "../config/conexao.php";

    try {
        $update_sql = "UPDATE livros SET quant_exemplares = quant_exemplares + 1 WHERE isbn = :isbn";
        $stmt = $pdo->prepare($update_sql);
        
        if ($stmt->execute([':isbn' => $isbn])) {
            echo "Devolução registrada e estoque atualizado!";
            header('refresh:2; url=../views/catalogo.php');
        } else {
            echo "Erro ao atualizar estoque.";
        }
    } catch (PDOException $e) {
        echo "Erro técnico: " . $e->getMessage();
    }
?>