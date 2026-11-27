
<?php
session_start();

require_once "config/database.php";

if (!isset($_SESSION["carrinho"])) {
    $_SESSION["carrinho"] = [];
}

// Remover produto
if (isset($_GET["remover"])) {
    $id = (int) $_GET["remover"];
    unset($_SESSION["carrinho"][$id]);

    header("Location: carrinho.php");
    exit;
}

// Atualizar quantidades
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["quantidades"])) {

    foreach ($_POST["quantidades"] as $id => $quantidade) {

        $id = (int) $id;
        $quantidade = (int) $quantidade;

        if ($quantidade <= 0) {
            unset($_SESSION["carrinho"][$id]);
            continue;
        }

        $consulta = $pdo->prepare(
            "SELECT estoque FROM produtos WHERE id = ? AND ativo = 1"
        );
        $consulta->execute([$id]);
        $produto = $consulta->fetch();

        if ($produto) {
            $_SESSION["carrinho"][$id] = min($quantidade, (int) $produto["estoque"]);
        } else {
            unset($_SESSION["carrinho"][$id]);
        }
    }

    header("Location: carrinho.php");
    exit;
}

// Buscar produtos do carrinho no banco
$livros = [];
$total = 0;

if (!empty($_SESSION["carrinho"])) {

    $ids = array_keys($_SESSION["carrinho"]);
    $marcadores = implode(",", array_fill(0, count($ids), "?"));

    $consulta = $pdo->prepare("
        SELECT id, titulo, autor, preco, estoque
        FROM produtos
        WHERE id IN ($marcadores) AND ativo = 1
    ");

    $consulta->execute($ids);
    $resultados = $consulta->fetchAll();

    foreach ($resultados as $livro) {
        $livros[$livro["id"]] = $livro;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Meu carrinho | The Reading Room</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>

<body>

<header class="cabecalho">
    <div class="container cabecalho-conteudo">
        <a href="index.php" class="marca">The Reading Room<span>.</span></a>
        <a href="index.php" class="link-voltar">Continuar comprando</a>
    </div>
</header>

<main class="container pagina-carrinho">

    <span class="etiqueta">SUA SELEÇÃO</span>

    <h1>Meu carrinho</h1>

    <p>Confira os livros que você escolheu.</p>

    <?php if (empty($livros)): ?>

        <div class="carrinho-vazio">
            <h2>Seu carrinho está vazio.</h2>
            <p>Que tal encontrar uma nova história?</p>
            <a href="index.php#livros" class="botao">Explorar livros</a>
        </div>

    <?php else: ?>

        <form method="POST" action="carrinho.php">

            <div class="lista-carrinho">

                <?php foreach ($livros as $id => $livro): ?>

                    <?php
                    $quantidade = $_SESSION["carrinho"][$id];
                    $subtotal = $livro["preco"] * $quantidade;
                    $total += $subtotal;
                    ?>

                    <div class="item-carrinho">

                        <div>
                            <h3><?php echo htmlspecialchars($livro["titulo"]); ?></h3>

                            <p>
                                Autor: <?php echo htmlspecialchars($livro["autor"]); ?>
                            </p>

                            <p>
                                Preço unitário:
                                R$ <?php echo number_format($livro["preco"], 2, ',', '.'); ?>
                            </p>

                            <p>
                                Estoque disponível: <?php echo $livro["estoque"]; ?>
                            </p>

                            <label>
                                Quantidade:
                                <input
                                    type="number"
                                    name="quantidades[<?php echo $id; ?>]"
                                    value="<?php echo $quantidade; ?>"
                                    min="0"
                                    max="<?php echo $livro["estoque"]; ?>"
                                    required
                                >
                            </label>
                        </div>

                        <div class="item-carrinho-direita">

                            <strong>
                                R$ <?php echo number_format($subtotal, 2, ',', '.'); ?>
                            </strong>

                            <a
                                href="carrinho.php?remover=<?php echo $id; ?>"
                                class="remover"
                            >
                                Remover
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <button type="submit" class="botao-comprar">
                Atualizar carrinho
            </button>

        </form>

        <div class="resumo-carrinho">

            <h2>Total da compra</h2>

            <strong>
                R$ <?php echo number_format($total, 2, ',', '.'); ?>
            </strong>

            <p>Confira os valores antes de finalizar seu pedido.</p>

            <a href="checkout.php" class="botao">
                Finalizar compra
            </a>

        </div>

    <?php endif; ?>

    <a href="index.php" class="botao-voltar-topo">
        Voltar para a página inicial ↑
    </a>

</main>

<footer class="rodape">

    <a href="index.php" class="marca marca-rodape">
        The Reading Room<span>.</span>
    </a>

    <p>© 2026 The Reading Room | Todos os direitos reservados.</p>

    <p class="autora">
        Desenvolvido por Laurah Isabelle Chagas Dias
        <br>
        3º ano de TI 01
    </p>

</footer>

</body>
</html>
