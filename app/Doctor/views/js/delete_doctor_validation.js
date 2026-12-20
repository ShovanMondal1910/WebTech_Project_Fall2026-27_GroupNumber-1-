function collect_doctor_data() {
    let validSearchPhone = validateSearchPhone();

    return validSearchPhone;
}

function validateSearchPhone() {
    let phone = document.getElementById("searchPhone").value;
    let Error = document.getElementById("SearchPhoneError");

    if (phone == "") {
        Error.innerHTML = "Enter phone number to search";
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

function search_doctor() {
    let status = document.getElementById("SearchStatus");
    let error  = document.getElementById("SearchPhoneError");
    status.innerHTML = "";

    if (!validateSearchPhone()) {
        return false;
    }

    let phone = document.getElementById("searchPhone").value;
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            status.innerHTML = this.responseText;
        }
        else if (this.readyState == 4) {
            error.innerHTML = "Error: " + this.status;
        }
    };

    xhttp.open("POST", "../controllers/delete_doctor_controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("searchDoctor=1&phone=" + encodeURIComponent(phone));
    return false;
}

function reset_delete_form() {
    document.getElementById("searchPhone").value      = "";
    document.getElementById("SearchPhoneError").innerHTML = "";
    document.getElementById("SearchStatus").innerHTML = "";
    return false;
}
