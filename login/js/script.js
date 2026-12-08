document.getElementById("login-form").addEventListener("submit", function(event) {
 
    event.preventDefault();
 
    var category = document.getElementById("category").value;
    var email = document.getElementById("email").value;
    var password = document.getElementById("password").value;
 
   var message = document.getElementById("message");
 
message.innerHTML = "";
 
if (category == "") {
    message.innerHTML = "Please select a user category";
    return;
}
 
if (email.trim() == "") {
    message.innerHTML = "Please enter your email address";
    return;
}
 
var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
 
if (!emailPattern.test(email)) {
    message.innerHTML = "Please enter a valid email address";
    return;
}
if (password.trim() == "") {
    message.innerHTML = "Please enter your password";
    return;
}
 
if (password.length < 6) {
    message.innerHTML = "Password must contain at least 6 characters";
    return;
}
message.innerHTML = "Login form validation successful!";
 
});