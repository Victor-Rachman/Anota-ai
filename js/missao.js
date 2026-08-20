const blocosMVV = document.querySelectorAll(".bloco-mvv");

blocosMVV.forEach(function (bloco) {

    const botao = bloco.querySelector(".cabecalho-mvv");

    botao.addEventListener("click", function () {

        bloco.classList.toggle("aberto");

    });

});