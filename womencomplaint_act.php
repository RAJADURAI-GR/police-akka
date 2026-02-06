<?php

include 'db.php';
$type = $_POST['type'];
$complaint=$_POST['complaint'];
$user=$_POST['user'];



$sql="INSERT INTO complaint (typ, complaint, user) 
values('$type','$complaint','$user')";
echo $sql;

$result = mysqli_query($conn,$sql);

/*
if ($result > 0)
{        
	header("Location:womenlogin.php?msg=Account Created successfully, Login to continue this site");		
	echo 'signup successfully';
}
else{
header("Location:womenregister.php?msg=Account Not created, Try again");
echo 'not signup';
}
*/
?>
