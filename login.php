
<?php
session_start();
require_once "config/database.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    $consulta = $pdo->prepare("
        SELECT id, nome, email, senha, tipo
        FROM usuarios
        WHERE email = ?
    ");

    $consulta->execute([$email]);
    $usuario = $consulta->fetch();

    if ($usuario && password_verify($senha, $usuario["senha"])) {
        session_regenerate_id(true);

        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["usuario_nome"] = $usuario["nome"];
        $_SESSION["usuario_tipo"] = $usuario["tipo"];

        header("Location: index.php");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | The Reading Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body>

<header class="cabecalho">
    <div class="container cabecalho-conteudo">
        <a href="index.php" class="marca">The Reading Room<span>.</span></a>
        <a href="index.php" class="link-voltar">Voltar à loja</a>
    </div>
</header>

<main class="container pagina-carrinho">
    <span class="etiqueta">BEM-VINDO DE VOLTA</span>
    <h1>Entrar na sua conta</h1>
    <p>Acesse sua conta para continuar.</p>

    <?php if (isset($_GET["cadastro"])): ?>
        <div class="alert alert-success">Cadastro realizado com sucesso! Faça seu login.</div>
    <?php endif; ?>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form method="POST" class="mt-4" style="max-width: 500px;">
        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Senha</label>
            <input type="password" name="senha" class="form-control" required>
        </div>

        <button type="submit" class="botao-comprar">Entrar</button>
    </form>

    <p class="mt-4">Ainda não possui conta? <a href="cadastro.php">Cadastre-se</a></p>
</main>

<footer class="rodape">
    <a href="index.php" class="marca marca-rodape">The Reading Room<span>.</span></a>
    <p>© 2026 The Reading Room | Todos os direitos reservados.</p>
</footer>

</body>
</html>
