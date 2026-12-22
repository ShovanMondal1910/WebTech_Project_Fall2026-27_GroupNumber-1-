<?php
require_once __DIR__ . "/../models/db.php";

function validatePhone($Phone)
{
    if (!preg_match("/^01[3-9]\d{8}$/", $Phone))
    {
        return "Enter a valid Bangladeshi phone number (e.g., 017xxxxxxxx).";
    }
    return "";
}

function validateEmail($Email)
{
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a valid email address (e.g., name@example.com).";
    }
    return "";
}

function validateAddress($Address)
{
    if (trim($Address) == "")
    {
        return "Address is required.";
    }
    return "";
}


// Initialize Variables

$SearchPhone      = "";
$Phone            = "";
$Email            = "";
$Address          = "";

$SearchPhoneError = "";
$PhoneError       = "";
$EmailError       = "";
$AddressError     = "";

$SuccessMessage   = "";


// SEARCH CUSTOMER

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["searchCustomer"]))
{
    $phone = trim($_POST["phone"] ?? "");

    $phoneErr = validatePhone($phone);

    if ($phoneErr !== "")
    {
        echo "ERROR|" . $phoneErr;
        exit();
    }

    $db = new Database();

    $customer = $db->getCustomerByPhone($phone);

    if (!$customer)
    {
        echo "ERROR|No customer found with this phone number.";
        exit();
    }

    echo "OK|" . implode("|", [
        $customer["phone"],
        $customer["email"],
        $customer["address"]
    ]);

    exit();
}


// UPDATE CUSTOMER

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["updateCustomer"]))
{
    $SearchPhone = trim($_POST["searchPhone"] ?? "");
    $Phone       = trim($_POST["phone"] ?? "");
    $Email       = trim($_POST["email"] ?? "");
    $Address     = trim($_POST["address"] ?? "");

    $SearchPhoneError = validatePhone($SearchPhone);
    $PhoneError       = validatePhone($Phone);
    $EmailError       = validateEmail($Email);
    $AddressError     = validateAddress($Address);


    if ($SearchPhoneError == "" &&
        $PhoneError == "" &&
        $EmailError == "" &&
        $AddressError == "")
    {
        $db = new Database();

        $customer = $db->getCustomerByPhone($SearchPhone);

        if (!$customer)
        {
            $SearchPhoneError = "No customer found with this phone number.";
        }

        else if ($Phone != $SearchPhone && $db->phoneExists($Phone))
        {
            $PhoneError = "Phone number already belongs to another customer.";
        }

        else if ($Email != $customer["email"] && $db->emailExists($Email))
        {
            $EmailError = "Email address already belongs to another customer.";
        }

        else if ($db->updateCustomer($SearchPhone, $Phone, $Email, $Address))
        {
            $SuccessMessage = "Customer information updated successfully.";

            $SearchPhone = $Phone;
        }

        else
        {
            $SearchPhoneError = "Update failed. Please try again.";
        }
    }
}
?>
