<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/UpdateStaff.css">
    <script src="../JS/UpdateStaff.js" defer></script>
    <title>Update Staff</title>
</head>

<body>
<div class="topnav">
    <a href="Staff_Welcome.php">Staff Panel</a>
    <a href="ViewAllStaffs.php">View All Staffs</a>
    <a href="UpdateStaff.php" class="active">Update Staff</a>
    <a href="SellMedicine.php">Sell Medicine</a>
</div>
    <img src="../../design/images/logo.png" id="logo" alt="Logo">
    <br>
    <h1>Update Staff</h1>

    <form id="searchForm" action="" method="post">
        <fieldset>
            <legend> Search Staff </legend>
            <table>
                <tr>
                    <td><label for="search"> Staff ID / Name : </label></td>
                    <td>
                        <input type="text" name="search" id="search" placeholder="Enter Staff ID or Staff Name">
                        <p id="SearchError"></p>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" id="searchBtn" value="Search"></td>
                </tr>
            </table>
        </fieldset>
    </form>
    <br>

    <form id="updateForm" action="" method="post">
        <fieldset>
            <legend> Staff Personal Information </legend>
            <table>
                <tr>
                    <td><label for="stuffId"> Staff ID : </label></td>
                    <td>
                        <input type="text" name="stuffId" id="stuffId" placeholder="Search a staff first" readonly>
                        <p id="StuffIdError"></p>
                    </td>
                </tr>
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

        <div class="button-group">
            <input type="submit" id="submit" value="Update Staff">
            <input type="reset" id="reset" value="Reset">
        </div>
    </form>
</body>
</html>