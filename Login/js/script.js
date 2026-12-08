
function showError(input, errorId, message) {
    input.classList.add("input-error");
    input.classList.remove("input-success");
    document.getElementById(errorId).innerHTML = message;
}

function showSuccess(input, errorId) {
    input.classList.remove("input-error");
    input.classList.add("input-success");
    document.getElementById(errorId).innerHTML = "";
}

// Category Validation
function validateCategory() {
    var category = document.getElementById("category");

    if (category.value == "") {
        showError(category, "category-error", "Please select a user category");
        return false;
    } else {
        showSuccess(category, "category-error");
        return true;
    }
}

// Email Validation
function validateEmail() {
    var email = document.getElementById("email");
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email.value.trim() == "") {
        showError(email, "email-error", "Please enter your email address");
        return false;
    }

    if (!emailPattern.test(email.value)) {
        showError(email, "email-error", "Please enter a valid email address");
        return false;
    } else {
        showSuccess(email, "email-error");
        return true;
    }
}

// Password Validation
function validatePassword() {
    var password = document.getElementById("password");

    if (password.value.trim() == "") {
        showError(password, "password-error", "Please enter your password");
        return false;
    }

    if (password.value.length < 6) {
        showError(password, "password-error", "Password must contain at least 6 characters");
        return false;
    } else {
        showSuccess(password, "password-error");
        return true;
    }
}

// Form Validation
function validateForm() {
    var a = validateCategory();
    var b = validateEmail();
    var c = validatePassword();

    if (!a || !b || !c) {
        return false;
    } else {
        return true;
    }
}

// Real-Time Validation Events
document.getElementById("category").addEventListener("change", validateCategory);

document.getElementById("email").addEventListener("input", validateEmail);

document.getElementById("password").addEventListener("input", validatePassword);

// Login Form Submit
document.getElementById("login-form").addEventListener("submit", function(event) {

    event.preventDefault();

    if (validateForm()) {
        window.location.href = "success.html";
    }

});

// Clear Button
document.getElementById("login-form").addEventListener("reset", function() {

    setTimeout(function() {

        var inputs = document.querySelectorAll("#category, #email, #password");

        inputs.forEach(function(input) {
            input.classList.remove("input-error");
            input.classList.remove("input-success");
        });

        document.getElementById("category-error").innerHTML = "";
        document.getElementById("email-error").innerHTML = "";
        document.getElementById("password-error").innerHTML = "";

    }, 0);

});

