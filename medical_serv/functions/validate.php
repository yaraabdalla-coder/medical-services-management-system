<?php

function checkEmpty($value)
{
   if (empty($value)) {
       return true;
   } else {
       return false;
   }
}

function validEmail($email)
{
       if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
       return true;
   } else {
      return false;
   }
}

?>
