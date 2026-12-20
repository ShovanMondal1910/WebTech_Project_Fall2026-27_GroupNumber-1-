<?php
require_once __DIR__ . "/authcheck.php";
require_once __DIR__ . "/../Model/Staff_Model.php";

$db = new Database();
$message = "";
$staff = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_staff"])) {
    $staffId     = (int) ($_POST["stuffId"] ?? 0);
    $name        = trim($_POST["name"] ?? "");
    $dob         = trim($_POST["dob"] ?? "");
    $gender      = trim($_POST["gender"] ?? "");
    $phone       = trim($_POST["phone"] ?? "");
    $department  = trim($_POST["department"] ?? "");
    $designation = trim($_POST["designation"] ?? "");
    $shiftValues = $_POST["shift"] ?? [];
    $shift       = is_array($shiftValues) ? implode(", ", $shiftValues) : trim($shiftValues);
    $salary      = (float) ($_POST["salary"] ?? 0);
    $email       = trim($_POST["email"] ?? "");

    if ($staffId > 0 && $name !== "" && $phone !== "" && $email !== "" && $department !== "" && $designation !== "" && $designation !== "blank") {
        if ($db->updateStaff($staffId, $name, $dob, $gender, $phone, $department, $designation, $shift, $salary, $email)) {
            header("Location: ViewAllStaffs.php"); // Post / Redirect / Get
            exit;
        } else {
            $message = "Failed to update staff record.";
        }
    } else {
        $message = "Please fill in all required fields.";
    }
    $staff = $db->getStaffById($staffId);
}

$search = "";
if (isset($_GET["edit"])) {
    $editId = (int) $_GET["edit"];
    $staff = $db->getStaffById($editId);
    if (!$staff) {
        $message = "Staff not found.";
    }
} elseif (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
    if ($search !== "") {
        if (ctype_digit($search)) {
            $staff = $db->getStaffById((int) $search);
        } else {
            $results = $db->searchStaff($search);
            $staff = !empty($results) ? $results[0] : null;
        }
        if (!$staff) {
            $message = "No staff found matching your search.";
        }
    }
}

$selectedShifts = [];
if ($staff && !empty($staff["shift"])) {
    $selectedShifts = array_map("trim", explode(",", $staff["shift"]));
}
?>
