function checkUser()
{
    let username = document.getElementById("username").value.trim();
    let response = document.getElementById("userresponse");

    if (username === "")
    {
        response.innerHTML = "";
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        if (this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if (this.readyState == 4)
        {
            response.innerHTML = "Error: " + this.status;
        }
    };
    xhttp.open("POST", "../controllers/add_doctor_controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username=" + encodeURIComponent(username));
}