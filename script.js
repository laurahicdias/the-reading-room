const pesquisa = document.getElementById("pesquisa");
const categoria = document.getElementById("categoria");
const livros = document.querySelectorAll(".item-livro");
const semResultados = document.getElementById("sem-resultados");

function filtrarLivros() {
    const texto = pesquisa.value.toLowerCase();
    const categoriaSelecionada = categoria.value;

    let encontrados = 0;

    livros.forEach((livro) => {
        const titulo = livro.dataset.titulo;
        const autor = livro.dataset.autor;
        const categoriaLivro = livro.dataset.categoria;

        const correspondeTexto =
            titulo.includes(texto) || autor.includes(texto);

        const correspondeCategoria =
            categoriaSelecionada === "todas" ||
            categoriaLivro === categoriaSelecionada;

        if (correspondeTexto && correspondeCategoria) {
            livro.style.display = "";
            encontrados++;
        } else {
            livro.style.display = "none";
        }
    });

    semResultados.hidden = encontrados !== 0;
}

pesquisa.addEventListener("input", filtrarLivros);
categoria.addEventListener("change", filtrarLivros);