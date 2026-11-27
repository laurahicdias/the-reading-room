
<?php
session_start();

require_once "config/database.php";

if (!isset($_SESSION["carrinho"])) {
    $_SESSION["carrinho"] = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["livro_id"])) {
    $id = (int) $_POST["livro_id"];

    $consulta = $pdo->prepare(
        "SELECT id, estoque FROM produtos WHERE id = ? AND ativo = 1"
    );
    $consulta->execute([$id]);
    $produto = $consulta->fetch();

    if ($produto) {
        $quantidade = $_SESSION["carrinho"][$id] ?? 0;

        if ($quantidade < $produto["estoque"]) {
            $_SESSION["carrinho"][$id] = $quantidade + 1;
            header("Location: index.php?adicionado=1#livros");
            exit;
        }

        header("Location: index.php?erro=estoque#livros");
        exit;
    }

    header("Location: index.php#livros");
    exit;
}

$consulta = $pdo->query("
    SELECT p.id, p.titulo, p.autor, p.preco, p.estoque,
           p.cor_capa AS cor, c.nome AS categoria
    FROM produtos p
    INNER JOIN categorias c ON p.categoria_id = c.id
    WHERE p.ativo = 1
    ORDER BY p.id
");
$livros = $consulta->fetchAll();

$consultaCategorias = $pdo->query("SELECT nome FROM categorias ORDER BY nome");
$categorias = $consultaCategorias->fetchAll();

$totalItens = array_sum($_SESSION["carrinho"]);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Reading Room | Livraria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body>

<header class="cabecalho">
    <div class="container cabecalho-conteudo">
        <a href="index.php" class="marca">The Reading Room<span>.</span></a>

        <nav class="menu">
            <a href="#inicio">Início</a>
            <a href="#livros">Livros</a>
            <a href="#sobre">Sobre nós</a>
            <a href="#contato">Contato</a>

            <?php if (isset($_SESSION["usuario_id"])): ?>
                <a href="logout.php">Sair</a>

                <?php if (($_SESSION["usuario_tipo"] ?? "") === "admin"): ?>
                    <a href="admin/index.php">Administração</a>
                <?php endif; ?>

            <?php else: ?>
                <a href="login.php">Entrar</a>
                <a href="cadastro.php">Cadastrar</a>
            <?php endif; ?>
        </nav>

        <a href="carrinho.php" class="carrinho">
            <span>🛒</span>
            <span class="contador"><?php echo $totalItens; ?></span>
        </a>
    </div>
</header>

<main>
    <section class="banner" id="inicio">
        <div class="container banner-conteudo">
            <div class="banner-texto">
                <span class="etiqueta">UM UNIVERSO DE HISTÓRIAS</span>
                <h1>Uma boa história pode mudar tudo.</h1>
                <p>Explore novos mundos, descubra ideias e encontre seu próximo livro favorito.</p>
                <a href="#livros" class="botao">Explorar coleção</a>
            </div>
            <div class="banner-destaque">
                <div class="livro-ilustrativo">
                    <span>THE ART OF</span>
                    <strong>READING</strong>
                    <small>Uma jornada entre páginas</small>
                </div>
            </div>
        </div>
    </section>

    <section class="beneficios">
        <div class="container beneficios-conteudo">
            <div>📚 <span>Livros para todos os gostos</span></div>
            <div>🌿 <span>Novas histórias todos os dias</span></div>
            <div>💚 <span>Feito para quem ama ler</span></div>
        </div>
    </section>

    <section class="secao-livros container" id="livros">
        <div class="cabecalho-secao">
            <span class="etiqueta">NOSSA SELEÇÃO</span>
            <h2>Encontre sua próxima leitura</h2>
            <p>Uma seleção especial de histórias para você.</p>
        </div>

        <?php if (isset($_GET["adicionado"])): ?>
            <div class="alerta-sucesso">Livro adicionado ao carrinho!</div>
        <?php endif; ?>

        <?php if (isset($_GET["erro"])): ?>
            <div class="alert alert-warning">Estoque indisponível para a quantidade solicitada.</div>
        <?php endif; ?>

        <div class="filtros">
            <input type="text" id="pesquisa" placeholder="Pesquisar por título ou autor...">
            <select id="categoria">
                <option value="todas">Todas as categorias</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?php echo htmlspecialchars($categoria["nome"]); ?>">
                        <?php echo htmlspecialchars($categoria["nome"]); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row g-4" id="lista-livros">
            <?php foreach ($livros as $livro): ?>
                <div class="col-12 col-sm-6 col-lg-4 item-livro"
                     data-titulo="<?php echo htmlspecialchars(strtolower($livro["titulo"])); ?>"
                     data-autor="<?php echo htmlspecialchars(strtolower($livro["autor"])); ?>"
                     data-categoria="<?php echo htmlspecialchars($livro["categoria"]); ?>">

                    <article class="livro-card">
                        <div class="capa-livro <?php echo htmlspecialchars($livro["cor"]); ?>">
                            <span class="capa-marca">THE READING ROOM</span>
                            <h3><?php echo htmlspecialchars($livro["titulo"]); ?></h3>
                            <span class="capa-autor"><?php echo htmlspecialchars($livro["autor"]); ?></span>
                        </div>

                        <div class="livro-informacoes">
                            <span class="categoria-livro"><?php echo htmlspecialchars($livro["categoria"]); ?></span>
                            <h3><?php echo htmlspecialchars($livro["titulo"]); ?></h3>
                            <p><?php echo htmlspecialchars($livro["autor"]); ?></p>

                            <div class="livro-compra">
                                <strong>R$ <?php echo number_format($livro["preco"], 2, ',', '.'); ?></strong>

                                <?php if ($livro["estoque"] > 0): ?>
                                    <form method="POST" action="index.php">
                                        <input type="hidden" name="livro_id" value="<?php echo $livro["id"]; ?>">
                                        <button type="submit" class="botao-comprar">Adicionar +</button>
                                    </form>
                                <?php else: ?>
                                    <button class="botao-comprar" disabled>Esgotado</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>

            <p id="sem-resultados" class="sem-resultados" hidden>Nenhum livro encontrado.</p>
        </div>
    </section>

    <section class="sobre" id="sobre">
        <div class="container sobre-conteudo">
            <span class="etiqueta">NOSSA HISTÓRIA</span>
            <h2>Mais do que livros. Um lugar para descobrir.</h2>
            <p>A The Reading Room nasceu da ideia de que cada livro pode abrir portas para novos conhecimentos, sentimentos e possibilidades.</p>
        </div>
    </section>

    <section class="contato container" id="contato">
        <span class="etiqueta">FALE CONOSCO</span>
        <h2>Uma história começa com uma conversa.</h2>
        <p>Obrigado por visitar nossa livraria!</p>
    </section>
</main>

<div class="voltar-topo">
    <a href="#inicio">↑ Voltar ao início</a>
</div>

<footer class="rodape">
    <a href="index.php" class="marca marca-rodape">The Reading Room<span>.</span></a>
    <p>© 2026 The Reading Room | Todos os direitos reservados.</p>
    <p class="autora">
        Desenvolvido por Laurah Isabelle Chagas Dias<br>
        3º ano de TI 01
    </p>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>


