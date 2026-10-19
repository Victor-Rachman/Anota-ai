document.addEventListener("DOMContentLoaded", function () {

    // =========================================================================
    // 12 IMAGENS - 3 ARRAYS COM OS CAMINHOS DAS FOTOS DE CADA PRODUTO
    // =========================================================================

    // ARRAY 1: Caderneta Preto (4 fotos)
    const fotosCadernetaPreto = [
        "../img/produtos/bege.webp", // Foto 1
        "../img/produtos/inf-bege.webp", // Foto 2
        "../img/produtos/ele-bege.webp", // Foto 3
        "../img/produtos/mec-bege.webp"  // Foto 4
    ];

    // ARRAY 2: Caderneta Bege (4 fotos)
    const fotosCadernetaBege = [
         "../img/produtos/preto.webp", // Foto 1
        "../img/produtos/inf-preto.webp", // Foto 2
        "../img/produtos/ele-preto.webp", // Foto 3
        "../img/produtos/mec-preto.webp"  // Foto 4
    ];

    // ARRAY 3: Bloquinho (4 fotos)
    const fotosBloquinho = [
         "../img/produtos/blc-base.webp", // Foto 1
        "../img/produtos/blc-inf.webp", // Foto 2
        "../img/produtos/blc-ele.webp", // Foto 3
        "../img/produtos/blc-mec.webp"  // Foto 4
    ];

    // Mapeamento dos produtos para os arrays correspondentes
    const galeriaProdutos = {
        "caderneta-preto": fotosCadernetaPreto,
        "caderneta-bege": fotosCadernetaBege,
        "bloquinho": fotosBloquinho
    };

    // =========================================================================
    // LÓGICA DAS SETINHAS DE NAVEGAÇÃO
    // =========================================================================
    const cards = document.querySelectorAll(".card-produto");

    cards.forEach(function (card) {
        const idProduto = card.dataset.produto;
        const fotos = galeriaProdutos[idProduto] || [];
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