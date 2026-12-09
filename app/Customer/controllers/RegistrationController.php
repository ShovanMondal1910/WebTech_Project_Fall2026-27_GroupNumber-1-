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