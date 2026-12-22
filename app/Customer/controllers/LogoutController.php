<?php
session_start();

session_unset();
session_destroy();

header("Location: ../views/Pages/CustomerLogin.php");
exit();
?>