
<?php
session_start();
require_once "config/database.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    if ($nome === "" || $email === "" || strlen($senha) < 6) {
        $erro = "Preencha todos os campos. A senha deve ter pelo menos 6 caracteres.";
    } else {
        $consulta = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $consulta->execute([$email]);

        if ($consulta->fetch()) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $consulta = $pdo->prepare("
                INSERT INTO usuarios (nome, email, senha, tipo)
                VALUES (?, ?, ?, 'cliente')
            ");

            $consulta->execute([$nome, $email, $senhaHash]);

            header("Location: login.php?cadastro=sucesso");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | The Reading Room</title>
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
    <span class="etiqueta">CRIE SUA CONTA</span>
    <h1>Cadastre-se</h1>
    <p>Faça parte da The Reading Room.</p>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form method="POST" class="mt-4" style="max-width: 500px;">
        <div class="mb-3">
            <label class="form-label">Nome completo</label>
            <input type="text" name="nome" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Senha (mínimo 6 caracteres)</label>
            <input type="password" name="senha" class="form-control" minlength="6" required>
        </div>

        <button type="submit" class="botao-comprar">Criar conta</button>
    </form>

    <p class="mt-4">Já possui uma conta? <a href="login.php">Entrar</a></p>
</main>

<footer class="rodape">
    <a href="index.php" class="marca marca-rodape">The Reading Room<span>.</span></a>
    <p>© 2026 The Reading Room | Todos os direitos reservados.</p>
</footer>

</body>
</html>
