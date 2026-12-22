<?php
require_once(__DIR__ . "/../Controllers/AdminUpdateController.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Admin Name</title>
    <link rel="stylesheet" href="design/common.css">
</head>
<body>
    <nav class="navbar" aria-label="Main navigation">
        <button type="button" class="nav-toggle" id="navToggle"
                aria-label="Toggle menu" aria-expanded="false" aria-controls="navLinks">☰</button>

        <ul class="nav-links" id="navLinks">
            <li><a href="adminlogin.php">Home</a></li>
            <li><a href="admin.php">Dashboard</a></li>
        </ul>
    </nav>
    <br>
    <img src="logo.png" id="logo" alt="Logo">

    <h1>Update Admin Name</h1>

    <?php if ($FormError != "") { ?>
        <p class="error"><?php echo $FormError; ?></p>
    <?php } ?>

    <form method="post" action="" novalidate>
        <input type="hidden" name="adminId" value="<?php echo $Id; ?>">
        <input type="hidden" name="token" value="<?php echo $_SESSION["token"]; ?>">

        <fieldset>
            <legend>Admin Information</legend>
            <table>
                <tr>
                    <td><label>Admin Id :</label></td>
                    <td><?php echo $Id; ?></td>
                </tr>

                <tr>
                    <td><label for="FullName">Name :</label></td>
                    <td>
                        <input type="text" name="FullName" id="FullName"
                               placeholder="Enter full name"
                               value="<?php echo htmlspecialchars($FullName); ?>">
                        <span class="error"><?php echo $FullNameError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <div class="button-group">
            <input type="submit" id="submit" value="Update Name">
            <input type="button" value="Cancel" onclick="location.href='admin.php'">
        </div>
    </form>
</body>
</html>