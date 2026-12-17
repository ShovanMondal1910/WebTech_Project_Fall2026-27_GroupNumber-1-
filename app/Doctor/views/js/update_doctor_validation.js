const PHONE_PATTERN   = /^01[3-9]\d{8}$/;
const NAME_PATTERN    = /^[a-zA-Z][a-zA-Z .]{2,49}$/;
const EMAIL_PATTERN   = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
const LICENSE_PATTERN = /^[A-Za-z0-9\-\/]{3,30}$/;

function collect_doctor_data() {
    let validSearchPhone    = validateSearchPhone();
    let validName           = validateDoctorName();
    let validDOB            = validateDOB();
    let validGender         = validateGender();
    let validPhone          = validatePhone();
    let validEmail          = validateEmail();
    let validAddress        = validateAddress();
    let validLicense        = validateLicense();
    let validSpecialization = validateSpecialization();
    let validQualification  = validateQualification();
    let validDesignation    = validateDesignation();
    let validDays           = validateVisitingDays();
    let validHours          = validateVisitingHours();
    let validFee            = validateFee();

    return validSearchPhone && validName && validDOB && validGender && validPhone &&
           validEmail && validAddress && validLicense && validSpecialization &&
           validQualification && validDesignation && validDays && validHours && validFee;
}

function validateDoctorForm() {
    return collect_doctor_data();
}

function validateDoctorName() {
    let name  = document.getElementById("doctorName").value.trim();
    let Error = document.getElementById("DoctorNameError");

    if (name === "") {
        Error.innerHTML = "Enter doctor name";
        return false;
    }
    if (!NAME_PATTERN.test(name)) {
        Error.innerHTML = "Name must start with a letter and contain only letters, spaces or dots (3-50 characters).";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateDOB() {
    let dob   = document.getElementById("dob").value.trim();
    let Error = document.getElementById("DobError");

    if (dob === "") {
        Error.innerHTML = "Select date of birth";
        return false;
    }

    let parts = dob.split("-");
    if (parts.length !== 3) {
        Error.innerHTML = "Invalid date format.";
        return false;
    }

    let year    = Number(parts[0]);
    let month   = Number(parts[1]) - 1;
    let day     = Number(parts[2]);
    let dobDate = new Date(year, month, day);

    if (
        isNaN(dobDate.getTime()) ||
        dobDate.getFullYear() !== year ||
        dobDate.getMonth() !== month ||
        dobDate.getDate() !== day
    ) {
        Error.innerHTML = "Invalid date format.";
        return false;
    }

    let today = new Date();
    today.setHours(0, 0, 0, 0);

    if (dobDate > today) {
        Error.innerHTML = "Date of birth cannot be in the future.";
        return false;
    }

    let age       = today.getFullYear() - dobDate.getFullYear();
    let monthDiff = today.getMonth() - dobDate.getMonth();

    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dobDate.getDate())) {
        age--;
    }

    if (age <= 25) {
        Error.innerHTML = "Doctor must be older than 25 years.";
        return false;
    }

    Error.innerHTML = "";
    return true;
}

function validateGender() {
    let genders = document.querySelectorAll('input[name="gender"]');
    let Error   = document.getElementById("GenderError");

    for (let i = 0; i < genders.length; i++) {
        if (genders[i].checked) {
            Error.innerHTML = "";
            return true;
        }
    }

    Error.innerHTML = "Please Select Gender";
    return false;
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

function validateAddress() {
    let address = document.getElementById("address").value.trim();
    let Error   = document.getElementById("AddressError");

    if (address === "") {
        Error.innerHTML = "Enter address";
        return false;
    }
    if (address.length < 5) {
        Error.innerHTML = "Address must be at least 5 characters.";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateLicense() {
    let license = document.getElementById("licenseNo").value.trim();
    let Error   = document.getElementById("LicenseError");

    if (license === "") {
        Error.innerHTML = "Enter license number";
        return false;
    }
    if (!LICENSE_PATTERN.test(license)) {
        Error.innerHTML = "License number must be 3-30 alphanumeric characters.";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateSpecialization() {
    let specialization = document.getElementById("specialization").value.trim();
    let Error          = document.getElementById("SpecializationError");

    if (specialization === "") {
        Error.innerHTML = "Please select specialization";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateQualification() {
    let qualification = document.getElementById("qualification").value.trim();
    let Error         = document.getElementById("QualificationError");

    if (qualification === "") {
        Error.innerHTML = "Enter qualifications";
        return false;
    }
    if (qualification.length < 2) {
        Error.innerHTML = "Qualification must be at least 2 characters.";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateDesignation() {
    let designation = document.getElementById("designation").value.trim();
    let Error       = document.getElementById("DesignationError");

    if (designation === "") {
        Error.innerHTML = "Please select designation";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateVisitingDays() {
    let days  = document.querySelectorAll('input[name="visitingDays[]"]');
    let Error = document.getElementById("VisitingDaysError");

    for (let i = 0; i < days.length; i++) {
        if (days[i].checked) {
            Error.innerHTML = "";
            return true;
        }
    }

    Error.innerHTML = "Please select visiting days";
    return false;
}

function validateVisitingHours() {
    let hours = document.getElementById("visitingHours").value.trim();
    let Error = document.getElementById("VisitingHoursError");

    if (hours === "") {
        Error.innerHTML = "Enter visiting hours";
        return false;
    }
    if (hours.length < 3) {
        Error.innerHTML = "Enter a valid visiting hours range (e.g., 05:00 PM - 09:00 PM).";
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

function populateDoctorForm(doctor) {
    document.getElementById("searchPhone").value     = doctor.phone || "";
    document.getElementById("doctorName").value      = doctor.name || "";
    document.getElementById("dob").value             = doctor.dob || "";
    document.getElementById("phone").value           = doctor.phone || "";
    document.getElementById("email").value           = doctor.email || "";
    document.getElementById("address").value         = doctor.address || "";
    document.getElementById("licenseNo").value       = doctor.licenseNo || "";
    document.getElementById("specialization").value  = doctor.specialization || "";
    document.getElementById("qualification").value   = doctor.degree || "";
    document.getElementById("designation").value     = doctor.designation || "";
    document.getElementById("visitingHours").value   = doctor.visitingHours || "";
    document.getElementById("consultationFee").value = doctor.consultationFee !== undefined ? doctor.consultationFee : "";

    document.querySelectorAll('input[name="gender"]').forEach(radio => {
        radio.checked = radio.value === doctor.gender;
    });

    let selectedDays = (doctor.visitingDays || "")
        .split(",")
        .map(day => day.trim())
        .filter(Boolean);

    document.querySelectorAll('input[name="visitingDays[]"]').forEach(cb => {
        cb.checked = selectedDays.includes(cb.value);
    });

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
        if (this.readyState !== 4) {
            return;
        }

        if (this.status === 200) {
            try {
                let data = JSON.parse(this.responseText);
                if (data.success && data.doctor) {
                    populateDoctorForm(data.doctor);
                    status.innerHTML = "Doctor found. You can edit the details below.";
                } else {
                    error.innerHTML = data.message || "Doctor not found.";
                }
            } catch (e) {
                error.innerHTML = "Unexpected server response.";
            }
        } else {
            error.innerHTML = "Search failed (HTTP " + this.status + ").";
        }
    };

    xhttp.open("POST", "../controllers/update_doctor_controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("searchDoctor=1&phone=" + encodeURIComponent(phone));
    return false;
}

function reset_update_form() {
    let form = document.getElementById("doctorForm");

    form.querySelectorAll("input:not([type='submit']):not([type='reset']):not([type='button']):not([type='radio']):not([type='checkbox']), textarea")
        .forEach(el => el.value = "");
    form.querySelectorAll("select").forEach(el => el.selectedIndex = 0);
    form.querySelectorAll("input[type='radio'], input[type='checkbox']").forEach(el => el.checked = false);
    form.querySelectorAll(".Errors").forEach(el => el.innerHTML = "");
    document.getElementById("SearchStatus").innerHTML = "";

    return false;
}
