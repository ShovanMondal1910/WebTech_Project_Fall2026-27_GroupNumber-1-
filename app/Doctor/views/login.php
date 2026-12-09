<?php
include __DIR__ . "/../controllers/login_controller.php";
?>
<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../views/css/doctor.css">
    <title>Login</title>
    <script src="../views/js/login.js?v=3" defer></script>
</head>

<body>
    <h1>Login</h1>
    <?php if ($FlashMessage !== ""): ?>
        <p style="text-align: center; color: green; font-weight: bold;"><?php echo htmlspecialchars($FlashMessage); ?></p>
    <?php endif; ?>
    <form id="loginForm" action="" method="post" onsubmit="return validateLogin()" novalidate>
        <fieldset>
            <legend>User Login</legend>
            <table>
                <tr>
                    <td><label for="username">Username:</label></td>
                    <td>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($Username); ?>" placeholder="Enter your username">
                        <p id="UsernameError" class="Errors"><?php echo htmlspecialchars($UsernameError); ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="password">Password:</label></td>
                    <td>
                        <input type="password" id="password" name="password" placeholder="Enter your password">
                        <p id="PasswordError" class="Errors"><?php echo htmlspecialchars($PasswordError); ?></p>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="checkbox" name="remember" id="remember" <?php echo $Remember ? "checked" : ""; ?>>
                        <label for="remember">Remember Me</label>
                    </td>
                </tr>
                <tr>
                    <td><a href="forget_password.php">Forgot password?</a></td>
                </tr>
            </table>
        </fieldset>
        <br>
        <div class="button-group">
            <input type="submit" id="submit" value="Login">
            <input type="reset" id="reset" value="Reset" onclick="return resetLoginForm()">
        </div>
        <br>
        <div style="text-align: center;">
            <span>New Here? <a href="add_doctor.php">Create an Account</a></span>
        </div>
    </form>
</body>
</html>
