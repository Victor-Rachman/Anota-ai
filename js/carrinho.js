document.addEventListener("DOMContentLoaded", () => {
    
    // 1. Tratamento para formulários de adicionar ao carrinho (ex: página de produtos)
    document.querySelectorAll(".form-carrinho").forEach(form => {
        form.addEventListener("submit", async function(event) {
            event.preventDefault();

            const botao = this.querySelector("button");
            const textoOriginal = botao ? botao.textContent : "";
            
            if (botao) {
                botao.textContent = "Carregando...";
                botao.disabled = true;
            }

            const formData = new FormData(this);
            const idProduto = formData.get("id_produto");
            const operacao = formData.get("operacao") || "INCLUIR";

            try {
                // Envia para carrinho.php com os parâmetros GET e a flag ajax=1
                const resposta = await fetch(`carrinho.php?operacao=${operacao}&id_produto=${idProduto}&ajax=1`);
                const resultado = await resposta.text();

                if (resultado.trim() === "sucesso") {
                    if (botao) botao.textContent = "Adicionado ✓";
                } else {
                    if (botao) botao.textContent = "Erro";
                }
            } catch (erro) {
                if (botao) botao.textContent = "Erro";
            } finally {
                setTimeout(() => {
                    if (botao) {
                        botao.textContent = textoOriginal;
                        botao.disabled = false;
                    }
                }, 1000);
            }
        });
    });

    // 2. Tratamento para os botões de Qtd (+ / -) e Remover no carrinho
    document.querySelectorAll(".controle-qtd a, .btn-remover").forEach(link => {
        link.addEventListener("click", async function(event) {
            event.preventDefault();

            const url = new URL(this.href);
            url.searchParams.append("ajax", "1");

            try {
                const resposta = await fetch(url);
                const resultado = await resposta.text();

                if (resultado.trim() === "sucesso") {
                    // Recarrega a página para atualizar subtotais e resumo do pedido
                    window.location.reload();
                } else {
                    alert("Erro ao atualizar o carrinho.");
                }
            } catch (erro) {
                alert("Erro de conexão ao atualizar o carrinho.");
            }
        });
    });

});