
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

// Name Validation
function validateName() {
    var name = document.getElementById("name");
    var namePattern = /^[A-Za-z ]+$/;

    if (name.value.trim() == "") {
        showError(name, "name-error", "Please enter your full name");
        return false;
    }

    if (!namePattern.test(name.value)) {
        showError(name, "name-error", "Name should contain only letters");
        return false;
    }

    showSuccess(name, "name-error");
    return true;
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
    }

    showSuccess(email, "email-error");
    return true;
}

// Phone Validation
function validatePhone() {
    var phone = document.getElementById("phone");
    var phonePattern = /^01[3-9]\d{8}$/;

    if (phone.value.trim() == "") {
        showError(phone, "phone-error", "Please enter your phone number");
        return false;
    }

    if (!phonePattern.test(phone.value)) {
        showError(phone, "phone-error", "Please enter a valid 11-digit phone number");
        return false;
    }

    showSuccess(phone, "phone-error");
    return true;
}

// Password Validation
function validatePassword() {
    var password = document.getElementById("password");
    var passwordPattern = /^(?=.*[0-9]).{6,}$/;

    if (password.value.trim() == "") {
        showError(password, "password-error", "Please enter your password");
        return false;
    }

    if (!passwordPattern.test(password.value)) {
        showError(password, "password-error", "Password must contain at least 6 characters and one number");
        return false;
    }

    showSuccess(password, "password-error");
    return true;
}

// Confirm Password Validation
function validateConfirmPassword() {
    var password = document.getElementById("password");
    var confirmPassword = document.getElementById("confirm-password");

    if (confirmPassword.value.trim() == "") {
        showError(confirmPassword, "confirm-password-error", "Please confirm your password");
        return false;
    }

    if (password.value != confirmPassword.value) {
        showError(confirmPassword, "confirm-password-error", "Passwords do not match");
        return false;
    }

    showSuccess(confirmPassword, "confirm-password-error");
    return true;
}

// Gender Validation
function validateGender() {
    var gender = document.querySelector('input[name="gender"]:checked');
    var genderInputs = document.querySelectorAll('input[name="gender"]');

    if (gender == null) {
        genderInputs.forEach(function(input) {
            input.classList.add("input-error");
        });

        document.getElementById("gender-error").innerHTML = "Please select your gender";
        return false;
    }

    genderInputs.forEach(function(input) {
        input.classList.remove("input-error");
    });

    document.getElementById("gender-error").innerHTML = "";
    return true;
}

// Vehicle Type Validation
function validateVehicleType() {
    var vehicleType = document.getElementById("vehicle-type");

    if (vehicleType.value == "") {
        showError(vehicleType, "vehicle-type-error", "Please select your vehicle type");
        return false;
    }

    showSuccess(vehicleType, "vehicle-type-error");
    return true;
}

// Vehicle Number Validation
function validateVehicleNumber() {
    var vehicleNumber = document.getElementById("vehicle-number");
    var vehiclePattern = /^[0-9]+$/;

    if (vehicleNumber.value.trim() == "") {
        showError(vehicleNumber, "vehicle-number-error", "Please enter your vehicle number");
        return false;
    }

    if (!vehiclePattern.test(vehicleNumber.value)) {
        showError(vehicleNumber, "vehicle-number-error", "Vehicle number must contain only numbers");
        return false;
    }

    showSuccess(vehicleNumber, "vehicle-number-error");
    return true;
}

// Driving Licence Validation
function validateLicenceNumber() {
    var licenceNumber = document.getElementById("licence-number");

    if (licenceNumber.value.trim() == "") {
        showError(licenceNumber, "licence-number-error", "Please enter your driving licence number");
        return false;
    }

    showSuccess(licenceNumber, "licence-number-error");
    return true;
}

// Address Validation
function validateAddress() {
    var address = document.getElementById("address");

    if (address.value.trim() == "") {
        showError(address, "address-error", "Please enter your address");
        return false;
    }

    showSuccess(address, "address-error");
    return true;
}

// Form Validation
function validateForm() {
    var a = validateName();
    var b = validateEmail();
    var c = validatePhone();
    var d = validatePassword();
    var e = validateConfirmPassword();
    var f = validateGender();
    var g = validateVehicleType();
    var h = validateVehicleNumber();
    var i = validateLicenceNumber();
    var j = validateAddress();

    return a && b && c && d && e && f && g && h && i && j;
}

// Real-Time Validation Events
document.getElementById("name").addEventListener("input", validateName);
document.getElementById("email").addEventListener("input", validateEmail);
document.getElementById("phone").addEventListener("input", validatePhone);
document.getElementById("password").addEventListener("input", function() {
    validatePassword();

    if (document.getElementById("confirm-password").value != "") {
        validateConfirmPassword();
    }
});
document.getElementById("confirm-password").addEventListener("input", validateConfirmPassword);

document.querySelectorAll('input[name="gender"]').forEach(function(input) {
    input.addEventListener("change", validateGender);
});

document.getElementById("vehicle-type").addEventListener("change", validateVehicleType);
document.getElementById("vehicle-number").addEventListener("input", validateVehicleNumber);
document.getElementById("licence-number").addEventListener("input", validateLicenceNumber);
document.getElementById("address").addEventListener("input", validateAddress);

// Registration Form Submit
// Registration Form Submit
document.getElementById("registration-form").addEventListener("submit", function(event) {

    event.preventDefault();

    if (validateForm()) {
        window.location.href = "registration_success.html";
    }

});
// Clear Button
document.getElementById("registration-form").addEventListener("reset", function() {

    setTimeout(function() {

        var inputs = document.querySelectorAll("#registration-form input, #registration-form select, #registration-form textarea");

        inputs.forEach(function(input) {
            input.classList.remove("input-error");
            input.classList.remove("input-success");
        });

        var errors = document.querySelectorAll("#registration-form [id$='-error']");

        errors.forEach(function(error) {
            error.innerHTML = "";
        });

    }, 0);

});
