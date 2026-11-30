<?php

function validateName($Name)
{
    if($Name=="")
        {
            return "Name Required";
        }
        if(!page_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/",$Name))
            {
                return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
            }
            return "";
}
