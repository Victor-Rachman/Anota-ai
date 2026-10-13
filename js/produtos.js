document.addEventListener("DOMContentLoaded", function () {

    const ordenarProdutos = document.getElementById("ordenarProdutos");
    const listaProdutos = document.querySelector(".lista-produtos");

    if (!ordenarProdutos || !listaProdutos) {
        return;
    }

    const produtos = Array.from(listaProdutos.querySelectorAll(".card-produto"));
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

    const botoesCarrinho = document.querySelectorAll(".btn-carrinho");
    const botoesComprar = document.querySelectorAll(".btn-comprar");
    const botoesCor = document.querySelectorAll(".cor-caderno");

    /*
       OBTER COR SELECIONADA
    */
    function obterCorSelecionada(card) {
        const botaoSelecionado = card.querySelector(".cor-caderno.selecionada");
        if (!botaoSelecionado) {
            return "Preta";
        }
        return botaoSelecionado.dataset.cor;
    }

    /*
       OBTER IMAGEM DA COR
    */
    function obterImagemSelecionada(card) {
        const cor = obterCorSelecionada(card);
        if (cor === "Kraft") {
            return card.dataset.imagemKraft;
        }
        return card.dataset.imagemPreta;
    }

    /*
       SELECIONAR COR
    */
    botoesCor.forEach(function (botao) {
        botao.addEventListener("click", function (evento) {
            evento.preventDefault();
            evento.stopPropagation();

            const card = botao.closest(".card-produto");
            if (!card) return;

            const botoesDoCard = card.querySelectorAll(".cor-caderno");
            botoesDoCard.forEach(function (item) {
                item.classList.remove("selecionada");
            });

            botao.classList.add("selecionada");

            const imagem = card.querySelector(".imagem-produto img");
            if (imagem) {
                imagem.src = obterImagemSelecionada(card);
                imagem.alt = `Caderneta ${card.dataset.nome} na cor ${botao.dataset.cor}`;
            }
        });
    });

    /*
       BOTÃO + (ADICIONAR AO CARRINHO VIA AJAX)
    */
    botoesCarrinho.forEach(function (botao) {
        botao.addEventListener("click", async function (evento) {
            evento.preventDefault();
            evento.stopPropagation();

            const urlOriginal = this.href;
            const textoOriginal = this.textContent;

            this.textContent = "...";
            this.style.pointerEvents = "none";

            try {
                // Envia requisição em segundo plano para o carrinho.php
                const resposta = await fetch(`${urlOriginal}&ajax=1`);
                const resultado = await resposta.text();

                if (resultado.trim() === "sucesso") {
                    this.textContent = "✓";
                } else {
                    this.textContent = "✓";
                }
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

    /*
       BOTÃO COMPRAR (REDIRECIONA PARA O CARRINHO)
    */
    botoesComprar.forEach(function (botao) {
        botao.addEventListener("click", function (evento) {
            evento.stopPropagation();
            // Permite a navegação normal do link diretamente para o carrinho.php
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

    const imagensProdutos = {
        "Informática": [
            "img/produto1.jpg",
            "img/produto1-2.jpg"
        ],
        "Mecânica": [
            "img/produto2.jpg",
            "img/produto2-2.jpg"
        ],
        "Eletrônica": [
            "img/produto3.jpg",
            "img/produto3-2.jpg"
        ],
        "Modelo Base": [
            "img/produto4.jpg",
            "img/produto4-2.jpg"
        ]
    };

    cards.forEach(function (card) {
        card.addEventListener("click", function (evento) {

            if (
                evento.target.closest(".btn-comprar") ||
                evento.target.closest(".btn-carrinho") ||
                evento.target.closest(".cor-caderno")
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

    function atualizarImagem() {
        if (imagemModal) {
            imagemModal.src = imagensAtual[indiceAtual];
            imagemModal.alt = "Imagem do produto";
        }
    }

    if (proxima) {
        proxima.addEventListener("click", function (evento) {
            evento.stopPropagation();
            indiceAtual++;
            if (indiceAtual >= imagensAtual.length) {
                indiceAtual = 0;
            }
            atualizarImagem();
        });
    }

    if (anterior) {
        anterior.addEventListener("click", function (evento) {
            evento.stopPropagation();
            indiceAtual--;
            if (indiceAtual < 0) {
                indiceAtual = imagensAtual.length - 1;
            }
            atualizarImagem();
        });
    }

    if (fechar) {
        fechar.addEventListener("click", function () {
            fecharModal();
        });
    }

    if (modal) {
        modal.addEventListener("click", function (evento) {
            if (evento.target === modal) {
                fecharModal();
            }
        });
    }

    document.addEventListener("keydown", function (evento) {
        if (!modal || !modal.classList.contains("ativo")) {
            return;
        }

        if (evento.key === "Escape") {
            fecharModal();
        }
        if (evento.key === "ArrowRight" && proxima) {
            proxima.click();
        }
        if (evento.key === "ArrowLeft" && anterior) {
            anterior.click();
        }
    });

    function fecharModal() {
        if (modal) {
            modal.classList.remove("ativo");
            document.body.style.overflow = "";
        }
    }

});