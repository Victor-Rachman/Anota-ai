document.addEventListener('DOMContentLoaded', () => {
    const botoesMais = document.querySelectorAll('.btn-mais');
    const botoesMenos = document.querySelectorAll('.btn-menos');
    const botoesRemover = document.querySelectorAll('.btn-remover');

    // Incrementar quantidade
    botoesMais.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const item = e.target.closest('.item-carrinho');
            const input = item.querySelector('.input-qtd');
            input.value = parseInt(input.value) + 1;
            atualizarSubtotal(item);
        });
    });

    // Decrementar quantidade
    botoesMenos.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const item = e.target.closest('.item-carrinho');
            const input = item.querySelector('.input-qtd');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
                atualizarSubtotal(item);
            }
        });
    });

    // Remover item
    botoesRemover.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const item = e.target.closest('.item-carrinho');
            item.remove();
            verificarCarrinhoVazio();
            atualizarTotalGeral();
        });
    });

    function atualizarSubtotal(item) {
        const precoUnitario = parseFloat(item.dataset.preco);
        const qtd = parseInt(item.querySelector('.input-qtd').value);
        const subtotal = precoUnitario * qtd;
        
        item.querySelector('.valor-subtotal').textContent = `R$ ${subtotal.toFixed(2).replace('.', ',')}`;
        atualizarTotalGeral();
    }

    function atualizarTotalGeral() {
        let subtotalGeral = 0;
        document.querySelectorAll('.item-carrinho').forEach(item => {
            const preco = parseFloat(item.dataset.preco);
            const qtd = parseInt(item.querySelector('.input-qtd').value);
            subtotalGeral += preco * qtd;
        });

        const frete = 15.00; // Valor fixo de exemplo
        const total = subtotalGeral > 0 ? subtotalGeral + frete : 0;

        document.getElementById('resumo-subtotal').textContent = `R$ ${subtotalGeral.toFixed(2).replace('.', ',')}`;
        document.getElementById('resumo-total').textContent = `R$ ${total.toFixed(2).replace('.', ',')}`;
    }

    function verificarCarrinhoVazio() {
        const itens = document.querySelectorAll('.item-carrinho');
        if (itens.length === 0) {
            document.getElementById('carrinho-vazio').style.display = 'block';
            document.querySelector('.resumo-compra').style.display = 'none';
        }
    }
});