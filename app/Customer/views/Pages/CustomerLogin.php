<?php
include "../../controllers/LoginController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/customerStyle.css"> 
        <link rel="stylesheet" href="../Design/CustomerLogin.css"> 
        <title> Customer Registration Form </title>
        <script src="../js/CustomerLoginValidation.js"></script>
    </head>
    <body>
        <img src="../../../admin/Views/logo.png" id="logo" alt="Logo"> 
        <br>

        <h1>Login </h1>
        <form method="post" action="">
            <fieldset>
                 <legend> Customer Personal Information </legend>
               <table>
                <tr>
                    <td> <label for="username"> Username :  </label> </td>
                    <td> <input type="text" name="username" id="username" for="username" placeholder="Enter your username"value="<?php echo htmlspecialchars($UserName); ?>"> 

                    <span class="error">
                        <?php echo $UserNameError; ?>
                    </span>

                    <p id="usernameError" class="Errors"></p>
                </td>
                </tr>

                <tr>
                    <td> <label for="password"> Password :  </label> </td>
                    <td> <input type="password" name="password" id="password" for="password" placeholder="Enter your password">
                    
                    <span class="error">
                        <?php echo $PasswordError ?>
                    </span>

                    <p id="passwordError" class="Errors"></p>
                    </td>
                </tr>
                </table>

                <br>
                <input type="checkbox" name="remember" id="remember"
                value="1"
                <?php if(isset($Remember) && $Remember) echo "checked"; ?>>

                <label for="remember">Remember Me</label>

                </fieldset>
                <br>

                <label for="signup"> Create new account </label>
                <label for ="signup"><a href="AddCustomer.php">Sign Up</a></label>
                <br>
                <label for="forgotPassword">Forgot Password? </a></label>
                <label for ="resetPassword"><a href="CustomerResetPassword.html">Reset Password</a></label>
                
                <div class="button-group">
                <input type="submit" id="submit" value="Login"><a href="Home.html"></a>
               
                
            </div>

            <p class="error">
                <?php echo $Message; ?>
            </p>
        </form>
    </body>
    </html>