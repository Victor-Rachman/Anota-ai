document.addEventListener("DOMContentLoaded", function () {

    // =========================================================================
    // 12 IMAGENS - 3 ARRAYS COM OS CAMINHOS DAS FOTOS DE CADA PRODUTO
    // =========================================================================

    const fotosCadernetaPreto = [
        "/loja5a/img/preto.webp",
        "/loja5a/img/inf-preto.webp",
        "/loja5a/img/ele-preto.webp",
        "/loja5a/img/mec-preto.webp"
    ];

    const fotosCadernetaBege = [
        "/loja5a/img/bege.webp",
        "/loja5a/img/inf-bege.webp",
        "/loja5a/img/ele-bege.webp",
        "/loja5a/img/mec-bege.webp"
    ];

    const fotosBloquinho = [
        "/loja5a/img/blc-base.webp",
        "/loja5a/img/blc-inf.webp",
        "/loja5a/img/blc-ele.webp",
        "/loja5a/img/blc-mec.webp"
    ];

    // Mapeamento por ID do banco e Slugs comuns
    const galeriaProdutos = {
        "28": fotosCadernetaBege,
        "29": fotosCadernetaPreto,
        "33": fotosBloquinho,

        "caderneta-bege": fotosCadernetaBege,
        "caderneta-preto": fotosCadernetaPreto,
        "caderneta-preta": fotosCadernetaPreto,
        "bloquinho": fotosBloquinho
    };

    // =========================================================================
    // LÓGICA DAS SETINHAS DE NAVEGAÇÃO
    // =========================================================================
    const cards = document.querySelectorAll(".card-produto");

    cards.forEach(function (card) {
        const idProduto = (card.dataset.id || "").trim();
        const slugProduto = (card.dataset.produto || "").toLowerCase().trim();

        // Tenta buscar por ID, depois por Slug
        let fotos = galeriaProdutos[idProduto] || galeriaProdutos[slugProduto] || [];

        // Fallback por palavra-chave caso o slug do banco seja diferente
        if (fotos.length === 0) {
            if (slugProduto.includes("bloqu") || idProduto === "33") {
                fotos = fotosBloquinho;
            } else if (slugProduto.includes("bege") || idProduto === "28") {
                fotos = fotosCadernetaBege;
            } else if (slugProduto.includes("pret") || idProduto === "29") {
                fotos = fotosCadernetaPreto;
            }
        }

        const img = card.querySelector(".imagem-produto img");
        const btnEsq = card.querySelector(".seta-esquerda");
        const btnDir = card.querySelector(".seta-direita");

        let indexAtual = 0;

        if (btnDir) {
            btnDir.addEventListener("click", function (e) {
                e.stopPropagation();
                if (fotos.length === 0) return;
                indexAtual = (indexAtual + 1) % fotos.length;
                img.src = fotos[indexAtual];
            });
        }

        if (btnEsq) {
            btnEsq.addEventListener("click", function (e) {
                e.stopPropagation();
                if (fotos.length === 0) return;
                indexAtual = (indexAtual - 1 + fotos.length) % fotos.length;
                img.src = fotos[indexAtual];
            });
        }
    });

    // =========================================================================
    // ORDENAÇÃO DE PRODUTOS
    // =========================================================================
    const ordenarProdutos = document.getElementById("ordenarProdutos");
    const listaProdutos = document.querySelector(".lista-produtos");

    if (ordenarProdutos && listaProdutos) {
        const arrayProdutos = Array.from(listaProdutos.querySelectorAll(".card-produto"));
        const ordemOriginal = [...arrayProdutos];

        ordenarProdutos.addEventListener("change", function () {
            const opcao = this.value;

            if (opcao === "padrao") {
                ordemOriginal.forEach(p => listaProdutos.appendChild(p));
                return;
            }

            arrayProdutos.sort(function (a, b) {
                const nomeA = a.dataset.nome.toLowerCase();
                const nomeB = b.dataset.nome.toLowerCase();
                const precoA = parseFloat(a.dataset.preco);
                const precoB = parseFloat(b.dataset.preco);

                if (opcao === "menor-preco") return precoA - precoB;
                if (opcao === "maior-preco") return precoB - precoA;
                if (opcao === "nome") return nomeA.localeCompare(nomeB, "pt-BR");
                return 0;
            });

            arrayProdutos.forEach(p => listaProdutos.appendChild(p));
        });
    }

    // =========================================================================
    // BOTÃO COMPRAR / CARRINHO
    // =========================================================================
    const botoesCarrinho = document.querySelectorAll(".btn-carrinho");
    botoesCarrinho.forEach(function (botao) {
        botao.addEventListener("click", async function (evento) {
            evento.preventDefault();
            evento.stopPropagation();

            const urlOriginal = this.href;
            const textoOriginal = this.textContent;

            this.textContent = "...";
            this.style.pointerEvents = "none";

            try {
                await fetch(`${urlOriginal}&ajax=1`);
                this.textContent = "✓";
            } catch (erro) {
                this.textContent = "✓";
            } finally {
                setTimeout(() => {
                    this.textContent = textoOriginal;
                    this.style.pointerEvents = "auto";
                }, 800);
            }
        });
    });

});