<?php 
include("conn.php");
if($_SERVER['REQUEST_METHOD']=="POST")
{
    $username=$_POST['username'];
    $contact=$_POST['number'];  // Corrected variable name
    $email=$_POST['email'];
    $gender=$_POST['gender'];
    $password=$_POST['newpassword'];  // Corrected variable name

    $sql="INSERT INTO signin values('$username', '$contact', '$email', '$gender', '$password')";
    if(mysqli_query($conn, $sql))  // Removed extra semicolon
    {
        echo "<script>alert('Successful sign-in to server')</script>";  // Corrected alert function name
    }
    else{ die("error signin"); }
}
?>

<!DOCTYPE html>
<html>
<head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>sign in</title>
     
  <style>

    .container {
      margin-top: 50px;
      border-radius: 10px;
    }
  </style>

</head>
<body>
      <!-- Modal sign in -->
<div class="modal fade" id="exampleModalLon" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Create New Account</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form>
        <div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card">
        <div class="card-header">
          <h4>New User Detials</h4>
        </div>
        <div class="card-body">
          <form  method="POST">
            <div class="form-group">
              <label for="username">User Name:</label><br>
              <input type="text" class="form-control" id="form1" placeholder="Enter your username" required name="username">
            </div>
            <br>
            <div class="form-group">
              <label for="Number">Number:</label>
              <input type="Number" class="form-control" id="form2" placeholder="Contact Number" required name="number">
            </div>
            <div class="form-group">
              <label for="email">Email:</label>
              <input type="email" class="form-control" id="form3" placeholder="Enter your email" required name="email">
            </div>
           <div class="form-group">
    <label for="gender">Select your Gender:</label>
    <input list="genders" id="form4" name="gender" autocomplete="off" placeholder="Select">

    <datalist id="form4" name="gender">
      <option value="Male"></option>
      <option value="Female"></option>
      <option value="Other"></option>
    </datalist>
</div>
            <div class="form-group">
              <label for="password">Password:</label>
              <input type="password" class="form-control" id="form5" placeholder="Enter your password" required name="newpassword">
            </div>
            <button type="submit" value="" class="btn btn-primary">Sign In</button>
            <button  type="button" class="close" data-dismiss="modal" aria-label="Close"> <p style="color: red;"> Cancel</p></button>
          </form>
        

     </div>
    </div>
  </div>
</div>

</body>
</html>