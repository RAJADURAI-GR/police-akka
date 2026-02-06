<?php
$_SESSION['email']="a";
session_destroy();
header("Location:index.php");	
?>