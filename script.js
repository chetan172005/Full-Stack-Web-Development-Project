console.log("FSWD Portal Activated ");



const cards = document.querySelectorAll(".card");



cards.forEach(card => {

    card.addEventListener("mousemove", (e) => {

        let x = e.offsetX;
        let y = e.offsetY;

        card.style.background = `
        radial-gradient(
            circle at ${x}px ${y}px,
            rgba(255,255,255,0.15),
            rgba(255,255,255,0.05)
        )
        `;
    });

    card.addEventListener("mouseleave", () => {

        card.style.background =
        "rgba(255,255,255,0.08)";
    });

});



setTimeout(() => {

    alert("Welcome to FSWD Portal ");

}, 1000);



const heading = document.querySelector("header h1");

let colors = [
    "#ffb703",
    "#00e5ff",
    "#ff006e",
    "#fb5607"
];

let index = 0;

setInterval(() => {

    heading.style.color = colors[index];

    index++;

    if(index >= colors.length){
        index = 0;
    }

}, 1000);



cards.forEach((card, i) => {

    card.animate(

        [
            {
                transform: "translateY(0px)"
            },

            {
                transform: "translateY(-10px)"
            },

            {
                transform: "translateY(0px)"
            }
        ],

        {
            duration: 3000 + (i * 500),
            iterations: Infinity
        }

    );

});