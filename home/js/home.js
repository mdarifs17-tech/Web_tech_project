
document.addEventListener("DOMContentLoaded", function() {

    var category = document.getElementById("user-category");
    var loginButton = document.getElementById("login-btn");
    var errorMessage = document.getElementById("category-error");

    // Category Change Event
    category.addEventListener("change", function() {

        if (category.value === "") {
            errorMessage.innerHTML = "Please select a user category.";
        }
        else {
            errorMessage.innerHTML = "";
        }

    });

    // Login Button Click Event
    loginButton.addEventListener("click", function() {

        var selectedCategory = category.value;

        if (selectedCategory === "") {
            errorMessage.innerHTML = "Please select a user category before login.";
        }
        else {
            errorMessage.innerHTML = "";

            window.location.href =
                "../login/login.html?category=" + selectedCategory;
        }

    });

});
