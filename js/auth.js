// Client-side validation for login forms
document.addEventListener("DOMContentLoaded", function () {
    const loginForms = document.querySelectorAll(".login-container form");

    loginForms.forEach((form) => {
        form.addEventListener("submit", function (e) {
            const email = form.querySelector('input[type="email"]').value;
            const password = form.querySelector('input[type="password"]').value;

            if (!email || !password) {
                e.preventDefault();
                alert("Please fill in all fields.");
            }
        });
    });
});