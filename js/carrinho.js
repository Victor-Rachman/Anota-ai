document.addEventListener("DOMContentLoaded", function () {
  // ORDENAÇÃO DE PRODUTOS

  const ordenarProdutos = document.getElementById("ordenarProdutos");
  const listaProdutos = document.querySelector(".lista-produtos");

  if (ordenarProdutos && listaProdutos) {
    const produtos = Array.from(
      listaProdutos.querySelectorAll(".card-produto")
    );
    const ordemOriginal = [...produtos];

    ordenarProdutos.addEventListener("change", function () {
      const opcao = this.value;

      if (opcao === "padrao") {
        ordemOriginal.forEach((produto) => listaProdutos.appendChild(produto));
        return;
      }

      produtos.sort((a, b) => {
        const nomeA = a.dataset.nome.toLowerCase();
        const nomeB = b.dataset.nome.toLowerCase();
        const precoA = parseFloat(a.dataset.preco);
        const precoB = parseFloat(b.dataset.preco);

        if (opcao === "menor-preco") return precoA - precoB;
        if (opcao === "maior-preco") return precoB - precoA;
        if (opcao === "nome") return nomeA.localeCompare(nomeB, "pt-BR");
        return 0;
      });

      produtos.forEach((produto) => listaProdutos.appendChild(produto));
    });
  }

  // NAVEGAÇÃO DE FOTOS NOS CARDS (CARROSSEL)

  const cardsProdutos = document.querySelectorAll(".card-produto");

  cardsProdutos.forEach((card) => {
    const dataImagensStr = card.dataset.imagens || "";
    const arrayImagens = dataImagensStr
      .split(",")
      .map((img) => img.trim())
      .filter((img) => img !== "");

    if (arrayImagens.length <= 1) return;

    let indiceFotoAtual = 0;
    const imgElement = card.querySelector(".img-card-principal");
    const setaEsq = card.querySelector(".seta-card-esq");
    const setaDir = card.querySelector(".seta-card-dir");
    const dots = card.querySelectorAll(".dot-card");

    function atualizarFotoCard(novoIndice) {
      indiceFotoAtual = novoIndice;
      if (indiceFotoAtual < 0) {
        indiceFotoAtual = arrayImagens.length - 1;
      } else if (indiceFotoAtual >= arrayImagens.length) {
        indiceFotoAtual = 0;
      }

      if (imgElement) {
        imgElement.src = arrayImagens[indiceFotoAtual];
      }

      dots.forEach((dot, idx) => {
        dot.classList.toggle("ativo", idx === indiceFotoAtual);
      });
    }

    if (setaEsq) {
      setaEsq.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        atualizarFotoCard(indiceFotoAtual - 1);
      });
    }

    if (setaDir) {
      setaDir.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        atualizarFotoCard(indiceFotoAtual + 1);
      });
    }

    dots.forEach((dot) => {
      dot.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        const idx = parseInt(dot.dataset.index, 10);
        atualizarFotoCard(idx);
      });
    });
  });

  // SELEÇÃO DE ADESIVOS NOS CARDS

  cardsProdutos.forEach((card) => {
    const btnsAdesivo = card.querySelectorAll(".btn-adesivo");
    const btnComprar = card.querySelector(".btn-comprar");
    const btnCarrinho = card.querySelector(".btn-carrinho");
    const idProduto = card.dataset.id;

    btnsAdesivo.forEach((btn) => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();

        if (btn.disabled || btn.classList.contains("adesivo-esgotado")) {
          return;
        }

        btnsAdesivo.forEach((b) => b.classList.remove("ativo"));
        btn.classList.add("ativo");

        const adesivo = btn.dataset.adesivo;
        const indexImg = parseInt(btn.dataset.index, 10);

        // Troca a imagem do card conforme a variação selecionada
        const dataImagensStr = card.dataset.imagens || "";
        const arrayImagens = dataImagensStr
          .split(",")
          .map((img) => img.trim())
          .filter((img) => img !== "");

        if (arrayImagens[indexImg]) {
          const imgElement = card.querySelector(".img-card-principal");
          if (imgElement) imgElement.src = arrayImagens[indexImg];

          const dots = card.querySelectorAll(".dot-card");
          dots.forEach((dot, idx) => {
            dot.classList.toggle("ativo", idx === indexImg);
          });
        }

        // Atualiza a URL dos botões de ação do produto com o adesivo escolhido
        const novoHref = `carrinho.php?operacao=INCLUIR&id_produto=${idProduto}&adesivo=${encodeURIComponent(
          adesivo
        )}`;
        if (btnComprar && !btnComprar.classList.contains("esgotado")) {
          btnComprar.href = novoHref;
        }
        if (btnCarrinho && !btnCarrinho.classList.contains("esgotado")) {
          btnCarrinho.href = novoHref;
        }
      });
    });
  });

  // BOTÃO DE ADICIONAR AO CARRINHO (AJAX)

  const botoesCarrinho = document.querySelectorAll(".btn-carrinho");
  const botoesComprar = document.querySelectorAll(".btn-comprar");

  botoesCarrinho.forEach(function (botao) {
    botao.addEventListener("click", async function (evento) {
      if (
        this.classList.contains("esgotado") ||
        this.hasAttribute("disabled")
      ) {
        evento.preventDefault();
        evento.stopPropagation();
        return;
      }

      evento.preventDefault();
      evento.stopPropagation();

      const urlOriginal = this.href;
      const textoOriginal = this.textContent;

      this.textContent = "...";
      this.style.pointerEvents = "none";

      try {
        const resposta = await fetch(`${urlOriginal}&ajax=1`);
        const resultado = await resposta.text();

        if (resultado.trim() === "sucesso") {
          this.textContent = "✓";
        } else if (resultado.trim() === "sem_estoque") {
          this.textContent = "✕";
          alert("Atenção: Limite de estoque atingido para esta caderneta!");
        } else if (resultado.trim() === "sem_estoque_adesivo") {
          this.textContent = "✕";
          alert(
            "Atenção: Limite de estoque atingido para o adesivo selecionado!"
          );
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

  botoesComprar.forEach(function (botao) {
    botao.addEventListener("click", function (evento) {
      if (
        this.classList.contains("esgotado") ||
        this.hasAttribute("disabled")
      ) {
        evento.preventDefault();
        evento.stopPropagation();
        return;
      }
      evento.stopPropagation();
    });
  });

  // MODAL DE VISUALIZAÇÃO AMPLIADA DAS FOTOS

  const modal = document.getElementById("modalProduto");
  const imagemModal = document.getElementById("imagemModal");
  const fechar = document.getElementById("modalFechar");
  const anterior = document.getElementById("modalAnterior");
  const proxima = document.getElementById("modalProxima");

  let imagensModalArray = [];
  let indiceModal = 0;

  cardsProdutos.forEach(function (card) {
    card.addEventListener("click", function (evento) {
      if (
        evento.target.closest(".btn-comprar") ||
        evento.target.closest(".btn-carrinho") ||
        evento.target.closest(".seta-card") ||
        evento.target.closest(".dot-card") ||
        evento.target.closest(".btn-adesivo")
      ) {
        return;
      }

      const dataImagensStr = card.dataset.imagens || "";
      imagensModalArray = dataImagensStr
        .split(",")
        .map((img) => img.trim())
        .filter((img) => img !== "");

      if (imagensModalArray.length === 0) {
        const imgAtual = card.querySelector(".img-card-principal");
        if (imgAtual) imagensModalArray = [imgAtual.src];
      }

      if (imagensModalArray.length === 0) return;

      indiceModal = 0;
      atualizarImagemModal();

      if (modal) {
        modal.classList.add("ativo");
        document.body.style.overflow = "hidden";
      }
    });
  });

  function atualizarImagemModal() {
    if (imagemModal && imagensModalArray[indiceModal]) {
      imagemModal.src = imagensModalArray[indiceModal];
      imagemModal.alt = "Imagem do produto ampliada";
    }
  }

  if (proxima) {
    proxima.addEventListener("click", function (evento) {
      evento.stopPropagation();
      indiceModal++;
      if (indiceModal >= imagensModalArray.length) {
        indiceModal = 0;
      }
      atualizarImagemModal();
    });
  }

  if (anterior) {
    anterior.addEventListener("click", function (evento) {
      evento.stopPropagation();
      indiceModal--;
      if (indiceModal < 0) {
        indiceModal = imagensModalArray.length - 1;
      }
      atualizarImagemModal();
    });
  }

  if (fechar) {
    fechar.addEventListener("click", fecharModal);
  }

  if (modal) {
    modal.addEventListener("click", function (evento) {
      if (evento.target === modal) {
        fecharModal();
      }
    });
  }

  document.addEventListener("keydown", function (evento) {
    if (!modal || !modal.classList.contains("ativo")) return;

    if (evento.key === "Escape") fecharModal();
    if (evento.key === "ArrowRight" && proxima) proxima.click();
    if (evento.key === "ArrowLeft" && anterior) anterior.click();
  });

  function fecharModal() {
    if (modal) {
      modal.classList.remove("ativo");
      document.body.style.overflow = "";
    }
  }
});
