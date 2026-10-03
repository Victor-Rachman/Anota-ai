// produtos de todas as páginas 
//carrossel
document.addEventListener("DOMContentLoaded", function() {
    const produtosContainer = document.getElementById("produtos");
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

    if (btnAvancar && btnVoltar) {
        btnAvancar.addEventListener("click", avancarProduto);
        btnVoltar.addEventListener("click", voltarProduto);
    } else {
        console.error("Os botões do carrossel não foram encontrados pelo JavaScript.");
    }
});

// botao topo
    const btnTopo = document.getElementById("btnVoltarTopo");

    if (btnTopo) {
        window.addEventListener("scroll", function() {
            if (window.scrollY > 300) {
                btnTopo.classList.add("mostrar");
            } else {
                btnTopo.classList.remove("mostrar");
            }
        });

        btnTopo.addEventListener("click", function(event) {
            event.preventDefault();

            window.scrollTo({
                top: 0,
                left: 0,
                behavior: "smooth"
            });
        });
    }



// menu
    const menuPrincipal = document.querySelector('.menu-principal');

    if (menuPrincipal) {
        menuPrincipal.addEventListener('mouseenter', function() {
            document.body.classList.add('menu-expandido');
        });

        menuPrincipal.addEventListener('mouseleave', function() {
            document.body.classList.remove('menu-expandido');
        });
    }

// Carrossel do banner
document.addEventListener("DOMContentLoaded", function() {

    const slides = document.querySelectorAll(".banner .slide");
    const btnAnterior = document.querySelector(".seta-banner.anterior");
    const btnProximo = document.querySelector(".seta-banner.proximo");

    let slideAtual = 0;

    function mostrarSlide(indice) {

        slides.forEach(slide => {
            slide.classList.remove("ativo");
        });

        slides[indice].classList.add("ativo");

    }

    if (slides.length > 0 && btnAnterior && btnProximo) {

        btnProximo.addEventListener("click", function() {

            slideAtual++;

            if (slideAtual >= slides.length) {
                slideAtual = 0;
            }

            mostrarSlide(slideAtual);

        });

        btnAnterior.addEventListener("click", function() {

            slideAtual--;

            if (slideAtual < 0) {
                slideAtual = slides.length - 1;
            }

            mostrarSlide(slideAtual);

        });

    }

});