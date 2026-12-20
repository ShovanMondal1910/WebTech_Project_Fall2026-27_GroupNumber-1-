<?php
require_once __DIR__ . "/authcheck.php";
require_once __DIR__ . "/../Model/Staff_Model.php";

$db = new Database();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $deleteId = (int) $_POST["delete_id"];
    if ($deleteId > 0) {
        $db->deleteStaff($deleteId);
    }
    header("Location: ViewAllStaffs.php"); // Post / Redirect / Get
    exit;
}

$search = trim($_GET["search"] ?? "");
if ($search !== "") {
    $staffList = $db->searchStaff($search);
} else {
    $staffList = $db->getAllStaff();
}
?>
