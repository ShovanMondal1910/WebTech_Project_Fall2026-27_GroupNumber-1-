<?php
$Page = "login";
include __DIR__ . "/../../Controllers/Staff_loginControl.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login</title>
    <link rel="stylesheet" href="../Design/StaffDesign.css">
</head>

<body class="staff-login">

    <a href="../../../index.php" target="_top">
        <button type="button" id="back">Home</button>
    </a>

    <img src="../images/logo.png" id="logo" alt="Logo">
    <br>
    <h1 id="pageTitle"><?php echo $ShowForgotForm ? "Forgot Password" : "Staff Login"; ?></h1>

    <form id="loginForm" action="" method="post" style="<?php echo $ShowForgotForm ? 'display:none;' : ''; ?>">

        <fieldset>
            <legend> Login Information </legend>
            <table>
                <tr>
                    <td><label for="username"> User Name : </label></td>
                    <td>
                        <input type="text" name="username" id="username" placeholder="Enter username" value="<?php echo htmlspecialchars($UserName); ?>">
                        <p id="UsernameError"><?php echo $UserNameError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="password"> Password : </label></td>
                    <td>
                        <input type="password" name="password" id="password" placeholder="Enter password">
                        <p id="PasswordError"><?php echo $PasswordError; ?></p>
                    </td>
                </tr>
            </table>
            <p>
                <input type="checkbox" name="remember" id="remember" <?php if($Remember) echo "checked"; ?>> Remember Me
                &nbsp;|&nbsp;
                <a href="#" onclick="toggleForgotForm(true); return false;">Forgot Password?</a>
            </p>
            <p id="LoginError"><?php echo $LoginError; ?></p>
        </fieldset>
        <br>

        <div class="button-group">
            <input type="submit" id="login" value="Login">
        </div>

    </form>

    <form id="forgotPasswordForm" action="" method="post" style="<?php echo $ShowForgotForm ? '' : 'display:none;'; ?>">
        <input type="hidden" name="action" value="forgot_password">
        <fieldset>
            <legend> Reset Password </legend>
            <table>
                <tr>
                    <td><label for="forgot_username"> User Name : </label></td>
                    <td>
                        <input type="text" name="forgot_username" id="forgot_username" placeholder="Enter username" value="<?php echo htmlspecialchars($ForgotUserName); ?>">
                        <p id="ForgotUsernameError"><?php echo $ForgotUserNameError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="forgot_email"> Email : </label></td>
                    <td>
                        <input type="email" name="forgot_email" id="forgot_email" placeholder="Enter registered email" value="<?php echo htmlspecialchars($ForgotEmail); ?>">
                        <p id="ForgotEmailError"><?php echo $ForgotEmailError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="new_password"> New Password : </label></td>
                    <td>
                        <input type="password" name="new_password" id="new_password" placeholder="Enter new password">
                        <p id="NewPasswordError"><?php echo $NewPasswordError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="confirm_password"> Confirm Password : </label></td>
                    <td>
                        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm new password">
                        <p id="ConfirmPasswordError"><?php echo $ConfirmPasswordError; ?></p>
                    </td>
                </tr>
            </table>
            <p id="ForgotFormError"><?php echo $ForgotFormError; ?></p>
            <?php if ($ForgotSuccessMessage !== ""): ?>
                <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($ForgotSuccessMessage); ?></p>
            <?php endif; ?>
        </fieldset>
        <br>

        <div class="button-group">
            <input type="submit" id="resetBtn" value="Reset Password">
        </div>

        <p style="text-align: center; margin-top: 10px;">
            <a href="#" onclick="toggleForgotForm(false); return false;">Back to Login</a>
        </p>
    </form>

    <div class="register-text">
        New user? <a href="Staff_Registration.php">Register here</a>
    </div>

    <script>
        function toggleForgotForm(showForgot) {
            document.getElementById("loginForm").style.display = showForgot ? "none" : "block";
            document.getElementById("forgotPasswordForm").style.display = showForgot ? "block" : "none";
            document.getElementById("pageTitle").textContent = showForgot ? "Forgot Password" : "Staff Login";
        }
    </script>

</body>

</html>