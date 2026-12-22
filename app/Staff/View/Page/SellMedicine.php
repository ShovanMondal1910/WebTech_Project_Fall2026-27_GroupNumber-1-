<?php
require_once __DIR__ . "/../../Controllers/Sell medicineControl.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell Medicine</title>
    <link rel="stylesheet" href="../Design/StaffDesign.css">
    <script src="../JS/SellMedicine.js" defer></script>
</head>

<body class="staff-sell">

<div class="topnav">
    <a href="Staff_Welcome.php">Staff Panel</a>
    <a href="ViewAllStaffs.php">View All Staffs</a>
    <a href="UpdateStaff.php">Update Staff</a>
    <a href="Delete_Staff.php">Delete Staff</a>
    <a href="SellMedicine.php" class="active">Sell Medicine</a>
</div>

    <img src="../images/logo.png" id="logo" alt="Logo">
    <br>
    <h1>Sell Medicine</h1>

    <form id="sellForm" action="" method="post">

        <fieldset>
            <legend> Medicine Information </legend>
            <table>
                <tr>
                    <td><label for="medicine"> Medicine : </label></td>
                    <td>
                        <select name="medicine" id="medicine">
                            <option value="blank">Select Medicine</option>
                            <?php foreach ($medicines as $m) { ?>
                                <option value="<?php echo (int) $m["id"]; ?>"
                                        data-price="<?php echo htmlspecialchars($m["price"]); ?>"
                                        data-stock="<?php echo (int) $m["stock"]; ?>">
                                    <?php echo htmlspecialchars($m["name"]); ?>
                                </option>
                            <?php } ?>
                        </select>
                        <p id="MedicineError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="price"> Price (Tk) : </label></td>
                    <td>
                        <input type="text" name="price" id="price" placeholder="Select a medicine first" readonly>
                    </td>
                </tr>
                <tr>
                    <td><label for="stock"> Available Stock : </label></td>
                    <td>
                        <input type="text" name="stock" id="stock" placeholder="Select a medicine first" readonly>
                    </td>
                </tr>
            </table>
        </fieldset>
        <br>

        <fieldset>
            <legend> Bill Information </legend>
            <table>
                <tr>
                    <td><label for="quantity"> Quantity : </label></td>
                    <td>
                        <input type="number" name="quantity" id="quantity" placeholder="Enter Quantity">
                        <p id="QuantityError"></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="total"> Total (Tk) : </label></td>
                    <td>
                        <input type="text" name="total" id="total" placeholder="Click Count Total" readonly>
                    </td>
                </tr>
            </table>
            <p id="BillMessage" class="<?php echo isset($_GET["sold"]) ? "success" : ""; ?>">
                <?php echo htmlspecialchars($sellMessage); ?>
            </p>
        </fieldset>
        <br>

        <div class="button-group">
            <input type="button" id="countTotal" value="Count Total">
            <input type="submit" id="submit" value="Print Bill">
            <input type="reset" id="reset" value="Reset">
        </div>

    </form>

    <br>
    <h2>Recent Sales</h2>
    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Medicine</th>
                <th>Price (Tk)</th>
                <th>Quantity</th>
                <th>Total (Tk)</th>
                <th>Sold At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($sales)) { ?>
                <tr>
                    <td colspan="7">No sales records found.</td>
                </tr>
            <?php } else { ?>
                <?php foreach ($sales as $sale) { ?>
                    <tr>
                        <td><?php echo (int) $sale["id"]; ?></td>
                        <td><?php echo htmlspecialchars($sale["medicine_name"]); ?></td>
                        <td><?php echo htmlspecialchars($sale["price"]); ?></td>
                        <td><?php echo (int) $sale["quantity"]; ?></td>
                        <td><?php echo htmlspecialchars($sale["total_price"]); ?></td>
                        <td><?php echo htmlspecialchars($sale["sold_at"]); ?></td>
                        <td>
                            <form method="post" style="display:inline;" onsubmit="return confirm('Delete this sale record?');">
                                <input type="hidden" name="delete_sale_id" value="<?php echo (int) $sale["id"]; ?>">
                                <input type="submit" class="deleteBtn" value="Delete">
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </tbody>
    </table>

</body>

</html>