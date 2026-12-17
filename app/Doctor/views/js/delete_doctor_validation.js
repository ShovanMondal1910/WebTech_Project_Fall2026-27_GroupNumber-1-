function search_doctor()
{
    let phone = document.getElementById("searchPhone").value;
    let status = document.getElementById("SearchStatus");

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        if (this.readyState == 4 && this.status == 200)
        {
            status.innerHTML = this.responseText;
        }
        else if (this.readyState == 4)
        {
            status.innerHTML = "Error: " + this.responseText;
        }
    };
    xhttp.open("POST", "../controllers/delete_doctor_controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("searchDoctor=1&phone=" + encodeURIComponent(phone));
}

function reset_delete_form()
{
    document.getElementById("searchPhone").value = "";
    document.getElementById("SearchStatus").innerHTML = "";
    return false;
}
