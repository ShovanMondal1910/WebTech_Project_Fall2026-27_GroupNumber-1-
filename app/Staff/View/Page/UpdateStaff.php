<?php
require_once __DIR__ . "/../../Controllers/Staff_updateControl.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/StaffDesign.css">
    <script src="../JS/UpdateStaff.js" defer></script>
    <title>Update Staff</title>
</head>

<body class="staff-update">
<div class="topnav">
    <a href="Staff_Welcome.php">Staff Panel</a>
    <a href="ViewAllStaffs.php">View All Staffs</a>
    <a href="UpdateStaff.php" class="active">Update Staff</a>
    <a href="Delete_Staff.php">Delete Staff</a>
    <a href="SellMedicine.php">Sell Medicine</a>
</div>
<img src="../images/logo.png" id="logo" alt="Logo">
<br>
<h1>Update Staff</h1>

<?php if ($message !== "") { ?>
    <p style="color: red;"><?php echo htmlspecialchars($message); ?></p>
<?php } ?>

<form id="searchForm" action="UpdateStaff.php" method="get">
    <fieldset>
        <legend> Search Staff </legend>
        <table>
            <tr>
                <td><label for="search"> Staff ID / Name : </label></td>
                <td>
                    <input type="text" name="search" id="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Enter Staff ID or Staff Name">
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

<form id="updateForm" action="UpdateStaff.php" method="post">
    <input type="hidden" name="update_staff" value="1">
    <fieldset>
        <legend> Staff Personal Information </legend>
        <table>
            <tr>
                <td><label for="stuffId"> Staff ID : </label></td>
                <td>
                    <input type="text" name="stuffId" id="stuffId" value="<?php echo $staff ? htmlspecialchars($staff["stuffId"]) : ""; ?>" placeholder="Search a staff first" readonly>
                    <p id="StuffIdError"></p>
                </td>
            </tr>
            <tr>
                <td><label for="name"> Staff Name : </label></td>
                <td>
                    <input type="text" name="name" id="name" value="<?php echo $staff ? htmlspecialchars($staff["name"]) : ""; ?>" placeholder="Enter Staff Name">
                    <p id="NameError"></p>
                </td>
            </tr>
            <tr>
                <td><label for="phone"> Phone : </label></td>
                <td>
                    <input type="text" name="phone" id="phone" value="<?php echo $staff ? htmlspecialchars($staff["phone"]) : ""; ?>" placeholder="Enter Phone Number">
                    <p id="PhoneError"></p>
                </td>
            </tr>
            <tr>
                <td><label for="morning"> Shift : </label></td>
                <td>
                    <input type="checkbox" name="shift[]" id="morning" value="Morning" <?php echo in_array("Morning", $selectedShifts) ? "checked" : ""; ?>> Morning
                    <input type="checkbox" name="shift[]" id="afternoon" value="Afternoon" <?php echo in_array("Afternoon", $selectedShifts) ? "checked" : ""; ?>> Afternoon
                    <input type="checkbox" name="shift[]" id="evening" value="Evening" <?php echo in_array("Evening", $selectedShifts) ? "checked" : ""; ?>> Evening
                    <input type="checkbox" name="shift[]" id="night" value="Night" <?php echo in_array("Night", $selectedShifts) ? "checked" : ""; ?>> Night
                    <p id="ShiftError"></p>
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
