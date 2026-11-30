<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Registration</title>
    <link rel="stylesheet" href="../Design/Staff_Registration.css">
    <script src="../JS/Staff_Registration.js" defer></scr</head>

<body>

    <a href="../../index.html" target="_top">
        <button type="button" id="back">Home</button>
    </a>

    <img src="../../design/images/logo.png" id="logo" alt="Logo">
    <br>
    <h1>Staff Registration</h1>

    <form id="staffForm" action="" method="post">       

        <fieldset>
            <legend> Staff Personal Information </legend>
            <table>
                <tr>
                    <td><label for="name"> Staff Name : </label></td>
                    <td>                
                        <input type="text" name="name" id="name" placeholder="Enter Staff Name">
                        <p id="NameError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="dob"> Date of Birth : </label></td>
                    <td>
                        <input type="date" name="dob" id="dob">
                        <p id="DobError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="male"> Gender : </label></td>
                    <td>
                        <input type="radio" name="gender" id="male" value="Male"> Male
                        <input type="radio" name="gender" id="female" value="Female"> Female
                        <p id="GenderError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="phone"> Phone : </label></td>
                    <td>
                        <input type="text" name="phone" id="phone" placeholder="Enter Phone Number">
                        <p id="PhoneError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="address"> Address : </label></td>
                    <td>
                        <textarea name="address" id="address" rows="4" placeholder="Enter Your Address"></textarea>
                        <p id="AddressError"></p>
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
                        <input type="text" name="department" id="department" placeholder="Enter Department">
                        <p id="DeptError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="designation"> Designation : </label></td>
                    <td>
                        <select name="designation" id="designation">
                            <option value="blank">Select Designation</option>
                            <option value="Receptionist">Receptionist</option>
                            <option value="Nurse">Nurse</option>
                            <option value="Guard">Guard</option>
                            <option value="Cleaner">Cleaner</option>
                            <option value="Technician">Technician</option>
                            <option value="Assistant">Assistant</option>
                            <option value="Pharmacist">Pharmacist</option>
                            <option value="Security Guard">Security Guard</option>
                        </select>
                        <p id="DesignationError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="morning"> Shift : </label></td>
                    <td>
                        <input type="checkbox" name="shift" id="morning" value="Morning"> Morning
                        <input type="checkbox" name="shift" id="afternoon" value="Afternoon"> Afternoon
                        <input type="checkbox" name="shift" id="evening" value="Evening"> Evening
                        <input type="checkbox" name="shift" id="night" value="Night"> Night
                        <p id="ShiftError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="salary"> Salary : </label></td>
                    <td>
                        <input type="number" name="salary" id="salary" placeholder="Enter Salary">
                        <p id="SalaryError"></p>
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
                        <input type="text" name="username" id="username" placeholder="Enter username">
                        <p id="UsernameError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="email"> Email : </label></td>
                    <td>
                        <input type="email" name="email" id="email" placeholder="Enter Your Email">
                        <p id="EmailError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="password"> Password : </label></td>
                    <td>
                        <input type="password" name="password" id="password" placeholder="Enter user password">
                        <p id="PasswordError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="confirmPassword"> Confirm Password : </label></td>
                    <td>
                        <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Enter password again">

                        <div class="show-password">
                            <input type="checkbox" id="showPassword">
                            <label for="showPassword"> Show Password </label>
                        </div>

                        <p id="ConfirmPasswordError"></p>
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

</body>

</html>