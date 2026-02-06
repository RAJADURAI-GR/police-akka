<?php

include 'db.php';
$station = $_POST['station'];
$zone=$_POST['zone'];
$pass=$_POST['pass'];

$address=$_POST['address'];
$email=$_POST['email'];
$mobile = $_POST['mobile'];



$sql="INSERT INTO police (station, zone,  mobile, address, email, pass) 
values('$station','$zone','$mobile','$address','$email','$pass')";
echo $sql;

$result = mysqli_query($conn,$sql);


if ($result > 0)
{        
	header("Location:policelogin.php?msg=Account Created successfully, Login to continue this site");		
	echo 'signup successfully';
}
else{
header("Location:policeregister.php?msg=Account Not created, Try again");
echo 'not signup';
}

?>
