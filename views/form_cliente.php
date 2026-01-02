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
    <title>Cadastro Cliente</title>
    <link rel="stylesheet" href="../assets/css/cadastro.css">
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
        <br><br>
        <h1>Cadastro do Cliente</h1>
    <main>
        <section>
            <form method="post" action="../actions/salvar_cliente.php">
                    <label for="nome">Nome Completo: </label>
                    <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required> <br><br>
                    <label for="email">Email: </label>
                    <input type="text" id="email" name="email" placeholder="a@a.com" required> <br> <br>
                    <label for="telefone">CPF</label>
                    <input type="text" id="CPF" name="cpf" placeholder="XXX XXX XXX XX" required> <br><br>
                    <label for="telefone">Telefone: </label>
                    <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000" required> <br><br>
                    <label for="date">Data de Nascimento: </label>
                    <input type="date" id="data" name="data"><br><br>
                    <label for="location">CEP: </label>
                    <input type="location" id="CEP" name="cep" placeholder="XX XXX XXX"> <br> <br>
                    <button type="submit">Realizar Cadastro</button>
                    <button type="reset">Resetar</button>
            </form>
        </section>
    </main>
   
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