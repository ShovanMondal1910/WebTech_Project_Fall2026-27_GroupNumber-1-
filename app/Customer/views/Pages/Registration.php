<?php
include "../controllers/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <script src=""></script>
        <title>Registration</title>
        <link rel="stylesheet"href="../css/CustomerStyle.css">
</head>
<body>
    <h1>Registartion Page</h1>

    <form method="post"action="">
        <label for="Name">Name</label>
        <input type="text" id="Name" value="<?php echo htmlspecialchars($Name); ?>">
        <span class="error">
            <?php echo $NameError; ?>
        </span>
        
