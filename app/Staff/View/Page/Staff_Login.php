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
    <h1>Staff Login</h1>

    <form id="loginForm" action="" method="post">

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
            </p>
            <p id="LoginError"><?php echo $LoginError; ?></p>
        </fieldset>
        <br>

        <div class="button-group">
            <input type="submit" id="login" value="Login">
        </div>

    </form>

    <div class="register-text">
        New user? <a href="Staff_Registration.php">Register here</a>
    </div>

</body>

</html>