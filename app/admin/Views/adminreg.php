<?php
require_once(__DIR__ . "/../Controllers/AdminRegistrationController.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Admin</title>
     <link rel="stylesheet"href="design/common.css">
</head>
<body>
    <nav class="navbar" aria-label="Main navigation">
        <button type="button" class="nav-toggle" id="navToggle"
                aria-label="Toggle menu" aria-expanded="false" aria-controls="navLinks">☰</button>

        <ul class="nav-links" id="navLinks">
            <li><a href="../app/Views/index.html" target="_top">Home</a></li>
            <li><a href="adminlogin.php" target="_top">Login</a></li>
        </ul>
    </nav>
    <br>
    <img src="logo.png" id="logo" alt="Logo">

    <h1>Add New Admin</h1>
    <p>Fill in the details to register a new administrator.</p>

    <?php if ($Success != "") { ?>
        <p class="success"><?php echo $Success; ?></p>
    <?php } ?>

    <form method="post" action="" novalidate>
        <fieldset>
            <legend>Administrator Information</legend>
            <table>
                <tr>
                    <td><label for="FullName">Full Name :</label></td>
                    <td>
                        <input type="text" name="FullName" id="FullName"
                         placeholder="Enter Your Full Name"
                               value="<?php echo htmlspecialchars($FullName); ?>">
                        <span class="error"><?php echo $FullNameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="DOB">Date of Birth :</label></td>
                    <td>
                        <input type="date" name="DOB" id="DOB"
                               value="<?php echo htmlspecialchars($DOB); ?>">
                        <span class="error"><?php echo $DOBError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label>Gender :</label></td>
                    <td>
                        <input type="radio" name="gender" id="Male" value="Male"
                               <?php if ($Gender == "Male") echo "checked"; ?>>
                        <label for="Male">Male</label>

                        <input type="radio" name="gender" id="Female" value="Female"
                               <?php if ($Gender == "Female") echo "checked"; ?>>
                        <label for="Female">Female</label>

                        <input type="radio" name="gender" id="Other" value="Other"
                               <?php if ($Gender == "Other") echo "checked"; ?>>
                        <label for="Other">Other</label>
                        <br>
                        <span class="error"><?php echo $GenderError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="Phone">Phone :</label></td>
                    <td>
                        +88 <input type="tel" name="Phone" id="Phone"
                                   placeholder="01XXXXXXXXX"
                                   value="<?php echo htmlspecialchars($Phone); ?>">
                        <span class="error"><?php echo $PhoneError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="Address">Address :</label></td>
                    <td>
                        <textarea name="Address" id="Address" cols="20" rows="5"
                                  style="resize: none;"
                                  placeholder="Enter Your Address"><?php echo htmlspecialchars($Address); ?></textarea>
                        <span class="error"><?php echo $AddressError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="Designation">Designation :</label></td>
                    <td>
                        <select name="Designation" id="Designation">
                            <option value="">-- Select Designation --</option>
                            <option value="Super Admin" <?php if ($Designation == "Super Admin") echo "selected"; ?>>Super Admin</option>
                            <option value="Sales Admin" <?php if ($Designation == "Sales Admin") echo "selected"; ?>>Sales Admin</option>
                            <option value="Hr Admin" <?php if ($Designation == "Hr Admin") echo "selected"; ?>>Hr Admin</option>
                        </select>
                        <span class="error"><?php echo $DesignationError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label>Can Manage :</label></td>
                    <td>
                        <input type="checkbox" name="manage[]" id="mDoctors" value="Doctors"
                               <?php if (in_array("Doctors", $Manage)) echo "checked"; ?>>
                        <label for="mDoctors">Doctors</label>

                        <input type="checkbox" name="manage[]" id="mNurses" value="Nurses"
                               <?php if (in_array("Nurses", $Manage)) echo "checked"; ?>>
                        <label for="mNurses">Nurses</label>

                        <input type="checkbox" name="manage[]" id="mPatients" value="Patients"
                               <?php if (in_array("Patients", $Manage)) echo "checked"; ?>>
                        <label for="mPatients">Patients</label>

                        <input type="checkbox" name="manage[]" id="mReports" value="Reports"
                               <?php if (in_array("Reports", $Manage)) echo "checked"; ?>>
                        <label for="mReports">Reports</label>
                        <br>
                        <span class="error"><?php echo $ManageError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>
        <br>

        <fieldset>
            <legend>User Credentials</legend>
            <table>
                <tr>
                    <td><label for="username">User Name :</label></td>
                    <td>
                        <input type="text" name="username" id="username"
                               placeholder="Enter username"
                               value="<?php echo htmlspecialchars($UserName); ?>">
                        <span class="error"><?php echo $UserNameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="email">Email :</label></td>
                    <td>
                        <input type="email" name="email" id="email"
                               placeholder="Enter Your Email"
                               value="<?php echo htmlspecialchars($Email); ?>">
                        <span class="error"><?php echo $EmailError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="password">Password :</label></td>
                    <td>
                        <div class="password-box">
                            <input type="password" id="password" name="password"
                                   placeholder="Enter user password">
                            <button type="button" id="togglePassword" class="eye-btn"
                                    aria-label="Show password" title="Show password">👁</button>
                        </div>
                        <span class="error"><?php echo $PasswordError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <div class="button-group">
            <input type="submit" id="submit" value="Add Admin">
            <input type="reset" id="reset" value="Reset">
        </div>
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