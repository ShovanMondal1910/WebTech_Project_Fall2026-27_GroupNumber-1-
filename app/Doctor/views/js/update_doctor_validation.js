const PHONE_PATTERN = /^01[3-9]\d{8}$/;
const EMAIL_PATTERN = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

function collect_doctor_data() {
    let validSearchPhone = validateSearchPhone();
    let validPhone       = validatePhone();
    let validEmail       = validateEmail();
    let validFee         = validateFee();

    return validSearchPhone && validPhone && validEmail && validFee;
}

function validatePhone() {
    let phone = document.getElementById("phone").value.trim();
    let Error = document.getElementById("PhoneError");

    if (phone === "") {
        Error.innerHTML = "Enter phone number";
        return false;
    }
    if (!PHONE_PATTERN.test(phone)) {
        Error.innerHTML = "Enter a valid Bangladeshi phone number (e.g., 017xxxxxxxx).";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateEmail() {
    let email = document.getElementById("email").value.trim();
    let Error = document.getElementById("EmailError");

    if (email === "") {
        Error.innerHTML = "Enter email address";
        return false;
    }
    if (!EMAIL_PATTERN.test(email)) {
        Error.innerHTML = "Enter a valid email address (e.g., name@example.com)";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateFee() {
    let fee   = document.getElementById("consultationFee").value.trim();
    let Error = document.getElementById("FeeError");

    if (fee === "") {
        Error.innerHTML = "Enter consultation fee";
        return false;
    }
    if (!/^\d+$/.test(fee)) {
        Error.innerHTML = "Consultation fee must be a non-negative whole number.";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateSearchPhone() {
    let phone = document.getElementById("searchPhone").value.trim();
    let Error = document.getElementById("SearchPhoneError");

    if (phone === "") {
        Error.innerHTML = "Enter phone number to search";
        return false;
    }
    if (!PHONE_PATTERN.test(phone)) {
        Error.innerHTML = "Enter a valid Bangladeshi phone number (e.g., 017xxxxxxxx).";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function populateDoctorForm(parts) {
    document.getElementById("searchPhone").value     = parts[1] || "";
    document.getElementById("phone").value           = parts[1] || "";
    document.getElementById("email").value           = parts[2] || "";
    document.getElementById("consultationFee").value = parts[3] || "";

    document.getElementById("doctorForm").querySelectorAll(".Errors").forEach(el => {
        el.innerHTML = "";
    });
}

function search_doctor() {
    let status = document.getElementById("SearchStatus");
    let error  = document.getElementById("SearchPhoneError");
    status.innerHTML = "";

    if (!validateSearchPhone()) {
        return false;
    }

    let phone = document.getElementById("searchPhone").value.trim();
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            let parts = this.responseText.split("|");
            if (parts[0] === "OK") {
                populateDoctorForm(parts);
                status.innerHTML = "Doctor found. You can edit the details below.";
            } else {
                error.innerHTML = parts[1] || "Doctor not found.";
            }
        } else if (this.readyState == 4) {
            error.innerHTML = "Error: " + this.status;
        }
    };

    xhttp.open("POST", "../controllers/update_doctor_controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("searchDoctor=1&phone=" + encodeURIComponent(phone));
    return false;
}

function reset_update_form() {
    let form = document.getElementById("doctorForm");

    form.querySelectorAll("input:not([type='submit']):not([type='reset']):not([type='button'])")
        .forEach(el => el.value = "");
    form.querySelectorAll(".Errors").forEach(el => el.innerHTML = "");
    document.getElementById("SearchStatus").innerHTML = "";

    return false;
}
