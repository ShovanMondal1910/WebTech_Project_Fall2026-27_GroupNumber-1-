<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pharmacy Management System</title>
        <link rel="stylesheet" href="assets/cs/style.css">
        <script src="JS/Index.js"></script>
    </head>

    <body>
        <!-- System Logo -->
        <img src="assets/photos/logo.png" id="logo" alt="Pharmacy Management System Logo">

        <div class="header">
            <h1>Pharmacy Management System</h1>
            <p>Choose a user type to open its registration form</p>
        </div>

        <!-- Four users: Admin, Doctor, Stuff, Customer -->
        <div class="user-grid">

            <div class="user-card admin">
                <h2>Admin</h2>
                <p>Manages doctors, staff, customers, and system records.</p>
                <a href="admin/Views/adminlogin.php">
                    <button type="button" class="user-btn" onclick="goToRegistration('admin')">Admin Registration</button>
                </a>
            </div>

            <div class="user-card doctor">
                <h2>Doctor</h2>
                <p>Registers with specialization, schedule, and qualifications.</p>
                <a href="Doctor/views/login.php">
                    <button type="button" class="user-btn" onclick="goToRegistration('doctor')">Doctor Registration</button>
                </a>
            </div>

            <div class="user-card staff">
                <h2>Staff</h2>
                <p>Registers with department, role, shift, and qualifications.</p>
                <a href="Staff\View\Page\Staff_Login.php">
                    <button type="button" class="user-btn" onclick="goToRegistration('staff')">Staff Registration</button>
                </a>
            </div>

            <div class="user-card customer">
                <h2>Customer</h2>
                <p>Registers with personal details, contact, and medical profile.</p>
                <a href="Customer/views/Pages/CustomerLogin.php">
                    <button type="button" class="user-btn" onclick="goToRegistration('customer')">Customer Registration</button>
                </a>
            </div>

        </div>

        <div class="footer">
            <h5>Pharmacy Management System &bull; Group 1</h5>
        </div>
    </body>
</html>
