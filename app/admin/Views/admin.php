<?php
ini_set("display_errors", 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../Controllers/AdminDashbordController.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
    <h1> Admin Dashboard </h1>

    <?php if ($Message != "") { ?>
        <p class="<?php echo $MessageClass; ?>"><?php echo htmlspecialchars($Message); ?></p>
    <?php } ?>

    <form method="get" action="">
        <fieldset>
            <legend>Search Admin</legend>
            <div>
                <label for="search" class="searchAdmin">Search Admin</label>
                <input type="text" name="search" id="search" placeholder="Search By Name/Id"
                    value="<?php echo htmlspecialchars($Keyword); ?>">
                <div class="button-group">
                    <input type="submit" id="submit" value="Search Admin">
                </div>
            </div>
        </fieldset>
    </form>

    <fieldset>
        <?php if ($Keyword != "") { ?>
            <p>Showing <?php echo count($Admins); ?> result(s) for "<?php echo htmlspecialchars($Keyword); ?>"</p>
        <?php } ?>

        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Admin Id</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($Admins) == 0) { ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">No admin found</td>
                    </tr>
                <?php } ?>

                <?php foreach ($Admins as $Row) { ?>
                    <tr>
                        <td><?php echo (int)$Row["adminId"]; ?></td>
                        <td><?php echo htmlspecialchars($Row["name"]); ?></td>
                        <td><?php echo htmlspecialchars($Row["designation"]); ?></td>
                        <td><?php echo htmlspecialchars($Row["status"]); ?></td>
                        <td>
                            <a class="action-link" href="updateadmin.php?id=<?php echo (int)$Row["adminId"]; ?>">Edit</a>

                            <?php if ($Row["adminId"] == $_SESSION["admin_id"]) { ?>
                                (You)
                            <?php } else { ?>
                                <form method="post" action="../Controllers/AdminDleteController.php"
                                      style="display:inline;"
                                      onsubmit="return confirm('Delete this admin permanently?');">
                                    <input type="hidden" name="adminId" value="<?php echo (int)$Row["adminId"]; ?>">
                                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION["token"]); ?>">
                                    <button type="submit" class="action-btn">Delete</button>
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </fieldset>

    <div class="button-group">
        <input type="button" value="Reset" onclick="location.href='admin.php'">
    </div>
    <br>
</body>
</html>