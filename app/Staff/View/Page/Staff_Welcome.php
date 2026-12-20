<?php
require_once __DIR__ . "/../../Controllers/WelcomeControl.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Welcome</title>
    <link rel="stylesheet" href="../Design/Staff_Welcome.css">
    <script src="../JS/Staff_Welcome.js" defer></script>
</head>

<body>

    <img src="../../design/images/logo.png" id="logo" alt="Logo">
    <br>
    <h1>Welcome to Staff Panel</h1>
    <h2 id="greeting"></h2>

    <div class="staff-grid">

          <div class="staff-card">
              <h3>Sell Medicine</h3>
              <p>Sell medicine and print bill</p>
              <a href="SellMedicine.php">
                  <button type="button" class="card-btn">Open</button>
              </a>
          </div>

        <div class="staff-card">
            <h3>Staff Registration</h3>
            <p>Add a new staff</p>
            <a href="Staff_Registration.php">
                <button type="button" class="card-btn">Open</button>
            </a>
        </div>

        <div class="staff-card">
            <h3>View All Staffs</h3>
            <p>See and search all staffs</p>
            <a href="ViewAllStaffs.php">
                <button type="button" class="card-btn">Open</button>
            </a>
        </div>

        <div class="staff-card">
            <h3>Update Staff</h3>
            <p>Edit staff information</p>
            <a href="UpdateStaff.php">
                <button type="button" class="card-btn">Open</button>
            </a>
        </div>

    </div>
    
    <div class="bottom-buttons">
        <a href="../../index.php" target="_top">
            <button type="button" id="home">Back to Home</button>
        </a>
        <a href="../../Controllers/logout.php">
            <button type="button" id="logout">Logout</button>
        </a>
    </div>

</body>

</html>