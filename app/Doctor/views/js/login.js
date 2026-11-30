function validateLogin() {
    var email = document.getElementById("email").value.trim();
    var pass = document.getElementById("password").value;

    if (email === "shovanmondal746826@gmail.com" && pass === "123") {
        window.location.href = "Doctor/views/doctor_dashboard.php";
    } 
    else {
        alert("Invalid email or password!");
    }
    return false;
}
