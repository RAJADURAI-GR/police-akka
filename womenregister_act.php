<?php

include 'db.php';
$name = $_POST['name'];
$fname=$_POST['fname'];
$pass=$_POST['pass'];
$dob=$_POST['dob'];
$address=$_POST['address'];
$email=$_POST['email'];
$mobile = $_POST['mobile'];
$aadhar = $_POST['aadhar'];



$sql="INSERT INTO women (name, fname, dob, mobile, aadhar, address, email, pass) 
values('$name','$fname','$dob','$mobile','$aadhar','$address','$email','$pass')";
echo $sql;

$result = mysqli_query($conn,$sql);


if ($result > 0)
{        
	header("Location:womenlogin.php?msg=Account Created successfully, Login to continue this site");		
	echo 'signup successfully';
}
else{
header("Location:womenregister.php?msg=Account Not created, Try again");
echo 'not signup';
}

?>
