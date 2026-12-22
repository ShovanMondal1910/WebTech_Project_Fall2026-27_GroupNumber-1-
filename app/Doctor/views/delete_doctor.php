<?php
include __DIR__ . "/../controllers/delete_doctor_controller.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Doctor</title>
    <link rel="stylesheet" href="../views/css/doctor.css">
    <script src="../views/js/delete_doctor_validation.js?v=1" defer></script>
</head>

<body>
    <h1>Delete Doctor</h1>

    <?php if ($SuccessMessage !== ""): ?>
        <p class="ok" style="font-weight: bold;"><?php echo htmlspecialchars($SuccessMessage); ?></p>
    <?php endif; ?>

    <form id="deleteDoctorForm" action="" method="post" onsubmit="return collect_doctor_data()" novalidate>
        <fieldset>
            <legend>Delete Doctor by Phone Number</legend>
            <table>
                <tr>
                    <td><label for="searchPhone">Phone Number :</label></td>
                    <td>
                        <input type="text" name="searchPhone" id="searchPhone"
                            value="<?php echo htmlspecialchars($SearchPhone); ?>"
                            placeholder="Enter Phone Number (e.g., 017xxxxxxxx)">
                        <p id="SearchPhoneError" class="Errors"><?php echo htmlspecialchars($SearchPhoneError); ?></p>
                        <p id="SearchStatus"></p>
                    </td>
                    <td>
                        <input type="button" id="searchBtn" name="searchBtn" value="Search" onclick="search_doctor()">
                    </td>
                </tr>
            </table>
        </fieldset>
        <br>

        <div class="button-group">
            <input type="submit" id="submit" value="Delete Doctor">
            <input type="reset" id="reset" value="Reset" onclick="return reset_delete_form()">
        </div>
    </form>

    <div style="text-align: center; margin-top: 16px;">
        <a href="view_doctors.php">View All Doctors</a> |
        <a href="doctor_dashboard.php">Back to Dashboard</a>
    </div>

</body>

</html>
