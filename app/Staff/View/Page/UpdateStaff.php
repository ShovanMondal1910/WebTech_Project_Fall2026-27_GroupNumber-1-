<?php
require_once __DIR__ . "/../../Model/Staff_Model.php";

$db = new Database();
$message = "";
$staff = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_staff"])) {
    $staffId     = (int) ($_POST["stuffId"] ?? 0);
    $name        = trim($_POST["name"] ?? "");
    $dob         = trim($_POST["dob"] ?? "");
    $gender      = trim($_POST["gender"] ?? "");
    $phone       = trim($_POST["phone"] ?? "");
    $department  = trim($_POST["department"] ?? "");
    $designation = trim($_POST["designation"] ?? "");
    $shiftValues = $_POST["shift"] ?? [];
    $shift       = is_array($shiftValues) ? implode(", ", $shiftValues) : trim($shiftValues);
    $salary      = (float) ($_POST["salary"] ?? 0);
    $email       = trim($_POST["email"] ?? "");

    if ($staffId > 0 && $name !== "" && $phone !== "" && $email !== "" && $department !== "" && $designation !== "" && $designation !== "blank") {
        if ($db->updateStaff($staffId, $name, $dob, $gender, $phone, $department, $designation, $shift, $salary, $email)) {
            header("Location: ViewAllStaffs.php"); // Post / Redirect / Get
            exit;
        } else {
            $message = "Failed to update staff record.";
        }
    } else {
        $message = "Please fill in all required fields.";
    }
    $staff = $db->getStaffById($staffId);
}

$search = "";
if (isset($_GET["edit"])) {
    $editId = (int) $_GET["edit"];
    $staff = $db->getStaffById($editId);
    if (!$staff) {
        $message = "Staff not found.";
    }
} elseif (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
    if ($search !== "") {
        if (ctype_digit($search)) {
            $staff = $db->getStaffById((int) $search);
        } else {
            $results = $db->searchStaff($search);
            $staff = !empty($results) ? $results[0] : null;
        }
        if (!$staff) {
            $message = "No staff found matching your search.";
        }
    }
}

$selectedShifts = [];
if ($staff && !empty($staff["shift"])) {
    $selectedShifts = array_map("trim", explode(",", $staff["shift"]));
}
?>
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
                <td><label for="email"> Email : </label></td>
                <td>
                    <input type="email" name="email" id="email" value="<?php echo $staff ? htmlspecialchars($staff["email"]) : ""; ?>" placeholder="Enter Email">
                    <p id="EmailError"></p>
                </td>
            </tr>
            <tr>
                <td><label for="dob"> Date of Birth : </label></td>
                <td>
                    <input type="date" name="dob" id="dob" value="<?php echo $staff ? htmlspecialchars($staff["dob"]) : ""; ?>">
                    <p id="DobError"></p>
                </td>
            </tr>
            <tr>
                <td><label for="male"> Gender : </label></td>
                <td>
                    <input type="radio" name="gender" id="male" value="Male" <?php echo ($staff && $staff["gender"] === "Male") ? "checked" : ""; ?>> Male
                    <input type="radio" name="gender" id="female" value="Female" <?php echo ($staff && $staff["gender"] === "Female") ? "checked" : ""; ?>> Female
                    <p id="GenderError"></p>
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
                <td><label for="department"> Department : </label></td>
                <td>
                    <input type="text" name="department" id="department" value="<?php echo $staff ? htmlspecialchars($staff["department"]) : ""; ?>" placeholder="Enter Department">
                    <p id="DeptError"></p>
                </td>
            </tr>
            <tr>
                <td><label for="designation"> Designation : </label></td>
                <td>
                    <?php $curDesig = $staff ? $staff["designation"] : ""; ?>
                    <select name="designation" id="designation">
                        <option value="blank">Select Designation</option>
                        <option value="Receptionist" <?php echo $curDesig === "Receptionist" ? "selected" : ""; ?>>Receptionist</option>
                        <option value="Nurse" <?php echo $curDesig === "Nurse" ? "selected" : ""; ?>>Nurse</option>
                        <option value="Guard" <?php echo $curDesig === "Guard" ? "selected" : ""; ?>>Guard</option>
                        <option value="Cleaner" <?php echo $curDesig === "Cleaner" ? "selected" : ""; ?>>Cleaner</option>
                        <option value="Technician" <?php echo $curDesig === "Technician" ? "selected" : ""; ?>>Technician</option>
                        <option value="Assistant" <?php echo $curDesig === "Assistant" ? "selected" : ""; ?>>Assistant</option>
                        <option value="Pharmacist" <?php echo $curDesig === "Pharmacist" ? "selected" : ""; ?>>Pharmacist</option>
                        <option value="Security Guard" <?php echo $curDesig === "Security Guard" ? "selected" : ""; ?>>Security Guard</option>
                    </select>
                    <p id="DesignationError"></p>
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
            <tr>
                <td><label for="salary"> Salary : </label></td>
                <td>
                    <input type="number" step="0.01" name="salary" id="salary" value="<?php echo $staff ? htmlspecialchars($staff["salary"]) : ""; ?>" placeholder="Enter Salary">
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
