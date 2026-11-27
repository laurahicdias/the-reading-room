
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>
    <nav>
        <a href="/the-reading-room/index.php">Início</a>
        <a href="/the-reading-room/index.php#livros">Livros</a>
        <a href="/the-reading-room/carrinho.php">Carrinho</a>

        <?php if (isset($_SESSION["usuario_id"])): ?>

            <span>Olá, <?= htmlspecialchars($_SESSION["usuario_nome"]) ?></span>
            <a href="/the-reading-room/logout.php">Sair</a>

            <?php if (($_SESSION["usuario_tipo"] ?? "") === "admin"): ?>
                <a href="/the-reading-room/admin/index.php">Painel administrativo</a>
            <?php endif; ?>

        <?php else: ?>

            <a href="/the-reading-room/login.php">Entrar</a>
            <a href="/the-reading-room/cadastro.php">Cadastrar</a>

        <?php endif; ?>
    </nav>
</header>
