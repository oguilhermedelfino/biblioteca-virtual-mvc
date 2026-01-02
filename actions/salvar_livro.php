<?php

$isbn = $_POST['isbn'];
$livro = $_POST['livro'];
$genero = $_POST['genero'];
$classificacao = $_POST['idade'];
$autor = $_POST['autor'];
$data = $_POST['data'];
$qtd = $_POST['qtd'];
$disp = $_POST['disp'];

include "../config/conexao.php";

try {
    $sql = "INSERT INTO livros (isbn, nome_livro, genero, classificacao_idade, autor, publicacao, quant_exemplares, disponibilidade)
            VALUES (:isbn, :livro, :genero, :classificacao, :autor, :data, :qtd, :disp)";
            
    $stmt = $pdo->prepare($sql);
    
    $sucesso = $stmt->execute([
        ':isbn' => $isbn,
        ':livro' => $livro,
        ':genero' => $genero,
        ':classificacao' => $classificacao,
        ':autor' => $autor,
        ':data' => $data,
        ':qtd' => $qtd,
        ':disp' => $disp
    ]);

    if ($sucesso){
        echo "Livro cadastrado com sucesso!";
        echo "<br> <a href='../views/catalogo.php'>Voltar</a>";
    }
} catch (PDOException $e) {
    echo "Erro ao cadastrar livro: " . $e->getMessage();
}
?>