
const form = document.getElementById("registerForm");

form.addEventListener("submit", function (event) {

    event.preventDefault();

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    const message = document.getElementById("message");

    if (name === "" || email === "" || password === "" || confirmPassword === "") {

        message.textContent = "Please fill in all fields.";

    }

    else if (password.length < 8) {

        message.textContent = "Password must be at least 8 characters.";

    }

    else if (password !== confirmPassword) {

        message.textContent = "Passwords do not match.";

    }

    else {

        form.submit();

    }

});