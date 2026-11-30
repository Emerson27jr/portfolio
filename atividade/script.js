// Mensagem de teste para verificar se o arquivo JavaScript
// está conectado corretamente ao HTML

console.log("Arquivo JavaScript conectado com sucesso!");

window.onload = function() {
    alert("Bem-vindo ao meu portfólio!");
};


// =========================================
// FUNCIONALIDADE 1: MODO ESCURO
// =========================================

// Seleciona o botão de tema
const botaoTema = document.getElementById("botao-tema");

// Adiciona um evento de clique ao botão
botaoTema.addEventListener("click", function() {
    document.body.classList.toggle("modo-escuro");

});


// =========================================
// FUNCIONALIDADE 2: EFEITO NAS TECNOLOGIAS
// =========================================

// Seleciona todos os elementos que possuem a classe "tech-item"
const itensTecnologia = document.querySelectorAll(".tech-item");

// Aplica o efeito em cada item
itensTecnologia.forEach(function(item) {

    // Quando o mouse entra no item
    item.addEventListener("mouseenter", function() {

        item.style.color = "#3498db";
        item.style.fontWeight = "bold";
        item.style.cursor = "pointer";

    });

    // Quando o mouse sai do item
    item.addEventListener("mouseleave", function() {

        item.style.color = "";
        item.style.fontWeight = "";
        item.style.cursor = "";

    });
});


// =============================================
// FUNCIONALIDADE 3: CONTADOR DE CLIQUES SECRETO
// =============================================

// Seleciona o título principal
const tituloNome = document.querySelector("header h1");

// Inicializa o contador
let cliques = 0;

// Adiciona o evento de clique
tituloNome.addEventListener("click", function() {

    cliques = cliques + 1;

    // Se o usuário clicar 5 vezes
    if (cliques === 5) {

        alert("Parabéns! Você descobriu o segredo!");

        // Reseta o contador
        cliques = 0;
    }
});
