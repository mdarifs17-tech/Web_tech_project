
<?php

// Initialize error messages
$fullnameError = $usernameError = $emailError = "";
$phoneError = $dobError = $fatherError = "";
$motherError = $genderError = $addressError = "";
$passwordError = $confirmPasswordError = "";

// Initialize input values
$fullname = $username = $email = "";
$phone_number = $date_of_birth = "";
$father_name = $mother_name = "";
$gender = $address = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $fullname = trim($_POST["fullname"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone_number = trim($_POST["phone_number"] ?? "");
    $date_of_birth = trim($_POST["date_of_birth"] ?? "");
    $father_name = trim($_POST["father_name"] ?? "");
    $mother_name = trim($_POST["mother_name"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $address = trim($_POST["address"] ?? "");

    $password = $_POST["password"] ?? "";
    $confirmpassword = $_POST["confirmpassword"] ?? "";

    $hasError = false;

    // 1. Full Name Validation
    if (empty($fullname)) {
        $fullnameError = "Full name is required.";
        $hasError = true;
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $fullnameError = "Name must contain only letters and spaces.";
        $hasError = true;
    }

    // 2. Username Validation
    if (empty($username)) {
        $usernameError = "Username is required.";
        $hasError = true;
    }
    elseif (strlen($username) < 4 || strlen($username) > 20) {
        $usernameError = "Username must be 4 to 20 characters.";
        $hasError = true;
    }
    elseif (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        $usernameError = "Username can contain letters, numbers and underscore only.";
        $hasError = true;
    }

    // 3. Email Validation
    if (empty($email)) {
        $emailError = "Email is required.";
        $hasError = true;
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
        $hasError = true;
    }

    // 4. Phone Number Validation
    if (empty($phone_number)) {
        $phoneError = "Phone number is required.";
        $hasError = true;
    }
    elseif (!preg_match("/^[0-9]{11}$/", $phone_number)) {
        $phoneError = "Phone number must contain exactly 11 digits.";
        $hasError = true;
    }

    // 5. Date of Birth Validation
    if (empty($date_of_birth)) {
        $dobError = "Date of birth is required.";
        $hasError = true;
    }
    else {
        $dateParts = explode("-", $date_of_birth);

        if (
            count($dateParts) != 3 ||
            !checkdate(
                (int)$dateParts[1],
                (int)$dateParts[2],
                (int)$dateParts[0]
            )
        ) {
            $dobError = "Invalid date of birth.";
            $hasError = true;
        }
        elseif ($date_of_birth > date("Y-m-d")) {
            $dobError = "Date of birth cannot be in the future.";
            $hasError = true;
        }
    }

    // 6. Father's Name Validation
    if (empty($father_name)) {
        $fatherError = "Father's name is required.";
        $hasError = true;
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $father_name)) {
        $fatherError = "Father's name must contain letters only.";
        $hasError = true;
    }

    // 7. Mother's Name Validation
    if (empty($mother_name)) {
        $motherError = "Mother's name is required.";
        $hasError = true;
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $mother_name)) {
        $motherError = "Mother's name must contain letters only.";
        $hasError = true;
    }

    // 8. Gender Validation
    if (empty($gender)) {
        $genderError = "Please select your gender.";
        $hasError = true;
    }
    elseif (!in_array($gender, ["male", "female", "other"], true)) {
        $genderError = "Invalid gender selection.";
        $hasError = true;
    }

    // 9. Address Validation
    if (empty($address)) {
        $addressError = "Address is required.";
        $hasError = true;
    }
    elseif (strlen($address) < 5) {
        $addressError = "Address must contain at least 5 characters.";
        $hasError = true;
    }

    // 10. Password Validation
    if (empty($password)) {
        $passwordError = "Password is required.";
        $hasError = true;
    }
    elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError = true;
    }
    elseif (!preg_match("/[0-9]/", $password)) {
        $passwordError = "Password must contain at least one number.";
        $hasError = true;
    }

    // 11. Confirm Password Validation
    if (empty($confirmpassword)) {
        $confirmPasswordError = "Please confirm your password.";
        $hasError = true;
    }
    elseif ($password !== $confirmpassword) {
        $confirmPasswordError = "Passwords do not match.";
        $hasError = true;
    }

    // Final Validation
    if (!$hasError) {

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Redirect to successful registration page
        header("Location: ../form/submit.php");
        exit();

    }

}

?>
