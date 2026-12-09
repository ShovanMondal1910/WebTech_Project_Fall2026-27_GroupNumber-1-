function validateLogin() {
    let email = document.getElementById("email").value.trim();
    let pass = document.getElementById("password").value;
    let emailError = document.getElementById("EmailError");
    let passwordError = document.getElementById("PasswordError");
    let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    let isValid = true;

    if (email === "") {
        emailError.innerHTML = "Enter email address";
        isValid = false;
    } else if (!emailPattern.test(email)) {
        emailError.innerHTML = "Enter a valid email address";
        isValid = false;
    } else {
        emailError.innerHTML = "";
    }

    if (pass === "") {
        passwordError.innerHTML = "Enter password";
        isValid = false;
    } else {
        passwordError.innerHTML = "";
    }

    return isValid;
}

function resetLoginForm() {
    let form = document.getElementById("loginForm");
    form.querySelectorAll("input[type='email'], input[type='password']").forEach(el => el.value = "");
    document.getElementById("remember").checked = false;
    form.querySelectorAll(".Errors").forEach(el => el.innerHTML = "");
    return false;
}
