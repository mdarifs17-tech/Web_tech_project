<?php
 
$categoryError = $emailError = $passwordError = "";
 
$loginSuccess = "";
 
$category = $email = "";
 
if (isset($_POST["login"])) {
 
    $category = $_POST["category"] ?? "";
 
    $email = trim($_POST["email"] ?? "");
 
    $password = $_POST["password"] ?? "";
 
    // User Category Validation
 
    if (empty($category)) {
 
        $categoryError = "Please select your user category.";
 
    } elseif (!in_array($category, ["customer", "admin", "parking_owner"], true)) {
 
        $categoryError = "Invalid user category.";
 
    }
 
    // Email Validation
 
    if (empty($email)) {
 
        $emailError = "Email is required.";
 
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
 
        $emailError = "Invalid email format. Please enter a valid email.";
 
    }
 
    // Password Validation
 
    if (empty($password)) {
 
        $passwordError = "Password is required.";
 
    } elseif (strlen($password) < 6) {
 
        $passwordError = "Password must contain at least 6 characters.";
 
    }
 
    // Successful Validation
 
    if (empty($categoryError) && empty($emailError) && empty($passwordError)) {
 
        header("Location: ../form/success.php");
        exit();
 
    }
 
}
 
?>