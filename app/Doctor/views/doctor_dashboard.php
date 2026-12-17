<?php
include __DIR__ . "/../controllers/auth_check.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Operations</title>
    <link rel="stylesheet" href="../views/css/doctor.css">
</head>

<body>
    <img src="../views/assets/logo.png" id="logo" alt="Doctor Logo">

    <h1>Doctor Management</h1>

    <fieldset>
        <legend>Doctor Operations</legend>
        <div class="action-container">

            <div class="action-card">
                <h3>Add Doctor</h3>
                <p>Register a new doctor with specialization, qualification, visiting hours, and fee details.</p>
                <a href="add_doctor.php">
                    <button type="button" class="action-btn">Add Doctor</button>
                </a>
            </div>

            <div class="action-card">
                <h3>Update Doctor</h3>
                <p>Search, view, and modify profile details, contact information, chamber, or schedule for doctors.</p>
                <a href="update_doctor.php">
                    <button type="button" class="action-btn">Update Doctor</button>
                </a>
            </div>

            <div class="action-card">
                <h3>View Doctors</h3>
                <p>Browse, search, and view all doctors with their details.</p>
                <a href="view_doctors.php">
                    <button type="button" class="action-btn">View Doctors</button>
                </a>
            </div>

            <div class="action-card">
                <h3>View Appointments</h3>
                <p>Browse upcoming and past appointments, check patient details, and mark visits as completed or cancelled.</p>
                <a href="view_appointments.php">
                    <button type="button" class="action-btn">View Appointments</button>
                </a>
            </div>
        </div>
    </fieldset>

    <div style="text-align: center; margin-top: 20px;">
        <a href="../controllers/logout.php">Logout</a>
    </div>
</body>

</html>
