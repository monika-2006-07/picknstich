// Save Favourite Design

function saveDesign(button) {

    const icon = button.querySelector("i");

    if (icon.classList.contains("fa-regular")) {

        icon.classList.remove("fa-regular");
        icon.classList.add("fa-solid");

        button.style.background = "#e94e91";

        button.innerHTML =
            '<i class="fa-solid fa-heart"></i> Saved';

    } else {

        button.innerHTML =
            '<i class="fa-regular fa-heart"></i> Save Design';

        button.style.background = "#783ec5";

    }

}


// Welcome Animation

document.addEventListener("DOMContentLoaded", function () {

    const cards = document.querySelectorAll(
        ".quick-card, .design-card"
    );

    cards.forEach((card, index) => {

        card.style.opacity = "0";

        setTimeout(() => {

            card.style.transition = "0.6s";
            card.style.opacity = "1";

        }, index * 150);

    });

});