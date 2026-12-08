
function showError(id, message) {
    document.getElementById(id + "-error").innerHTML = message;
    document.getElementById(id).classList.add("error");
    document.getElementById(id).classList.remove("success");
}

function showSuccess(id) {
    document.getElementElementById
    document.getElementById(id + "-error").innerHTML = "";
    document.getElementById(id).classList.remove("error");
    document.getElementById(id).classList.add("success");
}

//name Validation
function validateFullName() {
    var fullname = document.getElementById("fullname").value.trim();
    var namePattern = /^[A-Za-z\s]+$/;

    if (fullname === "") {
        showError("fullname", "Full name is required");
        return false;
    }
    else if (!namePattern.test(fullname)) {
        showError("fullname", "Name should contain only letters");
        return false;
    }
    else {
        showSuccess("fullname");
        return true;
    }
}


// Username Validation
function validateUsername() {
    var username = document.getElementById("username").value.trim();
    var usernamePattern = /^[A-Za-z0-9_]{3,20}$/;

    if (username === "") {
        showError("username", "Username is required");
        return false;
    }
    else if (!usernamePattern.test(username)) {
        showError("username", "Username must be 3-20 characters");
        return false;
    }
    else {
        showSuccess("username");
        return true;
    }
}


// Email Validation
function validateEmail() {
    var email = document.getElementById("email").value.trim();
    var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    if (email === "") {
        showError("email", "Email is required");
        return false;
    }
    else if (!emailPattern.test(email)) {
        showError("email", "Enter a valid email address");
        return false;
    }
    else {
        showSuccess("email");
        return true;
    }
}


//Phone Number Validation
function validatePhone() {
    var phone = document.getElementById("phone_number").value.trim();
    var phonePattern = /^01[3-9]\d{8}$/;

    if (phone === "") {
        showError("phone_number", "Phone number is required");
        return false;
    }
    else if (!phonePattern.test(phone)) {
        showError("phone_number", "Enter a valid 11-digit Bangladeshi phone number");
        return false;
    }
    else {
        showSuccess("phone_number");
        return true;
    }
}


// Date of Birth Validation
function validateDate() {
    var date = document.getElementById("date_of_birth").value;

    if (date === "") {
        showError("date_of_birth", "Date of birth is required");
        return false;
    }

    var selectedDate = new Date(date);
    var today = new Date();
    today.setHours(0, 0, 0, 0);

    if (selectedDate >= today) {
        showError("date_of_birth", "Date of birth must be in the past");
        return false;
    }
    else {
        showSuccess("date_of_birth");
        return true;
    }
}


// Father's Name Validation
function validateFatherName() {
    var fatherName = document.getElementById("father_name").value.trim();
    var namePattern = /^[A-Za-z\s]+$/;

    if (fatherName === "") {
        showError("father_name", "Father's name is required");
        return false;
    }
    else if (!namePattern.test(fatherName)) {
        showError("father_name", "Name should contain only letters");
        return false;
    }
    else {
        showSuccess("father_name");
        return true;
    }
}


// Mother's Name Validation
function validateMotherName() {
    var motherName = document.getElementById("mother_name").value.trim();
    var namePattern = /^[A-Za-z\s]+$/;

    if (motherName === "") {
        showError("mother_name", "Mother's name is required");
        return false;
    }
    else if (!namePattern.test(motherName)) {
        showError("mother_name", "Name should contain only letters");
        return false;
    }
    else {
        showSuccess("mother_name");
        return true;
    }
}


// Gender Validation
function validateGender() {
    var gender = document.getElementById("gender").value;

    if (gender === "") {
        showError("gender", "Please select your gender");
        return false;
    }
    else {
        showSuccess("gender");
        return true;
    }
}


// Address Validation
function validateAddress() {
    var address = document.getElementById("address").value.trim();

    if (address === "") {
        showError("address", "Address is required");
        return false;
    }
    else if (address.length < 10) {
        showError("address", "Address must contain at least 10 characters");
        return false;
    }
    else {
        showSuccess("address");
        return true;
    }
}


// Password Validation
function validatePassword() {
    var password = document.getElementById("password").value;
    var hasMinLength = password.length >= 6;
    var hasNumber = /[0-9]/.test(password);

    if (password === "") {
        showError("password", "Password is required");
        return false;
    }
    else if (!hasMinLength || !hasNumber) {
        showError("password", "Password must have at least 6 characters and 1 number");
        return false;
    }
    else {
        showSuccess("password");
        return true;
    }
}


// Confirm Password Validation
function validateConfirmPassword() {
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirmpassword").value;

    if (confirmPassword === "") {
        showError("confirmpassword", "Confirm password is required");
        return false;
    }
    else if (confirmPassword !== password) {
        showError("confirmpassword", "Passwords do not match");
        return false;
    }
    else {
        showSuccess("confirmpassword");
        return true;
    }
}


// Form Validation
function validateForm() {
    var a = validateFullName();
    var b = validateUsername();
    var c = validateEmail();
    var d = validatePhone();
    var e = validateDate();
    var f = validateFatherName();
    var g = validateMotherName();
    var h = validateGender();
    var i = validateAddress();
    var j = validatePassword();
    var k = validateConfirmPassword();

    if (!a || !b || !c || !d || !e || !f || !g || !h || !i || !j || !k) {
        document.getElementById("success-message").innerHTML = "";
        return false;
    }
    else {
        document.getElementById("success-message").innerHTML =
            "Registration Successful!";
        return true;
    }
}


// Events
document.addEventListener("DOMContentLoaded", function() {

    document.getElementById("fullname").addEventListener("blur", validateFullName);
    document.getElementById("username").addEventListener("blur", validateUsername);
    document.getElementById("email").addEventListener("blur", validateEmail);
    document.getElementById("phone_number").addEventListener("blur", validatePhone);
    document.getElementById("date_of_birth").addEventListener("change", validateDate);
    document.getElementById("father_name").addEventListener("blur", validateFatherName);
    document.getElementById("mother_name").addEventListener("blur", validateMotherName);
    document.getElementById("gender").addEventListener("change", validateGender);
    document.getElementById("address").addEventListener("blur", validateAddress);
    document.getElementById("password").addEventListener("blur", validatePassword);
    document.getElementById("confirmpassword").addEventListener("blur", validateConfirmPassword);

    document.getElementById("registration-form").addEventListener("submit", function(event) {
        event.preventDefault();

        if (validateForm()) {
            alert("Registration Successful!");
        }
    });

    document.getElementById("registration-form").addEventListener("reset", function() {
        setTimeout(function() {
            var inputs = document.querySelectorAll("#registration input, #registration select");

            inputs.forEach(function(input) {
                input.classList.remove("error");
                input.classList.remove("success");
            });

            var messages = document.querySelectorAll(".error-message");

            messages.forEach(function(message) {
                message.innerHTML = "";
            });

            document.getElementById("success-message").innerHTML = "";
        }, 0);
    });

});
