<?php
$prj='POLICE APP';
$host = 'localhost:3306';
											$user = 'root';
                                            $pass = '';
                                            $dbname='police';
                                            $conn = mysqli_connect($host, $user, $pass, $dbname);
	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
		echo 'not connected';
	} 
else{	
	//echo 'connected';
}
	
	?>