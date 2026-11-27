
<?php
require_once "../config/database.php";
require_once "../config/auth.php";

exigirAdmin();

$consulta = $pdo->query("
    SELECT
        p.id,
        p.total,
        p.forma_pagamento,
        p.status,
        p.criado_em,
        u.nome AS cliente,
        u.email
    FROM pedidos p
    INNER JOIN usuarios u ON p.usuario_id = u.id
    ORDER BY p.criado_em DESC
");

$pedidos = $consulta->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos | The Reading Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/estilo.css">
</head>
<body>

<main class="container pagina-carrinho">

    <h1>Pedidos realizados</h1>

    <p><a href="index.php">Voltar ao painel administrativo</a></p>

    <?php if (count($pedidos) === 0): ?>

        <p>Nenhum pedido realizado até o momento.</p>

    <?php else: ?>

        <?php foreach ($pedidos as $pedido): ?>

            <div class="resumo-carrinho mb-4">

                <h2>Pedido #<?= $pedido["id"] ?></h2>

                <p>
                    <strong>Cliente:</strong>
                    <?= htmlspecialchars($pedido["cliente"]) ?>
                </p>

                <p>
                    <strong>E-mail:</strong>
                    <?= htmlspecialchars($pedido["email"]) ?>
                </p>

                <p>
                    <strong>Data:</strong>
                    <?= date("d/m/Y H:i", strtotime($pedido["criado_em"])) ?>
                </p>

                <p>
                    <strong>Pagamento:</strong>
                    <?= htmlspecialchars($pedido["forma_pagamento"]) ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <?= htmlspecialchars($pedido["status"]) ?>
                </p>

                <h3>Livros comprados</h3>

                <?php
                $itens = $pdo->prepare("
                    SELECT
                        ip.quantidade,
                        ip.preco_unitario,
                        pr.titulo
                    FROM itens_pedido ip
                    INNER JOIN produtos pr ON ip.produto_id = pr.id
                    WHERE ip.pedido_id = ?
                ");

                $itens->execute([$pedido["id"]]);
                $listaItens = $itens->fetchAll();
                ?>

                <?php foreach ($listaItens as $item): ?>

                    <p>
                        <?= htmlspecialchars($item["titulo"]) ?>
                        | Quantidade: <?= $item["quantidade"] ?>
                        | R$ <?= number_format($item["preco_unitario"], 2, ",", ".") ?>
                    </p>

                <?php endforeach; ?>

                <h3>
                    Total: R$ <?= number_format($pedido["total"], 2, ",", ".") ?>
                </h3>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

</body>
</html>

