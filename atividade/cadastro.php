<?php

// ===========================================
// CONEXÃO COM O MYSQL
// ===========================================

$servidor = "localhost";
$usuario = "root";
$senhaBanco = "";
$banco = "portfolio";

try {

    $pdo = new PDO(
        "mysql:host=$servidor;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senhaBanco
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $erro) {

    die("Erro ao conectar com o banco de dados.");
}


// ===========================================
// VARIÁVEIS
// ===========================================

$mensagem = "";

$nome = "";
$email = "";
$senha = "";


// ===========================================
// PROCESSAMENTO DO FORMULÁRIO
// ===========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";


    // ===========================================
    // VALIDAÇÃO
    // ===========================================

    if ($nome === "" || $email === "" || $senha === "") {

        $mensagem = "Por favor, preencha todos os campos.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $mensagem = "Por favor, insira um endereço de e-mail válido.";

    } elseif (strlen($senha) < 6) {

        $mensagem = "A senha deve ter pelo menos 6 caracteres.";

    } else {

        // ===========================================
        // VERIFICA SE O EMAIL JÁ EXISTE
        // ===========================================

        $sql = "SELECT id FROM usuarios WHERE email = :email LIMIT 1";

        $consulta = $pdo->prepare($sql);

        $consulta->execute([
            ":email" => $email
        ]);


        if ($consulta->fetch()) {

            $mensagem = "Este e-mail já está cadastrado.";

        } else {

            // ===========================================
            // CRIA O HASH DA SENHA
            // ===========================================

            $senhaHash = password_hash(
                $senha,
                PASSWORD_DEFAULT
            );


            // ===========================================
            // CADASTRA O USUÁRIO
            // ===========================================

            try {

                $sql = "INSERT INTO usuarios
                        (nome, email, senha)
                        VALUES
                        (:nome, :email, :senha)";

                $consulta = $pdo->prepare($sql);

                $consulta->execute([
                    ":nome" => $nome,
                    ":email" => $email,
                    ":senha" => $senhaHash
                ]);


                $mensagem = "Cadastro realizado com sucesso!";

                // Limpa os campos
                $nome = "";
                $email = "";
                $senha = "";

            } catch (PDOException $erro) {

                $mensagem = "Não foi possível realizar o cadastro.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Cadastro de Usuário</title>

    <link rel="stylesheet" href="estilo.css">

</head>

<body>

    <!-- ===========================================
         CABEÇALHO
    ============================================ -->

    <header>

        <h1>Cadastro</h1>

        <nav>
            <a href="index.html">
                Voltar para o Portfólio
            </a>
        </nav>

    </header>


    <!-- ===========================================
         CONTEÚDO PRINCIPAL
    ============================================ -->

    <main>

        <h2>Crie sua conta</h2>


        <!-- ===========================================
             MENSAGEM
        ============================================ -->

        <?php if ($mensagem !== "") : ?>

            <p>
                <strong>
                    <?php
                    echo htmlspecialchars(
                        $mensagem,
                        ENT_QUOTES,
                        "UTF-8"
                    );
                    ?>
                </strong>
            </p>

        <?php endif; ?>


        <!-- ===========================================
             FORMULÁRIO
        ============================================ -->

        <form action="cadastro.php" method="POST">

            <!-- Nome -->

            <p>

                <label for="nome">
                    Nome:
                </label>

                <br>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    placeholder="Digite seu nome"
                    value="<?php
                        echo htmlspecialchars(
                            $nome,
                            ENT_QUOTES,
                            "UTF-8"
                        );
                    ?>"
                    required
                >

            </p>


            <!-- Email -->

            <p>

                <label for="email">
                    Email:
                </label>

                <br>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Digite seu email"
                    value="<?php
                        echo htmlspecialchars(
                            $email,
                            ENT_QUOTES,
                            "UTF-8"
                        );
                    ?>"
                    required
                >

            </p>


            <!-- Senha -->

            <p>

                <label for="senha">
                    Senha:
                </label>

                <br>

                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Digite sua senha"
                    minlength="6"
                    required
                >

            </p>


            <!-- Botão -->

            <p>

                <button type="submit">
                    Cadastrar
                </button>

            </p>

        </form>

    </main>


    <!-- ===========================================
         RODAPÉ
    ============================================ -->

    <footer>

        <hr>

        <p>
            &copy; 2026 - Desenvolvido por Emerson Junior
        </p>

    </footer>

</body>

</html>