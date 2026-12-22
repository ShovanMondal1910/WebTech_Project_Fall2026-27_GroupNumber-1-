
<?php
include __DIR__ . "/../../controllers/UpdateCustomerController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Customer</title>

    <link rel="stylesheet" href="../Design/UpdateCustomer.css">
    <script src="../js/UpdateValidation.js" defer></script>
</head>

<body>

    <h1>Update Customer</h1>

    <?php if ($SuccessMessage !== ""): ?>
        <p class="ok" style="font-weight: bold;">
            <?php echo htmlspecialchars($SuccessMessage); ?>
        </p>
    <?php endif; ?>

    <form id="customerForm" action="" method="post"
        onsubmit="return collect_customer_data()" novalidate>

        <input type="hidden" name="updateCustomer" value="1">

        <fieldset>
            <legend>Search Customer</legend>

            <table>
                <tr>
                    <td>
                        <label for="searchPhone">Phone Number :</label>
                    </td>

                    <td>
                        <input type="text"
                            name="searchPhone"
                            id="searchPhone"
                            value="<?php echo htmlspecialchars($SearchPhone); ?>"
                            placeholder="Enter Phone Number (e.g., 017xxxxxxxx)">

                        <p id="SearchPhoneError" class="Errors">
                            <?php echo htmlspecialchars($SearchPhoneError); ?>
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
            <legend>Update Information</legend>

            <table>
                <tr>
                    <td>
                        <label for="phone">Phone :</label>
                    </td>

                    <td>
                        <input type="text"
                            name="phone"
                            id="phone"
                            value=""
                            placeholder="Enter Contact Number (e.g., 017xxxxxxxx)">

                        <p id="PhoneError" class="Errors">
                            <?php echo htmlspecialchars($PhoneError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="email">Email Address :</label>
                    </td>

                    <td>
                        <input type="email"
                            name="email"
                            id="email"
                            value=""
                            placeholder="Enter Email Address">

                        <p id="EmailError" class="Errors">
                            <?php echo htmlspecialchars($EmailError); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="address">Address :</label>
                    </td>

                    <td>
                        <textarea name="address"
                            id="address"
                            placeholder="Enter Address"></textarea>

                        <p id="AddressError" class="Errors">
                            <?php echo htmlspecialchars($AddressError); ?>
                        </p>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <div class="button-group">
            <input type="submit" id="submit" value="Update Customer">

            <input type="reset"
                id="reset"
                value="Reset"
                onclick="return reset_update_form()">
        </div>

    </form>

    <div style="text-align: center; margin-top: 16px;">
        <a href="CustomerDashboard.php">Back to Dashboard</a>
    </div>

</body>
</html>
