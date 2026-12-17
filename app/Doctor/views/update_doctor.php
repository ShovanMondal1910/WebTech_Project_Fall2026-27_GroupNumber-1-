<?php
include __DIR__ . "/../controllers/update_doctor_controller.php";
$VisitingDays = (isset($VisitingDays) && is_array($VisitingDays)) ? $VisitingDays : [];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Doctor</title>
    <link rel="stylesheet" href="../views/css/doctor.css">
    <script src="../views/js/update_doctor_validation.js?v=2" defer></script>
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
            <legend>Doctor Personal Information</legend>
            <table>
                <tr>
                    <td><label for="doctorName">Doctor Name :</label></td>
                    <td>
                        <input type="text" name="doctorName" id="doctorName"
                            value="<?php echo htmlspecialchars($DoctorName); ?>"
                            placeholder="Enter Doctor Full Name">
                        <p id="DoctorNameError" class="Errors"><?php echo htmlspecialchars($DoctorNameError); ?></p>
                    </td>
                </tr>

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
                    <td><label for="address">Address :</label></td>
                    <td>
                        <textarea name="address" id="address" rows="4"
                            placeholder="Enter Chamber or Residential Address"><?php echo htmlspecialchars($Address); ?></textarea>
                        <p id="AddressError" class="Errors"><?php echo htmlspecialchars($AddressError); ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>
        <br>

        <fieldset>
            <legend>Professional Details</legend>
            <table>
                <tr>
                    <td><label for="qualification">Degrees :</label></td>
                    <td>
                        <input type="text" name="qualification" id="qualification"
                            value="<?php echo htmlspecialchars($Qualification); ?>"
                            placeholder="e.g., MBBS, FCPS, MD, MS">
                        <p id="QualificationError" class="Errors"><?php echo htmlspecialchars($QualificationError); ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="designation">Designation :</label></td>
                    <td>
                        <select name="designation" id="designation">
                            <option value="">Select Designation</option>
                            <option value="Medical Officer" <?php echo ($Designation === "Medical Officer") ? "selected" : ""; ?>>Medical Officer</option>
                            <option value="Resident Physician" <?php echo ($Designation === "Resident Physician") ? "selected" : ""; ?>>Resident Physician</option>
                            <option value="Consultant" <?php echo ($Designation === "Consultant") ? "selected" : ""; ?>>Consultant</option>
                            <option value="Senior Consultant" <?php echo ($Designation === "Senior Consultant") ? "selected" : ""; ?>>Senior Consultant</option>
                            <option value="Assistant Professor" <?php echo ($Designation === "Assistant Professor") ? "selected" : ""; ?>>Assistant Professor</option>
                            <option value="Associate Professor" <?php echo ($Designation === "Associate Professor") ? "selected" : ""; ?>>Associate Professor</option>
                            <option value="Professor" <?php echo ($Designation === "Professor") ? "selected" : ""; ?>>Professor</option>
                        </select>
                        <p id="DesignationError" class="Errors"><?php echo htmlspecialchars($DesignationError); ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label>Visiting Days :</label></td>
                    <td>
                        <input type="checkbox" name="visitingDays[]" id="sat" value="Saturday" <?php echo in_array("Saturday", $VisitingDays) ? "checked" : ""; ?>> Sat
                        <input type="checkbox" name="visitingDays[]" id="sun" value="Sunday" <?php echo in_array("Sunday", $VisitingDays) ? "checked" : ""; ?>> Sun
                        <input type="checkbox" name="visitingDays[]" id="mon" value="Monday" <?php echo in_array("Monday", $VisitingDays) ? "checked" : ""; ?>> Mon
                        <input type="checkbox" name="visitingDays[]" id="tue" value="Tuesday" <?php echo in_array("Tuesday", $VisitingDays) ? "checked" : ""; ?>> Tue
                        <input type="checkbox" name="visitingDays[]" id="wed" value="Wednesday" <?php echo in_array("Wednesday", $VisitingDays) ? "checked" : ""; ?>> Wed
                        <input type="checkbox" name="visitingDays[]" id="thu" value="Thursday" <?php echo in_array("Thursday", $VisitingDays) ? "checked" : ""; ?>> Thu
                        <input type="checkbox" name="visitingDays[]" id="fri" value="Friday" <?php echo in_array("Friday", $VisitingDays) ? "checked" : ""; ?>> Fri
                        <p id="VisitingDaysError" class="Errors"><?php echo htmlspecialchars($VisitingDaysError); ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="visitingHours">Visiting Hours :</label></td>
                    <td>
                        <input type="text" name="visitingHours" id="visitingHours"
                            value="<?php echo htmlspecialchars($VisitingHours); ?>"
                            placeholder="e.g., 05:00 PM - 09:00 PM">
                        <p id="VisitingHoursError" class="Errors"><?php echo htmlspecialchars($VisitingHoursError); ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="consultationFee">Consultation Fee (Tk):</label></td>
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
