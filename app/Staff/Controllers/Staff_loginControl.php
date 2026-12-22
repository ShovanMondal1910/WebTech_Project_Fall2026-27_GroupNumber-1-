<?php
require_once __DIR__ . "/../Model/Staff_Model.php";

session_start();

function validateUserName($UserName)
{
    if($UserName == "")
        {
            return "Username Is Required";
        }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "Username Must be 4-20 characters (letters, numbers, underscore)";
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Password Is Required";
        }
    if(strlen($Password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}
if(($Page ?? "") == "login")
    {
        $UserName = "";
        $Password = "";
        $UserNameError = "";
        $PasswordError = "";
        $LoginError = "";
        $Remember = false;

        $ShowForgotForm = false;
        $ForgotUserName = "";
        $ForgotEmail = "";
        $ForgotUserNameError = "";
        $ForgotEmailError = "";
        $NewPasswordError = "";
        $ConfirmPasswordError = "";
        $ForgotFormError = "";
        $ForgotSuccessMessage = "";

        if(isset($_COOKIE["remember_user"]))
            {
                $UserName = $_COOKIE["remember_user"];
                $Remember = true;
            }

        if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
            {
                if(($_POST["action"] ?? "") === "forgot_password")
                    {
                        $ShowForgotForm = true;
                        $ForgotUserName = trim($_POST["forgot_username"] ?? "");
                        $ForgotEmail = trim($_POST["forgot_email"] ?? "");
                        $NewPassword = $_POST["new_password"] ?? "";
                        $ConfirmPassword = $_POST["confirm_password"] ?? "";

                        $ForgotUserNameError = validateUserName($ForgotUserName);

                        if($ForgotEmail === "")
                            {
                                $ForgotEmailError = "Email Is Required";
                            }
                        elseif(!filter_var($ForgotEmail, FILTER_VALIDATE_EMAIL))
                            {
                                $ForgotEmailError = "Invalid Email Format";
                            }

                        $NewPasswordError = validatePassword($NewPassword);

                        if($ConfirmPassword === "")
                            {
                                $ConfirmPasswordError = "Please confirm your password";
                            }
                        elseif($NewPassword !== $ConfirmPassword)
                            {
                                $ConfirmPasswordError = "Passwords do not match";
                            }

                        if($ForgotUserNameError === "" && $ForgotEmailError === "" && $NewPasswordError === "" && $ConfirmPasswordError === "")
                            {
                                $db = new Database();
                                if($db->resetStaffPassword($ForgotUserName, $ForgotEmail, $NewPassword))
                                    {
                                        $ForgotSuccessMessage = "Password reset successful! You can now login with your new password.";
                                        $ForgotUserName = "";
                                        $ForgotEmail = "";
                                    }
                                else
                                    {
                                        $ForgotFormError = "No staff account found with that username and email";
                                    }
                            }
                    }
                else
                    {
                $UserName = trim($_POST["username"] ?? "");
                $Password = $_POST["password"] ?? "";
                $Remember = isset($_POST["remember"]);

                $UserNameError = validateUserName($UserName);
                $PasswordError = validatePassword($Password);

                if($UserNameError == "" && $PasswordError == "")
                    {
                        $db = new Database();

                        $User = $db->loginUser($UserName, $Password);

                        if($User)
                            {
                                $Staff = $db->getStaff($User["id"]);

                                if($Staff)
                                    {
                                        session_regenerate_id(true);
                                        $_SESSION["staff_logged_in"] = true;
                                        $_SESSION["user_id"] = $User["id"];
                                        $_SESSION["stuff_id"] = $Staff["stuffId"];
                                        $_SESSION["username"] = $User["username"];
                                        $_SESSION["name"] = $User["name"];

                                        if($Remember)
                                            {
                                                setcookie("remember_user", $UserName, time() + 86400, "/");
                                            }
                                        else
                                            {
                                                setcookie("remember_user", "", time() - 86400, "/");
                                            }

                                        header("Location: Staff_Welcome.php");
                                        exit();
                                    }
                                else
                                    {
                                        $LoginError = "You are not a staff member";
                                    }
                            }
                        else
                            {
                                $LoginError = "Invalid Username or Password";
                            }
                    }
                    }
            }
    }
?>