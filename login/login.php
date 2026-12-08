<?php include "../control/login_control.php"; ?>
 
<!DOCTYPE html>
<html>
<head>
<title>Smart Parking Management System</title>
<link rel="stylesheet" href="css/style.css">
</head>
 
<body>
 
    <fieldset class="navigation">
<nav>
<a href="../Homepage/Homepage.php">Home</a>
<a href="login.php" class="active">Login</a>
<a href="../Customer_Registration/Customer_Registration.php">Register</a>
</nav>
</fieldset>
 
    <header id="header">
<h1>Smart Parking Management System</h1>
<p>Find Your Parking Space</p>
</header>
 
    <form id="login-form" action="" method="post" novalidate>
 
        <fieldset id="login-box">
 
            <h3>Login To Your Account</h3>
 
            <fieldset id="login-info">
 
                <legend>Login Information</legend>
 
                <h4>User Category</h4>
 
                <select id="category" name="category"
                    class="<?php echo !empty($categoryError) ? 'input-error' : ''; ?>">
 
                    <option value="">Select Category</option>
 
                    <option value="customer"
<?php if($category == "customer") echo "selected"; ?>>
                        Customer Registration
</option>
 
                    <option value="admin"
<?php if($category == "admin") echo "selected"; ?>>
                        Admin
</option>
 
                    <option value="parking_owner"
<?php if($category == "parking_owner") echo "selected"; ?>>
                        Parking Owner
</option>
 
                </select>
 
                <span class="error"><?php echo $categoryError; ?></span>
 
                <table>
 
                    <tr>
<td><h4>Email Address</h4></td>
</tr>
 
                    <tr>
<td>
<input type="email" id="email" name="email"
                                value="<?php echo htmlspecialchars($email); ?>"
                                class="<?php echo !empty($emailError) ? 'input-error' : ''; ?>">
</td>
</tr>
 
                    <tr>
<td>
<span class="error"><?php echo $emailError; ?></span>
</td>
</tr>
 
                    <tr>
<td><h4>Password</h4></td>
</tr>
 
                    <tr>
<td>
<input type="password" id="password" name="password"
                                class="<?php echo !empty($passwordError) ? 'input-error' : ''; ?>">
</td>
</tr>
 
                    <tr>
<td>
<span class="error"><?php echo $passwordError; ?></span>
</td>
</tr>
 
                    <tr>
<td>
<input type="checkbox" name="remember" value="yes">
                            Remember me
</td>
</tr>
 
                </table>
 
                <div class="button-area">
<input type="submit" name="login" id="login-btn" value="Login">
<input type="reset" id="clear-btn" value="Clear">
</div>
 
                <p class="links">
<a href="forgotpassword.html">Forgot Password?</a>
</p>
 
                <p class="signup">
                    Don't have an account?
<a href="../Customer_Registration/Customer_Registration.php">Sign Up</a>
</p>
 
                <p class="success">
<?php echo $loginSuccess; ?>
</p>
 
            </fieldset>
 
        </fieldset>
 
    </form>
 
    <footer id="footer">
<p>Smart Parking Management System</p>
<p>Park Smarter. Live Better.</p>
</footer>
 
</body>
</html>