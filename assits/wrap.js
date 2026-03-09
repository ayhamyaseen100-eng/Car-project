Plugin: [require("daisyui")]
const cards = document.querySelectorAll(".carousel-card");
let currentIndex = 0;


function showCard(index) {
    cards.forEach((card, i) => {
        card.classList.add("hidden");
        if (i === index) card.classList.remove("hidden");
    });
}
showCard(currentIndex);
setInterval(() => {
    currentIndex++;
    if (currentIndex >= cards.length) currentIndex = 0;
    showCard(currentIndex);
}, 2000);