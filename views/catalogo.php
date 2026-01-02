<?php
session_start();

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] != true) {
    header("location: ../actions/login_proc.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/tabela.css">
    <title>Catálogo de Livros</title>

</head>
<body>
<header>
        <nav>
            <a href="index.html" class="botao1">Home</a>
            <a href="catalogo.php" class="botao1">Catálogo</a>
            <a href="form_cliente.php" class="botao1">Cadastrar Clientes</a>
            <a href="form_livro.php" class="botao1">Cadastrar Livro</a>
            <a href="form_emprestimo.php" class="botao1">Empréstimo</a>
            <a href="form_devolucao.php" class="botao1">Devolução</a>
            <a href="sobre.html" class="botao1">Sobre nós</a>
            <a href="../actions/login_proc.php" class="botao1">Login</a>
            <a href="../actions/logout.php" class="botao1">Sair</a>
        </nav>
    </header>


    <h1>Catálogo de Livros</h1>
    <br>

    <table>
        <thead>
            <tr>
                <th>ISBN</th>
                <th>Nome do Livro</th>
                <th>Gênero</th>
                <th>Classificação</th>
                <th>Autor</th>
                <th>Data de Publicação</th>
                <th>Quantidade de Exemplares</th>
                <th>Disponibilidade</th>
            </tr>
        </thead>
        <tbody>
            <?php

            include "../config/conexao.php";

            try {
                // Usando PDO para buscar os dados
                $sql = "SELECT * FROM livros";
                $stmt = $pdo->query($sql);

                while ($linha = $stmt->fetch(PDO::FETCH_ASSOC)){
                    $isbn = $linha['isbn'];
                    $nome_livro = $linha['nome_livro'];
                    $genero = $linha['genero'];
                    $classificacao_idade = $linha['classificacao_idade'];
                    $autor = $linha['autor'];
                    $publicacao = $linha['publicacao'];
                    $quant_exemplares = $linha['quant_exemplares'];
                    $disponibilidade = $linha['disponibilidade'];


                echo "<tr>
                        <td>$isbn</td>
                        <td>$nome_livro</td>
                        <td>$genero</td>
                        <td>$classificacao_idade</td>
                        <td>$autor</td>
                        <td>$publicacao</td>
                        <td>$quant_exemplares</td>
                        <td>$disponibilidade</td>
                       </tr>";
                }
            } catch (PDOException $e) {
                echo "<tr><td colspan='8'>Erro ao carregar catálogo: " . $e->getMessage() . "</td></tr>";
            }

            ?>
        </tbody>
    </table>
    <br><br>
    <a type="submit" href="index.html">Voltar</a>
    <a type="submit" href="form_livro.php">Cadastrar Livro</a>
    <div vw class="enabled">
        <div vw-access-button class="active"></div>
        <div vw-plugin-wrapper>
            <div class="vw-plugin-top-wrapper"></div>
        </div>
    </div>
    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
    <script>
        new window.VLibras.Widget('https://vlibras.gov.br/app');
    </script>
    </div>
    <footer>
        <p>2024 Biblioteca Virtual - Todos os direitos reservados</p>
    </footer>
</body>
</html>