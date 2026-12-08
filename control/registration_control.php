
<?php

$nameError=$emailError=$phoneError=$passwordError=
$confirmPasswordError=$genderError=$vehicleTypeError=
$vehicleNumberError=$licenceNumberError=$addressError="";

$name=$email=$phone=$gender=$vehicle_type="";
$vehicle_number=$licence_number=$address="";

$hasError="";

if (isset($_POST["submit"])) {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    $gender = $_POST["gender"] ?? "";
    $vehicle_type = $_POST["vehicle_type"] ?? "";

    $vehicle_number = trim($_POST["vehicle_number"] ?? "");
    $licence_number = trim($_POST["licence_number"] ?? "");
    $address = trim($_POST["address"] ?? "");

    // Name Validation
    if (empty($name)) {
        $nameError = "Full name is required.";
        $hasError=1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $nameError = "Name must contain only letters and spaces.";
        $hasError=1;
    }

    // Email Validation
    elseif (empty($email)) {
        $emailError = "Email is required.";
        $hasError=1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format. Please enter a valid email.";
        $hasError=1;
    }

    // Phone Validation
    elseif (empty($phone)) {
        $phoneError = "Phone number is required.";
        $hasError=1;
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $phoneError = "Please enter a complete 11 digit phone number.";
        $hasError=1;
    }

    // Password Validation
    elseif (empty($password)) {
        $passwordError = "Password is required.";
        $hasError=1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError=1;
    } elseif (!preg_match("/[0-9]/", $password)) {
        $passwordError = "Password must contain at least one number.";
        $hasError=1;
    }

    // Confirm Password Validation
    elseif (empty($confirm_password)) {
        $confirmPasswordError = "Please confirm your password.";
        $hasError=1;
    } elseif (strcmp($password, $confirm_password) != 0) {
        $confirmPasswordError = "Passwords do not match.";
        $hasError=1;
    }

    // Gender Validation
    elseif (empty($gender)) {
        $genderError = "Please select your gender.";
        $hasError=1;
    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $genderError = "Invalid gender selection.";
        $hasError=1;
    }

    // Vehicle Type Validation
    elseif (empty($vehicle_type)) {
        $vehicleTypeError = "Please select vehicle type.";
        $hasError=1;
    } elseif (!in_array($vehicle_type, ["Car", "MotorCycle", "CNG", "Cycle"], true)) {
        $vehicleTypeError = "Invalid vehicle type.";
        $hasError=1;
    }

    // Vehicle Number Validation
    elseif (empty($vehicle_number)) {
        $vehicleNumberError = "Vehicle number is required.";
        $hasError=1;
    } elseif (!ctype_digit($vehicle_number)) {
        $vehicleNumberError = "Vehicle number must contain only digits.";
        $hasError=1;
    }

    // Driving Licence Validation
    elseif (empty($licence_number)) {
        $licenceNumberError = "Driving licence number is required.";
        $hasError=1;
    }

    // Address Validation
    elseif (empty($address)) {
        $addressError = "Address is required.";
        $hasError=1;
    }

    // Successful Registration
    if (empty($hasError)) {
        header("Location: registration_success.php");
        exit();
    }
}

?>
