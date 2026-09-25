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

    const botoesCarrinho =
        document.querySelectorAll(".btn-carrinho");

    const botoesComprar =
        document.querySelectorAll(".btn-comprar");


    function adicionarProdutoAoCarrinho(card) {

        const nome =
            card.dataset.nome;

        const preco =
            parseFloat(card.dataset.preco);

        const imagem =
            card.querySelector("img").getAttribute("src");

        const descricaoElemento =
            card.querySelector(".informacoes-produto p");

        const descricao =
            descricaoElemento
                ? descricaoElemento.textContent.trim()
                : "Caderneta personalizada";


        let carrinho = [];

        const carrinhoSalvo =
            localStorage.getItem("anotaai_carrinho");


        if (carrinhoSalvo) {

            try {

                carrinho =
                    JSON.parse(carrinhoSalvo);

            } catch (erro) {

                carrinho = [];

            }

        }


        const id =
            nome
                .toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "")
                .replace(/\s+/g, "-");


        const produtoExistente =
            carrinho.find(
                produto => produto.id === id
            );


        if (produtoExistente) {

            produtoExistente.quantidade++;

        } else {

            carrinho.push({

                id: id,

                nome: nome,

                preco: preco,

                imagem: imagem,

                descricao: descricao,

                quantidade: 1

            });

        }


        localStorage.setItem(
            "anotaai_carrinho",
            JSON.stringify(carrinho)
        );

    }


    botoesCarrinho.forEach(function (botao) {

        botao.addEventListener("click", function (evento) {

            evento.preventDefault();

            evento.stopPropagation();


            const card =
                botao.closest(".card-produto");


            if (!card) {
                return;
            }


            adicionarProdutoAoCarrinho(card);


            botao.textContent = "✓";


            setTimeout(function () {

                botao.textContent = "+";

            }, 800);

        });

    });


    botoesComprar.forEach(function (botao) {

        botao.addEventListener("click", function (evento) {

            evento.preventDefault();

            evento.stopPropagation();


            const card =
                botao.closest(".card-produto");


            if (!card) {
                return;
            }


            adicionarProdutoAoCarrinho(card);


            window.location.href =
                botao.href;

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
            "img/produto1.jpg",
            "img/produto1-2.jpg",
            "img/produto1-3.jpg"
        ],

        "Mecânica": [
            "img/produto2.jpg",
            "img/produto2-2.jpg",
            "img/produto2-3.jpg"
        ],

        "Eletrônica": [
            "img/produto3.jpg",
            "img/produto3-2.jpg",
            "img/produto3-3.jpg"
        ],

        "Modelo Base": [
            "img/produto4.jpg",
            "img/produto4-2.jpg",
            "img/produto4-3.jpg"
        ]

    };


    /* =========================================
       ABRIR PRODUTO sla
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