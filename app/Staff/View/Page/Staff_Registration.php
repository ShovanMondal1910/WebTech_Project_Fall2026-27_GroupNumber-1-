<?php
$Page = "register";
include __DIR__ . "/../../Controllers/Staff_regControl.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Registration</title>
    <link rel="stylesheet" href="../Design/StaffDesign.css">
    <script src="../JS/checkUser.js"></script>
</head>

<body class="staff-register">

    <a href="../../../index.php" target="_top">
        <button type="button" id="back">Home</button>
    </a>

    <img src="../images/logo.png" id="logo" alt="Logo">
    <br>
    <h1>Staff Registration</h1>

    <form id="staffForm" action="" method="post">

        <fieldset>
            <legend> Staff Personal Information </legend>
            <table>
                <tr>
                    <td><label for="name"> Staff Name : </label></td>
                    <td>
                        <input type="text" name="name" id="name" placeholder="Enter Staff Name" onkeyup="checkName()" value="<?php echo htmlspecialchars($Name); ?>">
                        <span id="nameresponse"></span>
                        <p id="NameError"><?php echo $NameError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="dob"> Date of Birth : </label></td>
                    <td>
                        <input type="date" name="dob" id="dob" value="<?php echo htmlspecialchars($Dob); ?>">
                        <p id="DobError"><?php echo $DobError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="male"> Gender : </label></td>
                    <td>
                        <input type="radio" name="gender" id="male" value="Male" <?php if($Gender == "Male") echo "checked"; ?>> Male
                        <input type="radio" name="gender" id="female" value="Female" <?php if($Gender == "Female") echo "checked"; ?>> Female
                        <p id="GenderError"><?php echo $GenderError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="phone"> Phone : </label></td>
                    <td>
                        <input type="text" name="phone" id="phone" placeholder="Enter Phone Number" value="<?php echo htmlspecialchars($Phone); ?>">
                        <p id="PhoneError"><?php echo $PhoneError; ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>
        <br>

        <fieldset>
            <legend> Staff Job Information </legend>
            <table>
                <tr>
                    <td><label for="department"> Department : </label></td>
                    <td>
                        <input type="text" name="department" id="department" placeholder="Enter Department" value="<?php echo htmlspecialchars($Department); ?>">
                        <p id="DeptError"><?php echo $DepartmentError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="designation"> Designation : </label></td>
                    <td>
                        <select name="designation" id="designation">
                            <option value="blank">Select Designation</option>
                            <option value="Receptionist" <?php if($Designation == "Receptionist") echo "selected"; ?>>Receptionist</option>
                            <option value="Nurse" <?php if($Designation == "Nurse") echo "selected"; ?>>Nurse</option>
                            <option value="Guard" <?php if($Designation == "Guard") echo "selected"; ?>>Guard</option>
                            <option value="Cleaner" <?php if($Designation == "Cleaner") echo "selected"; ?>>Cleaner</option>
                            <option value="Technician" <?php if($Designation == "Technician") echo "selected"; ?>>Technician</option>
                            <option value="Assistant" <?php if($Designation == "Assistant") echo "selected"; ?>>Assistant</option>
                            <option value="Pharmacist" <?php if($Designation == "Pharmacist") echo "selected"; ?>>Pharmacist</option>
                            <option value="Security Guard" <?php if($Designation == "Security Guard") echo "selected"; ?>>Security Guard</option>
                        </select>
                        <p id="DesignationError"><?php echo $DesignationError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="morning"> Shift : </label></td>
                    <td>
                        <input type="checkbox" name="shift[]" id="morning" value="Morning" <?php if(in_array("Morning", $Shift)) echo "checked"; ?>> Morning
                        <input type="checkbox" name="shift[]" id="afternoon" value="Afternoon" <?php if(in_array("Afternoon", $Shift)) echo "checked"; ?>> Afternoon
                        <input type="checkbox" name="shift[]" id="evening" value="Evening" <?php if(in_array("Evening", $Shift)) echo "checked"; ?>> Evening
                        <input type="checkbox" name="shift[]" id="night" value="Night" <?php if(in_array("Night", $Shift)) echo "checked"; ?>> Night
                        <p id="ShiftError"><?php echo $ShiftError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="salary"> Salary : </label></td>
                    <td>
                        <input type="number" name="salary" id="salary" placeholder="Enter Salary" onwheel="this.blur()" value="<?php echo htmlspecialchars($Salary); ?>">
                        <p id="SalaryError"><?php echo $SalaryError; ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>
        <br>

        <fieldset>
            <legend> User Credentials </legend>
            <table>
                <tr>
                    <td><label for="username"> User Name : </label></td>
                    <td>
                        <input type="text" name="username" id="username" placeholder="Enter username" onkeyup="checkUser()" value="<?php echo htmlspecialchars($UserName); ?>">
                        <span id="userresponse"></span>
                        <p id="UsernameError"><?php echo $UserNameError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="email"> Email : </label></td>
                    <td>
                        <input type="email" name="email" id="email" placeholder="Enter Your Email" onkeyup="checkEmail()" value="<?php echo htmlspecialchars($Email); ?>">
                        <span id="emailresponse"></span>
                        <p id="EmailError"><?php echo $EmailError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="password"> Password : </label></td>
                    <td>
                        <input type="password" name="password" id="password" placeholder="Enter user password">
                        <p id="PasswordError"><?php echo $PasswordError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="confirmPassword"> Confirm Password : </label></td>
                    <td>
                        <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Enter password again">
                        <p id="ConfirmPasswordError"><?php echo $ConfirmPasswordError; ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>
        <br>

        <div class="button-group">
            <input type="submit" id="submit" value="Create Staff">
            <input type="reset" id="reset" value="Reset">
        </div>

    </form>

    <div class="register-text">
        Already have an account? <a href="Staff_Login.php">Login</a>
    </div>

</body>

</html>