<?php
require_once __DIR__ . "/authcheck.php";
require_once __DIR__ . "/../Model/Staff_Model.php";

$db = new Database();
$sellMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["delete_sale_id"])) {
        $saleId = (int) $_POST["delete_sale_id"];
        if ($saleId > 0) {
            $db->deleteSale($saleId);
        }
        header("Location: SellMedicine.php");
        exit;
    }

    $medicineId = (int) ($_POST["medicine"] ?? 0);
    $quantity   = (int) ($_POST["quantity"] ?? 0);
    $staffId    = (int) ($_SESSION["stuff_id"] ?? 0);

    if ($medicineId > 0 && $quantity > 0) {
        if ($db->sellMedicine($medicineId, $quantity, $staffId)) {
            header("Location: SellMedicine.php?sold=1");
            exit;
        } else {
            $sellMessage = "Insufficient stock or invalid medicine.";
        }
    } else {
        $sellMessage = "Please select a medicine and enter a valid quantity.";
    }
}

if (isset($_GET["sold"])) {
    $sellMessage = "Bill printed and stock updated successfully.";
}

$medicines = $db->getAllMedicines();
$sales     = $db->getAllSales();
?>
