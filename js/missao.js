const blocosMVV = document.querySelectorAll(".bloco-mvv");

blocosMVV.forEach(function (bloco) {
    // Abre o bloco quando o mouse entra na área dele
    bloco.addEventListener("mouseenter", function () {
        bloco.classList.add("aberto");
    });

    // Fecha o bloco assim que o mouse sai da área dele
    bloco.addEventListener("mouseleave", function () {
        bloco.classList.remove("aberto");
    });

    // Mantém o clique apenas como suporte (essencial para funcionar em celulares)
    const botao = bloco.querySelector(".cabecalho-mvv");
    botao.addEventListener("click", function () {
        bloco.classList.toggle("aberto");
    })});