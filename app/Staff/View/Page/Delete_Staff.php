<?php
require_once __DIR__ . "/../../Controllers/Staff_deleteControl.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/StaffDesign.css">
    <title>Delete Staff</title>
</head>

<body class="staff-delete">
<div class="topnav">
    <a href="Staff_Welcome.php">Staff Panel</a>
    <a href="ViewAllStaffs.php">View All Staffs</a>
    <a href="UpdateStaff.php">Update Staff</a>
    <a href="Delete_Staff.php" class="active">Delete Staff</a>
    <a href="SellMedicine.php">Sell Medicine</a>
</div>

<img src="../images/logo.png" id="logo" alt="Logo">
<br>

<h1>Delete Staff</h1>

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
                        <form method="post" onsubmit="return confirm('Are you sure you want to delete this staff?');">
                            <input type="hidden" name="delete_id" value="<?php echo (int) $s["stuffId"]; ?>">
                            <input type="submit" class="deleteBtn" value="Delete">
                        </form>
                    </td>
                </tr>
            <?php } ?>
        <?php } ?>
    </tbody>
</table>
</body>
</html>
