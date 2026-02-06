<?php
include 'db.php';
$sql="update sos set status=1";
$r=mysqli_query($conn,$sql);
if($r > 0)
{
header("Location:policedashboard.php");	
echo "success";
}
else
{
header("Location:policedashboard.php");	
echo "Failed";
}

?>