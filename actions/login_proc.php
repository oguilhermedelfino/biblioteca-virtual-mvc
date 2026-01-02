<?php

include "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cpf = $_POST['cpf'];
    $senha = $_POST['senha'];

    try {
        $sql = "SELECT * FROM usuario WHERE cpf = :cpf AND senha = :senha";
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':cpf', $cpf);
        $stmt->bindValue(':senha', $senha);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            session_start();
            $_SESSION['usuario_logado'] = true;
            $_SESSION['cpf_usuario'] = $cpf;

            header("Location: ../views/index.html");
            exit;
        } else {
            echo "<script>
                    alert('CPF ou senha inválidos!');
                    window.location.href='../views/index.html';
                  </script>";
        }
    } catch (PDOException $e) {
        echo "Erro no sistema: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Login</title>
    <link rel="stylesheet" href="../assets/css/login.css">
    <link rel="icon" href="biblioteca.jpg">
</head>

<body>

    <header>
        <nav>
            <a href="../views/index.html" class="botao1">Home</a>
            <a href="../views/catalogo.php" class="botao1">Catálogo</a>
            <a href="../views/form_cliente.php" class="botao1">Cadastrar Clientes</a>
            <a href="../views/form_livro.php" class="botao1">Cadastrar Livro</a>
            <a href="../views/form_emprestimo.php" class="botao1">Empréstimo</a>
            <a href="../views/form_devolucao.php" class="botao1">Devolução</a>
            <a href="../views/sobre.html" class="botao1">Sobre nós</a>
            <a href="../actions/login.proc.php" class="botao1">Login</a>
            <a href="../actions/logout.php" class="botao1">Sair</a>
        </nav>
    </header>

    <br><br><br><br><br><br>
    <h1>Login, Biblioteca&#x1F513;</h1>
    <section>
        <div>
            <form method="post" action="../actions/login_proc.php">
                <label for="cpf">CPF:</label>
                <input type="text" name="cpf" placeholder="XXX.XXX.XXX-XX" required>
                <br>
                <label for="senha">Senha:</label>
                <input type="password" name="senha" placeholder="Digite sua senha" required>
                <br>
                <br>
                <center>
                    <button type="submit">Efetuar Login</button>
                    <br><br>
                    <button type="reset">Resetar</button>
                </center>
            </form>
    </section>

    <br><br>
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
    </form>
    </main>
    </div>
    <footer>
        <p>2024 Biblioteca Virtual - Todos os direitos reservados</p>
    </footer>
</body>

</html>