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
    <a href="SellMedicine.php">Sell Medicine</a>
</div>

   <img src="../../design/images/logo.png" id="logo" alt="Logo">
    <br>

    <h1>All Staffs Information</h1>

    <form id="searchForm" action="" method="post">
        <fieldset>
            <legend> Search Staff </legend>
            <table>
                <tr>
                    <td><label for="search"> Search Staff : </label></td>
                    <td>
                        <input type="text" name="search" id="search" placeholder="Search by Staff ID / Employee Code / Name">
                        <p id="SearchError"></p>
                    </td>
                    <td><input type="submit" id="searchBtn" value="Search"></td>
                </tr>
            </table>
        </fieldset>
    </form>
    <br>

    <table id="staffTable" border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Staff ID</th>
                <th>Employee Code</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Shift</th>
                <th>Joining Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

            <tr>
                <td>1</td>
                <td>STF-0001</td>
                <td>Rahim Uddin</td>
                <td>01700000000</td>
                <td>Pharmacy</td>
                <td>Pharmacist</td>
                <td>Morning</td>
                <td>2026-01-10</td>
                <td>Active</td>
                <td>
                    <a href="UpdateStaff.php">Edit</a>
                    <a href="#" class="deleteLink">Delete</a>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>STF-0002</td>
                <td>Karim Hossain</td>
                <td>01800000000</td>
                <td>Sales</td>
                <td>Sales Assistant</td>
                <td>Evening</td>
                <td>2026-03-15</td>
                <td>Active</td>
                <td>
                    <a href="UpdateStaff.php">Edit</a>
                    <a href="#" class="deleteLink">Delete</a>
                </td>
            </tr>
            <tr>
                <td>3</td>
                <td>STF-0003</td>
                <td>Nusrat Jahan</td>
                <td>01900000000</td>
                <td>Inventory</td>
                <td>Inventory Assistant</td>
                <td>Morning</td>
                <td>2026-05-20</td>
                <td>On Leave</td>
                <td>
                    <a href="UpdateStaff.php">Edit</a>
                    <a href="#" class="deleteLink">Delete</a>
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>