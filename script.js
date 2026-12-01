
// Reservation Form Validation
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("reservationForm");

    form.addEventListener("submit", function (event) {

        const name = document.getElementById("name").value.trim();
        const email = document.getElementById("email").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const date = document.getElementById("date").value;
        const time = document.getElementById("time").value;
        const guests = document.getElementById("guests").value;

        if (name.length < 3) {
            event.preventDefault();
            alert("Please enter a valid full name.");
            return;
        }

        if (!email.includes("@") || !email.includes(".")) {
            event.preventDefault();
            alert("Please enter a valid email address.");
            return;
        }

        if (phone.length < 10) {
            event.preventDefault();
            alert("Please enter a valid phone number.");
            return;
        }

        if (!date || !time) {
            event.preventDefault();
            alert("Please select a reservation date and time.");
            return;
        }

        if (Number(guests) < 1 || Number(guests) > 20) {
            event.preventDefault();
            alert("The number of guests must be between 1 and 20.");
            return;
        }

        alert("Your reservation details are ready to be submitted!");

    });

});
