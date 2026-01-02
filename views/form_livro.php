<?php
session_start();

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] != true) {
    header("location: ../actions/login_proc.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Livros</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/login.css">
    <link rel="icon" href="../assets/img/biblioteca.jpg">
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


    <h1>Cadastrar Livros</h1>
    <div id="form-container">
        <main>
            <section>
                <form method="post" action="../actions/salvar_livro.php">
                    <label for="email">ISBN: </label>
                    <input type="number" id="cod" name="isbn" placeholder="Somente números" required> <br> <br>
                    <label for="nome">Nome Livro: </label>
                    <input type="text" id="nome" name="livro" required> <br><br>
                    <label for="telefone">Gênero: </label>
                    <input type="text" id="text" name="genero" placeholder="Digite o Gênero" required> <br><br>
                    <label for="number">Classificação de Idade: </label>
                    <input type="number" id="idade" name="idade"><br><br>
                    <label for="text">Autor: </label>
                    <input type="text" id="autor" name="autor" placeholder="Digite o nome do Autor(a)"> <br> <br>
                    <label for="date">Data de Publicação: </label>
                    <input type="date" id="data" name="data"><br><br>
                    <label for="number">Quantidade de Exemplares: </label>
                    <input type="number" id="qtd" name="qtd"><br><br>
                    <label for="number">Disponibilidade: </label>
                    <input type="text" id="qtd" name="disp"><br><br>
                    
                    <center><button type="submit">Cadastrar Livro</button></center>
                    <br> <br>
                    <center><button type="reset">Resetar</button></center>
                </form>
            </section>
         
        </main>
    </div>
   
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
    <footer>
        <p>2024 Biblioteca Virtual - Todos os direitos reservados</p>
    </footer>
</body>

</html>