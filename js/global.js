let slideAtual = 0;
const slides = document.querySelectorAll(".slide");
function mostrarSlide(numero) {
    slides.forEach(function(slide) {
        slide.classList.remove("ativo");
    });
    slides[numero].classList.add("ativo");
}
function proximoSlide() {
    slideAtual++;
    if (slideAtual >= slides.length) {
        slideAtual = 0;
}
    mostrarSlide(slideAtual);
}

function slideAnterior() {
    slideAtual--;
    if (slideAtual < 0) {
        slideAtual = slides.length - 1;
    }
    mostrarSlide(slideAtual);
}
setInterval(function() {
    proximoSlide();
}, 5000);
let produtoAtual = 0;
const produtos = document.getElementById("produtos");
function avancarProduto() {
    produtoAtual++;

    if (produtoAtual > 4) {
        produtoAtual = 0;
    }
    atualizarProdutos();
}
function voltarProduto() {

    produtoAtual--;

    if (produtoAtual < 0) {
        produtoAtual = 4;
    }
    atualizarProdutos();
}
function atualizarProdutos() {

    produtos.style.transform =
        "translateX(-" + (produtoAtual * 220) + "px)";
}