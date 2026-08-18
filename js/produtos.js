document.addEventListener("DOMContentLoaded", function () {

    const ordenarProdutos = document.getElementById("ordenarProdutos");
    const listaProdutos = document.querySelector(".lista-produtos");

    if (!ordenarProdutos || !listaProdutos) {
        return;
    }

    const produtos = Array.from(
        listaProdutos.querySelectorAll(".card-produto")
    );

    const ordemOriginal = [...produtos];

    ordenarProdutos.addEventListener("change", function () {

        const opcao = this.value;

        if (opcao === "padrao") {
            ordemOriginal.forEach(function (produto) {
                listaProdutos.appendChild(produto);
            });

            return;
        }

        produtos.sort(function (a, b) {

            const nomeA = a.dataset.nome.toLowerCase();
            const nomeB = b.dataset.nome.toLowerCase();

            const precoA = parseFloat(a.dataset.preco);
            const precoB = parseFloat(b.dataset.preco);

            if (opcao === "menor-preco") {
                return precoA - precoB;
            }

            if (opcao === "maior-preco") {
                return precoB - precoA;
            }

            if (opcao === "nome") {
                return nomeA.localeCompare(nomeB, "pt-BR");
            }

            return 0;
        });

        produtos.forEach(function (produto) {
            listaProdutos.appendChild(produto);
        });

    });

});

document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("modalProduto");
    const imagemModal = document.getElementById("imagemModal");

    const fechar = document.getElementById("modalFechar");
    const anterior = document.getElementById("modalAnterior");
    const proxima = document.getElementById("modalProxima");

    const cards = document.querySelectorAll(".card-produto");

    let imagensAtual = [];
    let indiceAtual = 0;


    /* =========================================
       IMAGENS DOS PRODUTOS
    ========================================= */

    const imagensProdutos = {

        "Informática": [
            "img/produto1.png",
            "img/produto1-2.png",
            "img/produto1-3.png"
        ],

        "Mecânica": [
            "img/produto2.png",
            "img/produto2-2.png",
            "img/produto2-3.png"
        ],

        "Eletrônica": [
            "img/produto3.png",
            "img/produto3-2.png",
            "img/produto3-3.png"
        ],

        "Modelo Base": [
            "img/produto4.png",
            "img/produto4-2.png",
            "img/produto4-3.png"
        ]

    };


    /* =========================================
       ABRIR PRODUTO
    ========================================= */

    cards.forEach(function (card) {

        card.addEventListener("click", function (evento) {

            /*
             * Impede que o modal abra quando
             * clicar nos botões do card.
             */

            if (
                evento.target.closest(".btn-comprar") ||
                evento.target.closest(".btn-carrinho")
            ) {
                return;
            }

            const nomeProduto = card.dataset.nome;

            imagensAtual = imagensProdutos[nomeProduto] || [];

            if (imagensAtual.length === 0) {
                return;
            }

            indiceAtual = 0;

            atualizarImagem();

            modal.classList.add("ativo");

            document.body.style.overflow = "hidden";
        });

    });


    /* =========================================
       ATUALIZAR IMAGEM
    ========================================= */

    function atualizarImagem() {

        imagemModal.src = imagensAtual[indiceAtual];

        imagemModal.alt = "Imagem do produto";
    }


    /* =========================================
       PRÓXIMA IMAGEM
    ========================================= */

    proxima.addEventListener("click", function (evento) {

        evento.stopPropagation();

        indiceAtual++;

        if (indiceAtual >= imagensAtual.length) {
            indiceAtual = 0;
        }

        atualizarImagem();
    });


    /* =========================================
       IMAGEM ANTERIOR
    ========================================= */

    anterior.addEventListener("click", function (evento) {

        evento.stopPropagation();

        indiceAtual--;

        if (indiceAtual < 0) {
            indiceAtual = imagensAtual.length - 1;
        }

        atualizarImagem();
    });


    /* =========================================
       FECHAR
    ========================================= */

    fechar.addEventListener("click", function () {

        fecharModal();

    });


    /* =========================================
       CLICAR FORA DA IMAGEM
    ========================================= */

    modal.addEventListener("click", function (evento) {

        if (evento.target === modal) {
            fecharModal();
        }

    });


    /* =========================================
       ESC
    ========================================= */

    document.addEventListener("keydown", function (evento) {

        if (!modal.classList.contains("ativo")) {
            return;
        }

        if (evento.key === "Escape") {
            fecharModal();
        }

        if (evento.key === "ArrowRight") {
            proxima.click();
        }

        if (evento.key === "ArrowLeft") {
            anterior.click();
        }

    });


    /* =========================================
       FECHAR MODAL
    ========================================= */

    function fecharModal() {

        modal.classList.remove("ativo");

        document.body.style.overflow = "";
    }

});