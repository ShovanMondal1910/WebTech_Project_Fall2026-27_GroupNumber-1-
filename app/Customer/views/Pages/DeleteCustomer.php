
<?php
include __DIR__ . "/../../controllers/DeleteCustomerController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Customer</title>

    <link rel="stylesheet" href="../Design/UpdateCustomer.css">
    <script src="../js/DeleteCustomerValidation.js" defer></script>
</head>

<body>

    <h1>Delete Customer</h1>

    <?php if ($SuccessMessage !== ""): ?>
        <p class="ok" style="font-weight: bold;">
            <?php echo htmlspecialchars($SuccessMessage); ?>
        </p>
    <?php endif; ?>

    <form id="customerForm" action="" method="post"
        onsubmit="return confirm_delete_customer()" novalidate>

        <fieldset>
            <legend>Search Customer</legend>

            <table>
                <tr>
                    <td>
                        <label for="username">Username :</label>
                    </td>

                    <td>
                        <input type="text"
                            name="username"
                            id="username"
                            value=""
                            placeholder="Enter Customer Username">

                        <p id="UsernameError" class="Errors">
                            <?php echo htmlspecialchars($UsernameError); ?>
                        </p>

                        <p id="SearchStatus" class="ok"></p>
                    </td>

                    <td>
                        <input type="button"
                            id="searchBtn"
                            name="searchBtn"
                            value="Search"
                            onclick="search_customer()">
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Customer Information</legend>

            <table>
                <tr>
                    <td>
                        <label for="customerName">Customer Name :</label>
                    </td>
                    <td>
                        <input type="text"
                            id="customerName"
                            value=""
                            readonly>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="phone">Phone :</label>
                    </td>
                    <td>
                        <input type="text"
                            id="phone"
                            value=""
                            readonly>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="email">Email Address :</label>
                    </td>
                    <td>
                        <input type="email"
                            id="email"
                            value=""
                            readonly>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="address">Address :</label>
                    </td>
                    <td>
                        <textarea id="address" readonly></textarea>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <div class="button-group">
            <input type="hidden" name="customerId" id="customerId" value="">

            <input type="submit"
                id="deleteBtn"
                value="Delete Customer"
                disabled>

            <input type="reset"
                id="reset"
                value="Reset"
                onclick="return reset_delete_form()">
        </div>

    </form>

    <div style="text-align: center; margin-top: 16px;">
        <a href="CustomerDashboard.php">Back to Dashboard</a>
    </div>

</body>
</html>
