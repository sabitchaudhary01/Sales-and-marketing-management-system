<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>login</title>
</head>
<body>
	<?php
include'conn.php';
if($_SERVER['REQUEST_METHOD']=="POST")
{
	$email= mysqli_real_escape_string($conn,$_POST['email']);
	$password= mysqli_real_escape_string($conn,$_POST['password']);
	$sql= "SELECT id FROM login where email='$email' AND password='$password'";
	$result= mysqli_query($conn, $sql);

	$count=mysqli_num_rows($result);
	if (count==1){
		session_start();
		// echo "login sucessfully";
		header("location:display.php");
		//$_SESSION['loggedin']= true;
	}
	else{
		// echo" unable to login";
		header("location:menu.php");
	}
}

	?>

</body>
</html>