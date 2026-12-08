
<?php include "../control/registration_control.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<form method="post" id="registration-form" novalidate>

<center>
    <h1>Smart Parking Management System</h1>
    <p>Find Your Parking Space</p>
    <h3>Customer Registration</h3>
</center>

<fieldset>
    <legend>Personal Information</legend>

    <table>

        <tr><td><h4>Full Name</h4></td></tr>
        <tr>
            <td><input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>"></td>
        </tr>
        <tr>
            <td><span class="error"><?php echo $nameError; ?></span></td>
        </tr>

        <tr><td><h4>Email Address</h4></td></tr>
        <tr>
            <td><input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"></td>
        </tr>
        <tr>
            <td><span class="error"><?php echo $emailError; ?></span></td>
        </tr>

        <tr><td><h4>Phone Number</h4></td></tr>
        <tr>
            <td><input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>"></td>
        </tr>
        <tr>
            <td><span class="error"><?php echo $phoneError; ?></span></td>
        </tr>

        <tr><td><h4>Password</h4></td></tr>
        <tr>
            <td><input type="password" id="password" name="password"></td>
        </tr>
        <tr>
            <td><span class="error"><?php echo $passwordError; ?></span></td>
        </tr>

        <tr><td><h4>Confirm Password</h4></td></tr>
        <tr>
            <td><input type="password" id="confirm-password" name="confirm_password"></td>
        </tr>
        <tr>
            <td><span class="error"><?php echo $confirmPasswordError; ?></span></td>
        </tr>

        <tr><td><h4>Gender</h4></td></tr>
        <tr>
            <td>
                <input type="radio" name="gender" value="Male" <?php if($gender=="Male") echo "checked"; ?>> Male

                <input type="radio" name="gender" value="Female" <?php if($gender=="Female") echo "checked"; ?>> Female

                <input type="radio" name="gender" value="Other" <?php if($gender=="Other") echo "checked"; ?>> Other
            </td>
        </tr>
        <tr>
            <td><span class="error"><?php echo $genderError; ?></span></td>
        </tr>

    </table>
</fieldset>

<fieldset>
    <legend>Vehicle Information</legend>

    <h4>Vehicle Type</h4>

    <select id="vehicle-type" name="vehicle_type">
        <option value="">Select Vehicle Type</option>
        <option value="Car" <?php if($vehicle_type=="Car") echo "selected"; ?>>Car</option>
        <option value="MotorCycle" <?php if($vehicle_type=="MotorCycle") echo "selected"; ?>>MotorCycle</option>
        <option value="CNG" <?php if($vehicle_type=="CNG") echo "selected"; ?>>CNG</option>
        <option value="Cycle" <?php if($vehicle_type=="Cycle") echo "selected"; ?>>Cycle</option>
    </select>

    <span class="error"><?php echo $vehicleTypeError; ?></span>

    <h4>Vehicle Number</h4>

    <input type="text" id="vehicle-number" name="vehicle_number" value="<?php echo htmlspecialchars($vehicle_number); ?>">

    <span class="error"><?php echo $vehicleNumberError; ?></span>

    <h4>Driving Licence Number</h4>

    <input type="text" id="licence-number" name="licence_number" value="<?php echo htmlspecialchars($licence_number); ?>">

    <span class="error"><?php echo $licenceNumberError; ?></span>

    <h4>Address:</h4>

    <textarea rows="4" cols="30" id="address" name="address"><?php echo htmlspecialchars($address); ?></textarea>

    <span class="error"><?php echo $addressError; ?></span>

</fieldset>

<center>
    <input type="submit" name="submit" value="Register">
    <input type="reset" value="Clear">
</center>

</form>

</body>
</html>
