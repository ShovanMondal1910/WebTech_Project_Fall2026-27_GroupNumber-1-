function validateLogin() {
    let username      = document.getElementById("username").value.trim();
    let pass          = document.getElementById("password").value;
    let usernameError = document.getElementById("UsernameError");
    let passwordError = document.getElementById("PasswordError");

    let isValid = true;

    if (username === "") {
        usernameError.innerHTML = "Username is required.";
        isValid = false;
    } else {
        usernameError.innerHTML = "";
    }

    if (pass === "") {
        passwordError.innerHTML = "Password is required.";
        isValid = false;
    } else {
        passwordError.innerHTML = "";
    }

    return isValid;
}

function resetLoginForm() {
    let form = document.getElementById("loginForm");
    form.querySelectorAll("input[type='text'], input[type='password']").forEach(el => el.value = "");
    document.getElementById("remember").checked = false;
    form.querySelectorAll(".Errors").forEach(el => el.innerHTML = "");
    return false;
}
