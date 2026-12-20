
<?php
require_once(__DIR__ . "/../Controllers/AdminLoginController.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"href="design/common.css">
    <title>Admin Login</title>
</head>
<body>
    <nav class="navbar" aria-label="Main navigation">
        <button type="button" class="nav-toggle" id="navToggle"
                aria-label="Toggle menu" aria-expanded="false" aria-controls="navLinks">☰</button>

        <ul class="nav-links" id="navLinks">
            <li><a href="../app/Views/index.html" target="_top">Home</a></li>
            <li><a href="adminlogin.php" target="_top">Login</a></li>        </ul>
    </nav>

    <h1>Admin Login</h1>

    <form id="loginForm" method="post" action="" novalidate>
        <fieldset>
            <legend>Admin Login Information</legend>

            <table>
                <tr>
                    <td><label for="username">User Name :</label></td>
                    <td>
                        <input type="text" name="username" id="username"
                               placeholder="Enter admin username"
                               value="<?php echo htmlspecialchars($UserName); ?>">
                        <span class="error"><?php echo $UserNameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="password">Password :</label></td>
                    <td>
                        <div class="password-box">
                            <input type="password" name="password" id="password"
                                   placeholder="Enter admin password">
                            <button type="button" id="togglePassword" class="eye-btn"
                                    aria-label="Show password" title="Show password">👁</button>
                        </div>
                        <span class="error"><?php echo $PasswordError; ?></span>
                    </td>
                </tr>
                                <tr>
                    <td></td>
                    <td>
                        <input type="checkbox" name="remember" id="remember"
                        <?php if ($Remember) echo "checked"; ?>>
                        <label for="remember">Remember Me</label>
                    </td>
                </tr>
            </table>
            </table>

            <span class="error"><?php echo $LoginError; ?></span>
        </fieldset>

        <div class="button-group">
            <input type="submit" id="submit" value="Login">
        </div>
        <p style="text-align: center; margin-top: 15px;">
            No account? <a href="adminreg.php">Register here</a>
        </p>
    </form>

    <script>
        var toggleBtn = document.getElementById("togglePassword");
        var passInput = document.getElementById("password");

        toggleBtn.onclick = function () {
            if (passInput.type == "password") {
                passInput.type = "text";
            } else {
                passInput.type = "password";
            }
        };
    </script>
</body>
</html>

