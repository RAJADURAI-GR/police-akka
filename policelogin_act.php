<?php
include 'db.php';
$email = $_POST['email'];
$pass=$_POST['pass'];

$sql = "select * from police where email='$email' and pass='$pass'";  
$r=mysqli_query($conn,$sql);
$n=mysqli_num_rows($r);
echo $n;

if($n > 0)
{
	session_start();
	$_SESSION['email']=$email;
	echo "success";
header("Location:policedashboard.php?msg=Login Success");	
}
else
{
	echo "Failed";
	header("Location:policelogin.php?msg=Login Failed Try again");
}

	?>
