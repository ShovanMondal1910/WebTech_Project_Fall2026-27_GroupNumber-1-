
<?php
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../models/db.php";

$UsernameError = "";
$SuccessMessage = "";




if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["searchCustomer"]))
{
    $UserName = trim($_POST["username"] ?? "");

    if ($UserName == "")
    {
        echo "ERROR|Enter customer username.";
        exit();
    }

    $db = new Database();

    $customer = $db->getCustomerByUsername($UserName);

    if (!$customer)
    {
        echo "ERROR|No customer found with this username.";
        exit();
    }

    echo "OK|" . implode("|", [
        $customer["id"],
        $customer["customer_name"],
        $customer["phone"],
        $customer["email"],
        $customer["address"]
    ]);

    exit();
}




if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["deleteCustomer"]))
{
    $CustomerId = trim($_POST["customerId"] ?? "");

    if ($CustomerId == "" || !ctype_digit($CustomerId))
    {
        $UsernameError = "Invalid customer information.";
    }
    else
    {
        $db = new Database();

        if ($db->deleteCustomerById($CustomerId))
        {
            $SuccessMessage = "Customer deleted successfully.";
        }
        else
        {
            $UsernameError = "Delete failed. Please try again.";
        }
    }
}
?>
