// main.js - all the JavaScript for the site (plain JavaScript, no libraries).
// Each part checks that its elements exist, so one file works on every page.

// ---------- 1. Menu filter (menus.php) ----------
var filterButtons = document.querySelectorAll("[data-filter]");
var menuCards = document.querySelectorAll("[data-theme]");

for (var i = 0; i < filterButtons.length; i++) {
    filterButtons[i].addEventListener("click", function () {
        var chosen = this.getAttribute("data-filter");

        // Highlight only the clicked button
        for (var b = 0; b < filterButtons.length; b++) {
            filterButtons[b].classList.remove("active");
        }
        this.classList.add("active");

        // Show the cards that match, hide the rest
        for (var c = 0; c < menuCards.length; c++) {
            var cardType = menuCards[c].getAttribute("data-theme");
            if (chosen === "all" || chosen === cardType) {
                menuCards[c].style.display = "";
            } else {
                menuCards[c].style.display = "none";
            }
        }
    });
}

// ---------- 2. Reservation form (reservation.php) ----------
var form = document.getElementById("reservation-form");

if (form) {
    var nameInput = document.getElementById("full_name");
    var emailInput = document.getElementById("email");
    var phoneInput = document.getElementById("phone");
    var dinnerSelect = document.getElementById("dinner");
    var guestsInput = document.getElementById("guests");

    // Show a red error message under a field
    function showError(input, message) {
        input.classList.add("is-invalid");
        input.nextElementSibling.textContent = message; // the .invalid-feedback div
    }

    function clearError(input) {
        input.classList.remove("is-invalid");
    }

    // Live total = price of the chosen dinner x number of guests
    function updateTotal() {
        var option = dinnerSelect.options[dinnerSelect.selectedIndex];
        var price = Number(option.getAttribute("data-price")) || 0;
        var guests = Number(guestsInput.value) || 0;
        document.getElementById("total").textContent = price * guests;
    }

    dinnerSelect.addEventListener("change", updateTotal);
    guestsInput.addEventListener("input", updateTotal);
    updateTotal(); // run once when the page loads

    // Check every field when the form is submitted
    form.addEventListener("submit", function (event) {
        var allGood = true;

        clearError(nameInput);
        clearError(emailInput);
        clearError(phoneInput);
        clearError(dinnerSelect);
        clearError(guestsInput);

        if (nameInput.value.trim() === "") {
            showError(nameInput, "Please enter your full name.");
            allGood = false;
        }

        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(emailInput.value.trim())) {
            showError(emailInput, "Please enter a valid email address.");
            allGood = false;
        }

        var phonePattern = /^[0-9+ ]{7,15}$/;
        if (!phonePattern.test(phoneInput.value.trim())) {
            showError(phoneInput, "Phone must be 7 to 15 characters: digits, spaces or +.");
            allGood = false;
        }

        if (dinnerSelect.value === "") {
            showError(dinnerSelect, "Please choose a dinner.");
            allGood = false;
        }

        var guests = Number(guestsInput.value);
        if (guests < 1 || guests > 8) {
            showError(guestsInput, "Guests must be between 1 and 8.");
            allGood = false;
        }

        // If something is wrong, stop the form from being sent
        if (!allGood) {
            event.preventDefault();
        }
    });
}
