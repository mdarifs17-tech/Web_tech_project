
<?php
include "../control/registration_control.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Registration</title>
</head>
<body>

    <header id="header">
        <h1>Smart Parking Management System</h1>
        <p>Find Your Parking Space</p>
        <link rel="stylesheet" href="css/registration.css">
    </header>

    <form action="" method="post" id="registration-form">

        <fieldset id="registration">
            <legend>Admin Registration</legend>

            <table>

                <tr>
                    <td><label for="fullname">Full Name:</label></td>
                    <td>
                        <input type="text" id="fullname" name="fullname"
                        value="<?php echo htmlspecialchars($fullname); ?>">
                        <p style="color:red;">
                            <?php echo htmlspecialchars($fullnameError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td><label for="username">Username:</label></td>
                    <td>
                        <input type="text" id="username" name="username"
                        value="<?php echo htmlspecialchars($username); ?>">
                        <p style="color:red;">
                            <?php echo htmlspecialchars($usernameError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td><label for="email">Email:</label></td>
                    <td>
                        <input type="email" id="email" name="email"
                        value="<?php echo htmlspecialchars($email); ?>">
                        <p style="color:red;">
                            <?php echo htmlspecialchars($emailError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td><label for="phone_number">Phone Number:</label></td>
                    <td>
                        <input type="text" id="phone_number" name="phone_number"
                        value="<?php echo htmlspecialchars($phone_number); ?>">
                        <p style="color:red;">
                            <?php echo htmlspecialchars($phoneError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td><label for="date_of_birth">Date of Birth:</label></td>
                    <td>
                        <input type="date" id="date_of_birth" name="date_of_birth"
                        value="<?php echo htmlspecialchars($date_of_birth); ?>">
                        <p style="color:red;">
                            <?php echo htmlspecialchars($dobError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td><label for="father_name">Father's Name:</label></td>
                    <td>
                        <input type="text" id="father_name" name="father_name"
                        value="<?php echo htmlspecialchars($father_name); ?>">
                        <p style="color:red;">
                            <?php echo htmlspecialchars($fatherError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td><label for="mother_name">Mother's Name:</label></td>
                    <td>
                        <input type="text" id="mother_name" name="mother_name"
                        value="<?php echo htmlspecialchars($mother_name); ?>">
                        <p style="color:red;">
                            <?php echo htmlspecialchars($motherError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td><label for="gender">Gender:</label></td>
                    <td>
                        <select id="gender" name="gender">

                            <option value="">Select Gender</option>

                            <option value="male"
                            <?php if ($gender == "male") echo "selected"; ?>>
                                Male
                            </option>

                            <option value="female"
                            <?php if ($gender == "female") echo "selected"; ?>>
                                Female
                            </option>

                            <option value="other"
                            <?php if ($gender == "other") echo "selected"; ?>>
                                Other
                            </option>

                        </select>

                        <p style="color:red;">
                            <?php echo htmlspecialchars($genderError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td><label for="address">Address:</label></td>
                    <td>
                        <input type="text" id="address" name="address"
                        value="<?php echo htmlspecialchars($address); ?>">
                        <p style="color:red;">
                            <?php echo htmlspecialchars($addressError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td><label for="password">Password:</label></td>
                    <td>
                        <input type="password" id="password" name="password">
                        <p style="color:red;">
                            <?php echo htmlspecialchars($passwordError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td><label for="confirmpassword">Confirm Password:</label></td>
                    <td>
                        <input type="password" id="confirmpassword"
                        name="confirmpassword">

                        <p style="color:red;">
                            <?php echo htmlspecialchars($confirmPasswordError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                     <td colspan="2" class="buttons">
                        <input type="submit" name="submit"
                        value="Registration" id="register-btn">

                        <input type="reset" value="Clear" id="clear-btn">
                    </td>
                </tr>

            </table>

        </fieldset>

    </form>

    <footer id="footer">
        <p>Smart Parking Management System</p>
        <p>Park Smarter. Live Better.</p>
    </footer>

</body>
</html>
