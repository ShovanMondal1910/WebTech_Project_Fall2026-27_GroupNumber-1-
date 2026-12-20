<?php
require_once __DIR__ . "/authcheck.php";
require_once __DIR__ . "/../Model/Staff_Model.php";

$db = new Database();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["delete_id"])) {
        $deleteId = (int) $_POST["delete_id"];
        if ($deleteId > 0) {
            $db->deleteStaff($deleteId);
        }
    }
    header("Location: Delete_Staff.php"); // Post / Redirect / Get
    exit;
}

$staffList = $db->getAllStaff();
?>
