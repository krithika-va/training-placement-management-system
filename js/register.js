// Client-side validation for registration forms
document.querySelector('form').addEventListener('submit', function (e) {
    const password = document.querySelector('input[name="password"]').value;
    const confirmPassword = document.querySelector('input[name="confirm_password"]').value;

    if (password !== confirmPassword) {
        alert("Passwords do not match!");
        e.preventDefault();
    }

    // Additional validation can be added here
    // Example: Check if email is valid, or if required fields are filled
});