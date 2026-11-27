
<?php
session_start();
require_once "config/database.php";

// Exigir login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION["carrinho"])) {
    header("Location: carrinho.php");
    exit;
}

$ids = array_keys($_SESSION["carrinho"]);
$marcadores = implode(",", array_fill(0, count($ids), "?"));

$pdo->beginTransaction();

try {
    $consulta = $pdo->prepare("
        SELECT id, titulo, preco, estoque
        FROM produtos
        WHERE id IN ($marcadores) AND ativo = 1
        FOR UPDATE
    ");
    $consulta->execute($ids);
    $produtos = $consulta->fetchAll();

    if (count($produtos) !== count($ids)) {
        throw new Exception("Um ou mais livros não estão disponíveis.");
    }

    $total = 0;

    foreach ($produtos as $produto) {
        $quantidade = (int) $_SESSION["carrinho"][$produto["id"]];

        if ($quantidade <= 0 || $quantidade > $produto["estoque"]) {
            throw new Exception("Estoque insuficiente para: " . $produto["titulo"]);
        }

        $total += $produto["preco"] * $quantidade;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $forma = $_POST["pagamento"] ?? "";

        $formasPermitidas = ["PIX", "Boleto", "Cartão"];

        if (!in_array($forma, $formasPermitidas, true)) {
            throw new Exception("Selecione uma forma de pagamento válida.");
        }

        $pedido = $pdo->prepare("
            INSERT INTO pedidos (usuario_id, total, forma_pagamento, status)
            VALUES (?, ?, ?, 'Pago')
        ");

        $pedido->execute([
            $_SESSION["usuario_id"],
            $total,
            $forma
        ]);

        $pedidoId = $pdo->lastInsertId();

        foreach ($produtos as $produto) {
            $quantidade = (int) $_SESSION["carrinho"][$produto["id"]];

            $item = $pdo->prepare("
                INSERT INTO itens_pedido
                (pedido_id, produto_id, quantidade, preco_unitario)
                VALUES (?, ?, ?, ?)
            ");

            $item->execute([
                $pedidoId,
                $produto["id"],
                $quantidade,
                $produto["preco"]
            ]);

            $estoque = $pdo->prepare("
                UPDATE produtos
                SET estoque = estoque - ?
                WHERE id = ? AND estoque >= ?
            ");

            $estoque->execute([
                $quantidade,
                $produto["id"],
                $quantidade
            ]);

            if ($estoque->rowCount() !== 1) {
                throw new Exception("Não foi possível atualizar o estoque.");
            }
        }

        $pdo->commit();

        $_SESSION["carrinho"] = [];
        $_SESSION["pedido_confirmado"] = $pedidoId;

        header("Location: checkout.php?sucesso=1");
        exit;
    }

    $pdo->commit();

} catch (Exception $erro) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $mensagemErro = $erro->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar compra | The Reading Room</title>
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

    <?php if (isset($_GET["sucesso"])): ?>

        <div class="carrinho-vazio">
            <span class="etiqueta">PEDIDO CONFIRMADO</span>
            <h1>Obrigado pela sua compra!</h1>
            <p>Seu pedido foi registrado com sucesso.</p>
            <p>Número do pedido: #<?php echo (int) ($_SESSION["pedido_confirmado"] ?? 0); ?></p>
            <a href="index.php" class="botao">Voltar à loja</a>
        </div>

    <?php else: ?>

        <span class="etiqueta">QUASE LÁ</span>
        <h1>Finalizar compra</h1>
        <p>Escolha uma forma de pagamento simulada.</p>

        <?php if (isset($mensagemErro)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($mensagemErro); ?>
            </div>
        <?php endif; ?>

        <div class="resumo-carrinho">
            <h2>Resumo do pedido</h2>

            <?php foreach ($produtos as $produto): ?>
                <p>
                    <?php echo htmlspecialchars($produto["titulo"]); ?>
                    × <?php echo (int) $_SESSION["carrinho"][$produto["id"]]; ?>
                </p>
            <?php endforeach; ?>

            <strong>
                Total: R$ <?php echo number_format($total, 2, ',', '.'); ?>
            </strong>
        </div>

        <form method="POST" class="mt-4" style="max-width: 500px;">

            <label class="form-label">Forma de pagamento</label>

            <select name="pagamento" class="form-select mb-4" required>
                <option value="">Selecione</option>
                <option value="PIX">PIX (simulado)</option>
                <option value="Boleto">Boleto (simulado)</option>
                <option value="Cartão">Cartão (simulado)</option>
            </select>

            <button type="submit" class="botao-comprar">
                Confirmar pedido
            </button>

        </form>

    <?php endif; ?>

</main>

<footer class="rodape">
    <a href="index.php" class="marca marca-rodape">The Reading Room<span>.</span></a>
    <p>© 2026 The Reading Room | Todos os direitos reservados.</p>
</footer>

</body>
</html>
