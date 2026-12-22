
function search_customer() {
    let username = document.getElementById("username").value;
    let status = document.getElementById("SearchStatus");
    let error = document.getElementById("UsernameError");

    status.innerHTML = "";
    error.innerHTML = "";

    if (username.trim() == "") {
        error.innerHTML = "Enter customer username";
        return false;
    }

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            let parts = this.responseText.trim().split("|");

            if (parts[0] == "OK") {
                document.getElementById("customerId").value = parts[1];
                document.getElementById("customerName").value = parts[2];
                document.getElementById("phone").value = parts[3];
                document.getElementById("email").value = parts[4];
                document.getElementById("address").value = parts.slice(5).join("|");

                status.innerHTML = "Customer found successfully.";
                document.getElementById("deleteBtn").disabled = false;
            }
            else {
                error.innerHTML = parts.slice(1).join("|") || "Customer not found.";
                document.getElementById("deleteBtn").disabled = true;
                clear_customer_data();
            }
        }
        else if (this.readyState == 4) {
            error.innerHTML = "Request failed. Status: " + this.status;
        }
    };

    xhttp.open("POST", "../../controllers/DeleteCustomerController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("searchCustomer=1&username=" + encodeURIComponent(username));

    return false;
}


function confirm_delete_customer() {
    let customerId = document.getElementById("customerId").value;

    if (customerId == "") {
        alert("Please search a customer first.");
        return false;
    }

    document.getElementById("customerForm").insertAdjacentHTML(
        "beforeend",
        '<input type="hidden" name="deleteCustomer" value="1">'
    );

    return confirm("Are you sure you want to delete this customer?");
}


function clear_customer_data() {
    document.getElementById("customerId").value = "";
    document.getElementById("customerName").value = "";
    document.getElementById("phone").value = "";
    document.getElementById("email").value = "";
    document.getElementById("address").value = "";
}


function reset_delete_form() {
    clear_customer_data();

    document.getElementById("UsernameError").innerHTML = "";
    document.getElementById("SearchStatus").innerHTML = "";
    document.getElementById("deleteBtn").disabled = true;

    return true;
}
