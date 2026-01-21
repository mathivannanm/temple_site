<?php
session_start();

// Always destroy old session so user must login again
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <!-- Login Form -->
    <div class="glass-box" id="loginBox">
        <h2>Login</h2>
        <form action="php/login.php" method="POST" id="loginForm" onsubmit="return validateLoginForm()">
            <input type="text" name="user_or_phone" id="user_or_phone" placeholder="Username or Phone Number" required>
            <div class="password-wrapper">
    <input type="password" name="password" id="password" placeholder="Password" required>
    <span class="toggle-password" onclick="togglePassword('password', this)">👁️</span>
</div>


            <div class="options">
                <label><input type="checkbox" name="remember"> Remember me</label>
                <a href="#" id="showForgot">Forgot Password?</a>
            </div>

            <button type="submit">Login</button>

            <p style="text-align:center; margin-top:15px;">
                Don't have an account? 
                <a href="#" id="showRegister">Register</a>
            </p>
        </form>
    </div>

    <!-- Popup Register Form -->
    <div class="glass-box" id="registerBox" style="display:none;">
        <h2>Register</h2>
        <form action="php/register.php" method="POST" id="registerForm" onsubmit="return validateRegisterForm()">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone Number" required maxlength="10">
            <!-- Password -->
            <div class="password-wrapper">
                <input type="password" name="password" id="regPassword" placeholder="Password" required>
                <span class="toggle-password" onclick="togglePassword('regPassword', this)">👁️</span>
            </div>

            <!-- Confirm Password -->
            <div class="password-wrapper">
                <input type="password" name="confirm_password" id="regConfirmPassword" placeholder="Confirm Password" required>
                <span class="toggle-password" onclick="togglePassword('regConfirmPassword', this)">👁️</span>
            </div>

            <button type="submit">Register</button>
            <p style="text-align:center; margin-top:10px;">
                Already have an account? 
                <a href="#" id="backToLogin">Login</a>
            </p>
        </form>
    </div>

    <!-- Forgot Password Popup -->
<div class="glass-box" id="forgotBox" style="display:none;">
    <h2>Forgot Password</h2>

    <!-- STEP 1 -->
    <form id="verifyForm">
        <input type="text" id="fp_phone" placeholder="Phone Number" maxlength="10" required>
        <input type="email" id="fp_email" placeholder="Email" required>

        <button type="submit">Verify</button>
        <p id="fpMsg" class="error-msg"></p>

        <p style="text-align:center;margin-top:10px;">
            <a href="#" id="backToLoginFromForgot">Back to Login</a>
        </p>
    </form>

    <!-- STEP 2 -->
    <form id="resetForm" style="display:none;">
        <div class="password-wrapper">
            <input type="password" id="newPassword" placeholder="New Password" required>
            <span class="toggle-password" onclick="togglePassword('newPassword', this)">👁️</span>
        </div>

        <div class="password-wrapper">
            <input type="password" id="confirmPassword" placeholder="Confirm Password" required>
            <span class="toggle-password" onclick="togglePassword('confirmPassword', this)">👁️</span>
        </div>

        <button type="submit">Update Password</button>
        <p id="resetMsg" class="error-msg"></p>
    </form>
</div>


</div>

<script src="js/validation.js"></script>
<script src="js/main.js"></script>
</body>
</html>
