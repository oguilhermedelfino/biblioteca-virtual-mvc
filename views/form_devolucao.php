<?php
session_start();

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] != true) {
    header("location: ../actions/login_proc.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devolução de Livros - Biblioteca</title>
    <link rel="stylesheet" href="../assets/css/devolucao.css">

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


    <div class="h1">
        <h1>Devolução de Livros</h1>
    </div>

    <fieldset>
        <form action="../actions/salvar_devolucao.php" method="POST">
            <div>
                <label>Nome do Livro: </label>
                <select name="isbn" required>
                    <?php
                    include "../config/conexao.php";
                    try {
                        $sql = "SELECT isbn, nome_livro FROM livros";
                        $resul = $pdo->query($sql);
                        
                        while ($row = $resul->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='" . $row['isbn'] . "'>"
                                . $row['nome_livro'] . "</option>";
                        }
                    } catch (PDOException $e) {
                         echo "<option disabled>Erro ao carregar livros</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label>Nome do Cliente: </label>
                <select name="id_cliente" required>
                    <?php
                    // A conexão já foi incluída acima, mas se precisar reincluir, verifique se não dá erro de redeclaração. 
                    // O ideal é incluir uma vez só no topo, mas manterei aqui conforme seu padrão.
                    include_once "../config/conexao.php"; 
                    try {
                        $sql = "SELECT id_cliente, nome FROM cliente";
                        $resul = $pdo->query($sql);

                        while ($row = $resul->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='" . $row['id_cliente'] . "'>"
                                . $row['nome'] . "</option>";
                        }
                    } catch (PDOException $e) {
                         echo "<option disabled>Erro ao carregar clientes</option>";
                    }
                    ?>
                </select>
            </div>
            <div>
                <label>Codigo do Usuário</label>
                <select name="id_usuario" required>
                    <?php
                    include_once "../config/conexao.php";
                    try {
                        $sql = "SELECT id_usuario, nome FROM usuario";
                        $resul = $pdo->query($sql);

                        while ($row = $resul->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='" . $row['id_usuario'] . "'>"
                                . $row['nome'] . "</option>";
                        }
                    } catch (PDOException $e) {
                         echo "<option disabled>Erro ao carregar usuários</option>";
                    }
                    ?>
                </select>
            </div>
            <br>
            <button type="submit">Realizar Devolução</button>
        </form>
    </fieldset>
    <footer>
        <p>2024 Biblioteca Virtual - Todos os direitos reservados</p>
    </footer>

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
</body>

</html>