<?php
include 'db.php';
$status = $_POST['status'];
$id=$_POST['id'];
$tim=date('Y-m-d H:i');
$sql = "INSERT INTO status (id,status,tim) values('$id','$status','$tim')";  
$r=mysqli_query($conn,$sql);
echo $sql;
if($r > 0)
{
	echo "success";
header("Location:policedashboard.php?msg=Login Success");	
}
else
{
	echo "Failed";
	header("Location:policedashboard.php?msg=Login Failed Try again");
}

	?>
