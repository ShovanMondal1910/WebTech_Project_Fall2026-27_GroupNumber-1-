<?php
require_once __DIR__ . "/../../Model/Staff_Model.php";

$db = new Database();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $deleteId = (int) $_POST["delete_id"];
    if ($deleteId > 0) {
        $db->deleteStaff($deleteId);
    }
    header("Location: ViewAllStaffs.php"); // Post / Redirect / Get
    exit;
}

$search = trim($_GET["search"] ?? "");
if ($search !== "") {
    $staffList = $db->searchStaff($search);
} else {
    $staffList = $db->getAllStaff();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/viewallstaffs.css">
    <script src="../JS/ViewAllStaffs.js" defer></script>
    <title>View All Staffs</title>
</head>

<body>
<div class="topnav">
    <a href="Staff_Welcome.php">Staff Panel</a>
    <a href="ViewAllStaffs.php" class="active">View All Staffs</a>
    <a href="UpdateStaff.php">Update Staff</a>
    <a href="Delete_Staff.php">Delete Staff</a>
    <a href="SellMedicine.php">Sell Medicine</a>
</div>

<img src="../images/logo.png" id="logo" alt="Logo">
<br>

<h1>All Staffs Information</h1>

<form id="searchForm" action="ViewAllStaffs.php" method="get">
    <fieldset>
        <legend> Search Staff </legend>
        <table>
            <tr>
                <td><label for="search"> Search Staff : </label></td>
                <td>
                    <input type="text" name="search" id="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by Staff ID / Username / Name">
                    <p id="SearchError"></p>
                </td>
                <td>
                    <input type="submit" id="searchBtn" value="Search">
                    <?php if ($search !== "") { ?>
                        <a href="ViewAllStaffs.php">Reset</a>
                    <?php } ?>
                </td>
            </tr>
        </table>
    </fieldset>
</form>
<br>

<table id="staffTable" border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Staff ID</th>
            <th>Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Shift</th>
            <th>Salary</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($staffList)) { ?>
            <tr>
                <td colspan="10">No staff records found.</td>
            </tr>
        <?php } else { ?>
            <?php foreach ($staffList as $s) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($s["stuffId"]); ?></td>
                    <td><?php echo htmlspecialchars($s["name"]); ?></td>
                    <td><?php echo htmlspecialchars($s["username"]); ?></td>
                    <td><?php echo htmlspecialchars($s["email"]); ?></td>
                    <td><?php echo htmlspecialchars($s["phone"]); ?></td>
                    <td><?php echo htmlspecialchars($s["department"]); ?></td>
                    <td><?php echo htmlspecialchars($s["designation"]); ?></td>
                    <td><?php echo htmlspecialchars($s["shift"]); ?></td>
                    <td><?php echo htmlspecialchars($s["salary"]); ?></td>
                    <td>
                        <a href="UpdateStaff.php?edit=<?php echo (int) $s["stuffId"]; ?>">Edit</a>
                        <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this staff?');">
                            <input type="hidden" name="delete_id" value="<?php echo (int) $s["stuffId"]; ?>">
                            <input type="submit" value="Delete">
                        </form>
                    </td>
                </tr>
            <?php } ?>
        <?php } ?>
    </tbody>
</table>
</body>
</html>
