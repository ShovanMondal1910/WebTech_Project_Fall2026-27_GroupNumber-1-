<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/db.php";

$SearchPhone    = "";
$SuccessMessage = "";
$GeneralError   = "";
$Doctor         = null;

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["searchDoctor"]))
{
    $SearchPhone = trim($_POST["phone"] ?? "");
    $db          = new Database();
    $doctor      = $db->getDoctorByPhone($SearchPhone);

    if (!$doctor)
    {
        echo "<span class='Errors'>No doctor found with this phone number.</span>";
        exit();
    }

    echo "<span class='ok'>Doctor found: " . htmlspecialchars($doctor["name"]) . " (" . htmlspecialchars($doctor["email"]) . ")</span>";
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST")
{
    $SearchPhone = trim($_POST["searchPhone"] ?? "");
    $db          = new Database();
    $Doctor      = $db->getDoctorByPhone($SearchPhone);

    if (!$Doctor)
    {
        $GeneralError = "No doctor found with this phone number.";
    }
    else if ($db->deleteDoctorByPhone($SearchPhone))
    {
        $SuccessMessage = "Doctor deleted successfully.";
        $SearchPhone    = "";
        $Doctor         = null;
    }
    else
    {
        $GeneralError = "Failed to delete doctor.";
    }
}
?>
