<?php
function validateName($CustomerName)
{
    if($CustomerName=="")
        {
            return "Name is Required";
        }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $CustomerName))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return"";
}

function validateDOB($DOB)
{
    if($DOB=="")
        {
            return "Date of Birth is Required";
        }
    if(strtotime($DOB) === false || strtotime($DOB) > time())
        {
            return "Enter a Valid Date of Birth";
        }
    return"";
}

function validateGender($Gender)
{
    if($GEnder=="")
        {
            return "Gender is Required";
        }
    return"";
    
}

function validate($CustomerPhone)
{
    if($CustomerPhone == "")
      {
         return "Phone Number Required";
      }

    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $CustomerPhone))
      {
          return "Enter a valid Bangladeshi number";
      }

    return "";
}

function validateAddress($Address)
{
    if($Address=="")
        {
            return "Address is Required";
        }
    return "";
}