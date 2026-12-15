
// UNI MARKET JAVASCRIPT



// Mobile navigation
const menuBtn = document.getElementById("menuBtn");
const navLinks = document.getElementById("navLinks");

if (menuBtn) {

    menuBtn.addEventListener("click", function () {

        navLinks.classList.toggle("show");

    });

}


// Favorite buttons
const favoriteButtons = document.querySelectorAll(".favorite-btn");

favoriteButtons.forEach(function (button) {

    button.addEventListener("click", function () {

        if (button.textContent.trim() === "♡") {

            button.textContent = "♥";

        } else {

            button.textContent = "♡";

        }

    });

});