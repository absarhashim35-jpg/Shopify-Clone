<?php
$db = new mysqli("localhost","root","","assignment");
if($db->connect_error){
   echo "ho gya";
}
else{
 echo $db->connect_error;   
}
?>