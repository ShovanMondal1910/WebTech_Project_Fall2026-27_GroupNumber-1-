function search_customer()
{
    let phone = document.getElementById("searchPhone").value;
    let status = document.getElementById("SearchStatus");

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if (this.readyState == 4)
        {
            if (this.status == 200)
            {
                status.innerHTML = "Server Response: " + this.responseText;

                let response = this.responseText.trim().split("|");

                if (response[0] == "OK")
                {
                    document.getElementById("phone").value = response[1];
                    document.getElementById("email").value = response[2];
                    document.getElementById("address").value = response.slice(3).join("|");

                    status.innerHTML = "Customer found successfully.";
                    status.style.color = "green";
                }
                else
                {
                    status.innerHTML = response.slice(1).join("|");
                    status.style.color = "red";
                }
            }
            else
            {
                status.innerHTML = "Request failed. Status: " + this.status;
                status.style.color = "red";
            }
        }
    };

    xhttp.open("POST", "../../controllers/UpdateCustomerController.php", true);

    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhttp.send("searchCustomer=1&phone=" + encodeURIComponent(phone));
}