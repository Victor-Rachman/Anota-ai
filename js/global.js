
document.addEventListener("DOMContentLoaded", function() {
    const produtosContainer = document.getElementById("produtos");
    
    // Agora o JS procura os botões pela classe e pelo texto acessível (aria-label), 
    // assim não depende de IDs novos no HTML.
    const btnVoltar = document.querySelector(".seta-produto[aria-label='Produtos anteriores']");
    const btnAvancar = document.querySelector(".seta-produto[aria-label='Próximos produtos']");

    let emTransicao = false;

    function avancarProduto() {
        if (emTransicao || !produtosContainer || !produtosContainer.children.length) return;
        emTransicao = true;

        const item = produtosContainer.firstElementChild;
        const largura = item.offsetWidth;

        produtosContainer.style.transition = "transform 0.4s ease-in-out";
        produtosContainer.style.transform = `translateX(-${largura}px)`;

        setTimeout(() => {
            produtosContainer.style.transition = "none";
            produtosContainer.appendChild(produtosContainer.firstElementChild);
            produtosContainer.style.transform = "translateX(0)";
            emTransicao = false;
        }, 400);
    }

    function voltarProduto() {
        if (emTransicao || !produtosContainer || !produtosContainer.children.length) return;
        emTransicao = true;

        const item = produtosContainer.firstElementChild;
        const largura = item.offsetWidth;

        produtosContainer.style.transition = "none";
        produtosContainer.insertBefore(produtosContainer.lastElementChild, produtosContainer.firstElementChild);
        produtosContainer.style.transform = `translateX(-${largura}px)`;

        setTimeout(() => {
            produtosContainer.style.transition = "transform 0.4s ease-in-out";
            produtosContainer.style.transform = "translateX(0)";
        }, 20);

        setTimeout(() => {
            emTransicao = false;
        }, 420);
    }

    // Só adiciona os cliques se ele realmente encontrou os botões na tela
    if (btnAvancar && btnVoltar) {
        btnAvancar.addEventListener("click", avancarProduto);
        btnVoltar.addEventListener("click", voltarProduto);
    } else {
        console.error("Os botões do carrossel não foram encontrados pelo JavaScript.");
    }
});
    const btnTopo = document.getElementById("btnVoltarTopo");

    // "Ouve" toda vez que o usuário rolar a página
    window.addEventListener("scroll", function() {
        
        // Se a rolagem passar de 300 pixels para baixo, adiciona a classe "mostrar"
        if (window.scrollY > 300) {
            btnTopo.classList.add("mostrar");
        } else {
            // Se voltou para o topo (menos de 300px), remove a classe
            btnTopo.classList.remove("mostrar");
        }
        
    });




    const menuPrincipal = document.querySelector('.menu-principal');

    if (menuPrincipal) {
        menuPrincipal.addEventListener('mouseenter', function() {
            document.body.classList.add('menu-expandido');
        });

        menuPrincipal.addEventListener('mouseleave', function() {
            document.body.classList.remove('menu-expandido');
        });
    }

