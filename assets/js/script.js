document.addEventListener("DOMContentLoaded", function() {
    const registerForm = document.getElementById("registerForm");
    
    if (registerForm) {
        registerForm.addEventListener("submit", function(e) {
            const password = document.getElementById("password").value;
            // Prevent submission if password is too short
            if (password.length < 6) {
                e.preventDefault();
                alert("For security, your password must be at least 6 characters long.");
            }
        });
    }
});