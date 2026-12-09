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
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}

// ---------------- LOGIN ----------------
if(($Page ?? "") == "login")
    {
        $UserName = "";
        $Password = "";
        $UserNameError = "";
        $PasswordError = "";
        $LoginError = "";
        $Remember = false;

        if(isset($_COOKIE["remember_user"]))
            {
                $UserName = $_COOKIE["remember_user"];
                $Remember = true;
            }

        if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
            {
                $UserName = trim($_POST["username"] ?? "");
                $Password = $_POST["password"] ?? "";
                $Remember = isset($_POST["remember"]);

                $UserNameError = validateUserName($UserName);
                $PasswordError = validatePassword($Password);

                if($UserNameError == "" && $PasswordError == "")
                    {
                        $db = new Database();

                        // 1) users table e username + password milche kina
                        $User = $db->loginUser($UserName, $Password);

                        if($User)
                            {
                                // 2) user ta staff kina (stuff table e row ache kina)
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

// ---------------- REGISTRATION ----------------
// Staff_Registration.php e $Page = "registration"; dile ekhane
// if(($Page ?? "") == "registration") { ... } block likhte hobe
?>