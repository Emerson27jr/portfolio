```php
<?php

// ===========================================
// ÁREA DO ADMINISTRADOR
// ===========================================
//
// Esta área permite ao administrador:
//
// 1. Fazer Login;
// 2. Visualizar novos usuários;
// 3. Editar usuários;
// 4. Salvar alterações;
// 5. Excluir usuários.
//


// ===========================================
// INICIA A SESSÃO
// ===========================================

session_start();


// ===========================================
// CONEXÃO COM O BANCO
// ===========================================

$servidor = "localhost";
$usuario = "root";
$senhaBanco = "";

// IMPORTANTE:
// Deve ser o mesmo banco usado no cadastro.php
$banco = "portfolio";

try {

    $pdo = new PDO(
        "mysql:host=$servidor;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senhaBanco
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $erro) {

    die(
        "Erro ao conectar ao banco de dados: " .
        $erro->getMessage()
    );
}


// ===========================================
// DADOS DO ADMINISTRADOR
// ===========================================

$ADMIN_USUARIO = "admin";
$ADMIN_SENHA = "123456";

$mensagem = "";


// ===========================================
// LOGIN DO ADMINISTRADOR
// ===========================================

if (isset($_POST["entrar"])) {

    $login = $_POST["login"] ?? "";
    $senha = $_POST["senha_admin"] ?? "";

    if (
        $login === $ADMIN_USUARIO &&
        $senha === $ADMIN_SENHA
    ) {

        $_SESSION["admin_logado"] = true;

        header("Location: admin.php");
        exit;

    } else {

        $mensagem = "Login ou senha incorretos.";
    }
}


// ===========================================
// SAIR DO SISTEMA
// ===========================================

if (isset($_GET["sair"])) {

    session_destroy();

    header("Location: admin.php");
    exit;
}


// ===========================================
// EXCLUIR USUÁRIO
// ===========================================

if (
    isset($_GET["excluir"]) &&
    isset($_SESSION["admin_logado"])
) {

    $id = filter_input(
        INPUT_GET,
        "excluir",
        FILTER_VALIDATE_INT
    );

    if ($id) {

        $consulta = $pdo->prepare(
            "DELETE FROM usuarios WHERE id = ?"
        );

        $consulta->execute([$id]);

        $mensagem = "Usuário excluído com sucesso.";
    }
}


// ===========================================
// SALVAR ALTERAÇÃO
// ===========================================

if (
    isset($_POST["salvar"]) &&
    isset($_SESSION["admin_logado"])
) {

    $id = filter_input(
        INPUT_POST,
        "id",
        FILTER_VALIDATE_INT
    );

    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");


    // ===========================================
    // VALIDAÇÃO
    // ===========================================

    if (
        !$id ||
        empty($nome) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        $mensagem =
            "Informe um ID, nome e e-mail válidos.";

    } else {

        try {

            $consulta = $pdo->prepare(
                "UPDATE usuarios
                 SET nome = ?, email = ?
                 WHERE id = ?"
            );

            $consulta->execute([
                $nome,
                $email,
                $id
            ]);

            $mensagem =
                "Usuário atualizado com sucesso.";

        } catch (PDOException $erro) {

            $mensagem =
                "Não foi possível salvar. " .
                "O e-mail informado já pertence " .
                "a outro usuário.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Administrador</title>

    <link rel="stylesheet" href="estilo.css">

</head>

<body>

<header>

    <h1>Área do Administrador</h1>

    <nav>

        <a href="index.html">
            Voltar
        </a>

        <?php if (isset($_SESSION["admin_logado"])): ?>

            |
            <a href="admin.php?sair=1">
                Sair
            </a>

        <?php endif; ?>

    </nav>

</header>


<main>

<section>

<?php if (!isset($_SESSION["admin_logado"])): ?>

    <!-- ===========================================
         LOGIN
    ============================================ -->

    <h2>Login do Administrador</h2>


    <?php if (!empty($mensagem)): ?>

        <p>
            <strong>
                <?= htmlspecialchars($mensagem) ?>
            </strong>
        </p>

    <?php endif; ?>


    <form method="post" action="admin.php">

        <p>

            <label for="login">
                Usuário:
            </label>

            <br>

            <input
                type="text"
                name="login"
                id="login"
                required
            >

        </p>


        <p>

            <label for="senha_admin">
                Senha:
            </label>

            <br>

            <input
                type="password"
                name="senha_admin"
                id="senha_admin"
                required
            >

        </p>


        <p>

            <button
                type="submit"
                name="entrar"
            >
                Entrar
            </button>

        </p>

    </form>


    <p>

        <small>

            Usuário:
            <strong>admin</strong>

            <br>

            Senha:
            <strong>123456</strong>

        </small>

    </p>


<?php else: ?>

    <!-- ===========================================
         ÁREA INTERNA
    ============================================ -->

    <h2>Usuários Cadastrados</h2>


    <?php if (!empty($mensagem)): ?>

        <p>
            <strong>
                <?= htmlspecialchars($mensagem) ?>
            </strong>
        </p>

    <?php endif; ?>


    <?php

    // Busca todos os usuários

    $consulta = $pdo->query(
        "SELECT id, nome, email, criado_em
         FROM usuarios
         ORDER BY id DESC"
    );

    $usuarios = $consulta->fetchAll();

    ?>


    <?php if (count($usuarios) === 0): ?>

        <p>
            Nenhum usuário cadastrado.
        </p>

    <?php else: ?>


        <table border="1">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Data</th>
                    <th>Ações</th>

                </tr>

            </thead>


            <tbody>

            <?php foreach ($usuarios as $u): ?>

                <tr>

                    <form
                        method="post"
                        action="admin.php"
                    >

                        <td>

                            <?= (int) $u["id"] ?>

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $u["id"] ?>"
                            >

                        </td>


                        <td>

                            <input
                                type="text"
                                name="nome"
                                value="<?= htmlspecialchars(
                                    $u["nome"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>"
                                required
                            >

                        </td>


                        <td>

                            <input
                                type="email"
                                name="email"
                                value="<?= htmlspecialchars(
                                    $u["email"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>"
                                required
                            >

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $u["criado_em"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>

                        </td>


                        <td>

                            <button
                                type="submit"
                                name="salvar"
                            >
                                Salvar
                            </button>


                            <a
                                href="admin.php?excluir=<?= (int) $u["id"] ?>"
                                onclick="return confirm(
                                    'Tem certeza que deseja excluir este usuário?'
                                );"
                            >
                                Excluir
                            </a>

                        </td>

                    </form>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>


    <?php endif; ?>


<?php endif; ?>

</section>

</main>


<footer>

    <hr>

    <p>
        &copy; 2026 - Desenvolvido por Emerson Junior
    </p>

</footer>

</body>

</html>

