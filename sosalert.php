<?php
include 'db.php';
session_start();
$email=$_SESSION['email'];
$sql="insert into sos (email,status) values('$email','0')";
$r=mysqli_query($conn,$sql);
if($r > 0)
{
header("Location:index.php");	
echo "success";
}
else
{
header("Location:sos.php");	
echo "Failed";
}

?>