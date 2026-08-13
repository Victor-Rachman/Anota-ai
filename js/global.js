const produtos = document.getElementById("produtos");
const LARGURA_ITEM = 280;
let emTransicao = false;

function avancarProduto() {
    if (emTransicao || !produtos.children.length) return;
    emTransicao = true;

    produtos.style.transition = "transform 0.4s ease-in-out";
    produtos.style.transform = `translateX(-${LARGURA_ITEM}px)`
    setTimeout(() => {
        produtos.style.transition = "none";
        produtos.appendChild(produtos.firstElementChild);
        produtos.style.transform = "translateX(0)";
        emTransicao = false;
    }, 600);
}

function voltarProduto() {
    if (emTransicao || !produtos.children.length) return;
    emTransicao = true;

    produtos.style.transition = "none";
    produtos.insertBefore(produtos.lastElementChild, produtos.firstElementChild);
    produtos.style.transform = `translateX(-${LARGURA_ITEM}px)`;

    setTimeout(() => {
        produtos.style.transition = "transform 0.4s ease-in-out";
        produtos.style.transform = "translateX(0)";
    }, 20); 
    setTimeout(() => {
        emTransicao = false;
    }, 420);
}