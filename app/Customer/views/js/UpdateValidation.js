
function collect_customer_data() {
    let validSearchPhone = validateSearchPhone();
    let validPhone       = validatePhone();
    let validEmail       = validateEmail();
    let validAddress     = validateAddress();

    return validSearchPhone && validPhone && validEmail && validAddress;
}


function validateSearchPhone() {
    let phone = document.getElementById("searchPhone").value;
    let Error = document.getElementById("SearchPhoneError");

    if (phone == "") {
        Error.innerHTML = "Enter phone number to search";
        return false;
    }
    else {
        Error.innerHTML = "";
        return true;
    }
}


function validatePhone() {
    let phone = document.getElementById("phone").value;
    let Error = document.getElementById("PhoneError");

    if (phone == "") {
        Error.innerHTML = "Enter phone number";
        return false;
    }
    else if (!phone.startsWith("01")) {
        Error.innerHTML = "Phone number must start with 01";
        return false;
    }
    else {
        Error.innerHTML = "";
        return true;
    }
}


function validateEmail() {
    let email = document.getElementById("email").value;
    let Error = document.getElementById("EmailError");

    if (email == "") {
        Error.innerHTML = "Enter email address";
        return false;
    }
    else {
        Error.innerHTML = "";
        return true;
    }
}


function validateAddress() {
    let address = document.getElementById("address").value;
    let Error = document.getElementById("AddressError");

    if (address.trim() == "") {
        Error.innerHTML = "Enter address";
        return false;
    }
    else {
        Error.innerHTML = "";
        return true;
    }
}


function search_customer() {
    let status = document.getElementById("SearchStatus");
    let error  = document.getElementById("SearchPhoneError");

    status.innerHTML = "";
    error.innerHTML = "";

    if (!validateSearchPhone()) {
        return false;
    }

    let phone = document.getElementById("searchPhone").value;
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {

            let parts = this.responseText.trim().split("|");

            if (parts[0] == "OK") {

                document.getElementById("phone").value = parts[1];
                document.getElementById("email").value = parts[2];
                document.getElementById("address").value = parts.slice(3).join("|");

                status.innerHTML = "Customer found. Enter new details below.";
            }
            else {
                error.innerHTML = parts.slice(1).join("|") || "Customer not found.";
            }
        }
        else if (this.readyState == 4) {
            error.innerHTML = "Error: " + this.status;
        }
    };

    xhttp.open("POST", "../../controllers/UpdateCustomerController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhttp.send("searchCustomer=1&phone=" + encodeURIComponent(phone));

    return false;
}


function reset_update_form() {
    document.getElementById("SearchPhoneError").innerHTML = "";
    document.getElementById("PhoneError").innerHTML = "";
    document.getElementById("EmailError").innerHTML = "";
    document.getElementById("AddressError").innerHTML = "";
    document.getElementById("SearchStatus").innerHTML = "";

    return true;
}
