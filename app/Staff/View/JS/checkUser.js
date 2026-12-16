function checkName()
{
    let name = document.getElementById("name").value;
    let response = document.getElementById("nameresponse");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Error" + this.responseText;
        }
    }
    xhttp.open("POST", "../../Controllers/Staff_regControl.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkName=1&name=" + encodeURIComponent(name));
}

function checkUser()
{
    let username = document.getElementById("username").value;
    let response = document.getElementById("userresponse");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Error" + this.responseText;
        }
    }
    xhttp.open("POST", "../../Controllers/Staff_regControl.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username=" + encodeURIComponent(username));
}

function checkEmail()
{
    let email = document.getElementById("email").value;
    let response = document.getElementById("emailresponse");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Error" + this.responseText;
        }
    }
    xhttp.open("POST", "../../Controllers/Staff_regControl.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" + encodeURIComponent(email));
}
