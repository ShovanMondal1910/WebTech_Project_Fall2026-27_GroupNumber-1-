<?php
include __DIR__ . "/../controllers/update_doctor_controller.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Doctor</title>
    <link rel="stylesheet" href="../views/css/doctor.css">
    <script src="../views/js/update_doctor_validation.js?v=4" defer></script>
</head>

<body>
    <h1>Update Doctor</h1>

    <?php if ($SuccessMessage !== ""): ?>
        <p class="ok" style="font-weight: bold;"><?php echo htmlspecialchars($SuccessMessage); ?></p>
    <?php endif; ?>
    <?php if ($GeneralError !== ""): ?>
        <p class="Errors" style="font-weight: bold;"><?php echo htmlspecialchars($GeneralError); ?></p>
    <?php endif; ?>

    <form id="doctorForm" action="" method="post" onsubmit="return collect_doctor_data()" novalidate>
        <fieldset>
            <legend>Search Doctor</legend>
            <table>
                <tr>
                    <td><label for="searchPhone">Phone Number :</label></td>
                    <td>
                        <input type="text" name="searchPhone" id="searchPhone"
                            value="<?php echo htmlspecialchars($SearchPhone); ?>"
                            placeholder="Enter Phone Number (e.g., 017xxxxxxxx)">
                        <p id="SearchPhoneError" class="Errors"><?php echo htmlspecialchars($SearchPhoneError); ?></p>
                        <p id="SearchStatus" class="ok"></p>
                    </td>
                    <td>
                        <input type="button" id="searchBtn" name="searchBtn" value="Search" onclick="search_doctor()">
                    </td>
                </tr>
            </table>
        </fieldset>
        <br>

        <fieldset>
            <legend>Update Information</legend>
            <table>
                <tr>
                    <td><label for="phone">Phone :</label></td>
                    <td>
                        <input type="text" name="phone" id="phone"
                            value="<?php echo htmlspecialchars($Phone); ?>"
                            placeholder="Enter Contact Number (e.g., 017xxxxxxxx)">
                        <p id="PhoneError" class="Errors"><?php echo htmlspecialchars($PhoneError); ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="email">Email Address :</label></td>
                    <td>
                        <input type="email" name="email" id="email"
                            value="<?php echo htmlspecialchars($Email); ?>"
                            placeholder="Enter Email Address">
                        <p id="EmailError" class="Errors"><?php echo htmlspecialchars($EmailError); ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="consultationFee">Consultation Fee (Tk) :</label></td>
                    <td>
                        <input type="number" name="consultationFee" id="consultationFee"
                            value="<?php echo htmlspecialchars($ConsultationFee); ?>"
                            placeholder="Enter Consultation Fee (e.g., 800)" min="0">
                        <p id="FeeError" class="Errors"><?php echo htmlspecialchars($FeeError); ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>
        <br>

        <div class="button-group">
            <input type="submit" id="submit" value="Update Doctor">
            <input type="reset" id="reset" value="Reset" onclick="return reset_update_form()">
        </div>

    </form>

    <div style="text-align: center; margin-top: 16px;">
        <a href="doctor_dashboard.php">Back to Dashboard</a>
    </div>

</body>

</html>
