<?php
require_once "../config/auth.php";
exigirAdmin();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo | The Reading Room</title>
    <link rel="stylesheet" href="../assets/css/estilo.css">
</head>
<body>

    <main class="pagina-carrinho">
        <h1>Painel Administrativo</h1>
        <p>Bem-vindo ao gerenciamento da The Reading Room.</p>

        <div class="resumo-carrinho">
            <h2>Gerenciar loja</h2>

            <p>
                <a href="produtos.php">Gerenciar produtos</a>
            </p>

            <p>
                <a href="pedidos.php">Visualizar pedidos</a>
            </p>

            <p>
                <a href="../index.php">Voltar à loja</a>
            </p>

            <p>
                <a href="../logout.php">Sair da conta</a>
            </p>
        </div>
    </main>

</body>
</html>