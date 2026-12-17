<?php
include __DIR__ . "/../controllers/view_doctors_controller.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Doctors</title>
    <link rel="stylesheet" href="../views/css/doctor.css">
</head>

<body>
    <h1>All Doctors</h1>

    <form action="" method="get">
        <fieldset>
            <legend>Search Doctors</legend>
            <table>
                <tr>
                    <td><label for="search">Search :</label></td>
                    <td>
                        <input type="text" name="search" id="search"
                            value="<?php echo htmlspecialchars($Search); ?>"
                            placeholder="Search by name, phone, specialization, or license no">
                    </td>
                    <td>
                        <input type="submit" value="Search" style="width: 120px;">
                    </td>
                    <?php if ($Search !== ""): ?>
                        <td>
                            <a href="view_doctors.php">
                                <button type="button" class="action-btn">Show All</button>
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
            </table>
        </fieldset>
    </form>
    <br>

    <fieldset>
        <legend>Doctor List (<?php echo count($Doctors); ?>)</legend>
        <div class="table-wrapper">
            <table class="doctor-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>DOB</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>License No</th>
                        <th>Specialization</th>
                        <th>Degrees</th>
                        <th>Designation</th>
                        <th>Visiting Days</th>
                        <th>Visiting Hours</th>
                        <th>Fee (Tk)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($Doctors)): ?>
                        <tr>
                            <td colspan="14" style="text-align: center;">No doctors found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($Doctors as $doctor): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($doctor["doctorId"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["name"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["dob"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["gender"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["phone"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["email"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["address"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["licenseNo"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["specialization"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["degree"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["designation"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["visitingDays"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["visitingHours"]); ?></td>
                                <td><?php echo htmlspecialchars($doctor["consultationFee"]); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </fieldset>

    <div style="text-align: center; margin-top: 16px;">
        <a href="add_doctor.php">Add Doctor</a> |
        <a href="update_doctor.php">Update Doctor</a> |
        <a href="doctor_dashboard.php">Back to Dashboard</a>
    </div>

</body>

</html>
