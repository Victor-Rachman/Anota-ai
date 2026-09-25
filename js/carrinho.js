document.addEventListener('DOMContentLoaded', () => {

    const listaCarrinho = document.getElementById('lista-carrinho');
    const carrinhoVazio = document.getElementById('carrinho-vazio');
    const resumoCompra = document.querySelector('.resumo-compra');

    const resumoSubtotal = document.getElementById('resumo-subtotal');
    const resumoFrete = document.getElementById('resumo-frete');
    const resumoTotal = document.getElementById('resumo-total');

    const CHAVE_CARRINHO = 'anotaai_carrinho';

    const FRETE = 15.00;


    function obterCarrinho() {

        const carrinhoSalvo = localStorage.getItem(CHAVE_CARRINHO);

        if (!carrinhoSalvo) {
            return [];
        }

        try {
            return JSON.parse(carrinhoSalvo);
        } catch (erro) {
            localStorage.removeItem(CHAVE_CARRINHO);
            return [];
        }
    }


    function salvarCarrinho(carrinho) {

        localStorage.setItem(
            CHAVE_CARRINHO,
            JSON.stringify(carrinho)
        );
    }


    function formatarPreco(valor) {

        return `R$ ${valor.toFixed(2).replace('.', ',')}`;

    }


    function renderizarCarrinho() {

        const carrinho = obterCarrinho();

        listaCarrinho.innerHTML = '';

        if (carrinho.length === 0) {

            carrinhoVazio.style.display = 'block';
            resumoCompra.style.display = 'none';

            atualizarResumo([]);

            return;
        }


        carrinhoVazio.style.display = 'none';
        resumoCompra.style.display = 'block';


        carrinho.forEach(produto => {

            const subtotal = produto.preco * produto.quantidade;

            const item = document.createElement('article');

            item.className = 'item-carrinho';

            item.dataset.id = produto.id;
            item.dataset.preco = produto.preco;


            item.innerHTML = `
                <div class="item-imagem">
                    <img
                        src="${produto.imagem}"
                        alt="${produto.nome}"
                    >
                </div>

                <div class="item-detalhes">

                    <h3>${produto.nome}</h3>

                    <p class="item-categoria">
                        ${produto.descricao}
                    </p>

                    <span class="preco-unitario">
                        ${formatarPreco(produto.preco)}
                    </span>

                </div>

                <div class="item-acoes">

                    <div class="controle-qtd">

                        <button
                            class="btn-qtd btn-menos"
                            aria-label="Diminuir quantidade"
                        >
                            -
                        </button>

                        <input
                            type="number"
                            class="input-qtd"
                            value="${produto.quantidade}"
                            min="1"
                            readonly
                        >

                        <button
                            class="btn-qtd btn-mais"
                            aria-label="Aumentar quantidade"
                        >
                            +
                        </button>

                    </div>

                    <button
                        class="btn-remover"
                        title="Remover produto"
                        aria-label="Remover produto"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            width="20"
                            height="20"
                        >
                            <polyline points="3 6 5 6 21 6"></polyline>

                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                    </button>

                </div>

                <div class="item-subtotal">

                    <span class="label-subtotal">
                        Subtotal:
                    </span>

                    <span class="valor-subtotal">
                        ${formatarPreco(subtotal)}
                    </span>

                </div>
            `;


            listaCarrinho.appendChild(item);

        });


        adicionarEventos();

        atualizarResumo(carrinho);

    }


    function adicionarEventos() {

        const botoesMais =
            document.querySelectorAll('.btn-mais');

        const botoesMenos =
            document.querySelectorAll('.btn-menos');

        const botoesRemover =
            document.querySelectorAll('.btn-remover');


        botoesMais.forEach(btn => {

            btn.addEventListener('click', () => {

                const item =
                    btn.closest('.item-carrinho');

                const id = item.dataset.id;

                alterarQuantidade(id, 1);

            });

        });


        botoesMenos.forEach(btn => {

            btn.addEventListener('click', () => {

                const item =
                    btn.closest('.item-carrinho');

                const id = item.dataset.id;

                alterarQuantidade(id, -1);

            });

        });


        botoesRemover.forEach(btn => {

            btn.addEventListener('click', () => {

                const item =
                    btn.closest('.item-carrinho');

                const id = item.dataset.id;

                removerProduto(id);

            });

        });

    }


    function alterarQuantidade(id, valor) {

        const carrinho = obterCarrinho();

        const produto = carrinho.find(
            item => item.id === id
        );

        if (!produto) {
            return;
        }


        produto.quantidade += valor;


        if (produto.quantidade <= 0) {

            removerProduto(id);

            return;

        }


        salvarCarrinho(carrinho);

        renderizarCarrinho();

    }


    function removerProduto(id) {

        let carrinho = obterCarrinho();

        carrinho = carrinho.filter(
            produto => produto.id !== id
        );

        salvarCarrinho(carrinho);

        renderizarCarrinho();

    }


    function atualizarResumo(carrinho) {

        let subtotalGeral = 0;


        carrinho.forEach(produto => {

            subtotalGeral +=
                produto.preco * produto.quantidade;

        });


        const frete =
            subtotalGeral > 0 ? FRETE : 0;


        const total =
            subtotalGeral + frete;


        resumoSubtotal.textContent =
            formatarPreco(subtotalGeral);

        resumoFrete.textContent =
            formatarPreco(frete);

        resumoTotal.textContent =
            formatarPreco(total);

    }


    renderizarCarrinho();

});