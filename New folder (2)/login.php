<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style type="text/css">
body{
  background-color: gray;
}

  .container{
    border:1px solid green;
    justify-content: center;
    width: 500px;
    margin-top: 13%;
    padding: 40px;
  background-color: white;
    height: 348px;
    border-radius: 6px;
   box-shadow: 0px 3px 46px -3.2px;
   font-family: Times New Roman;

  }

  .form-group input{
    width: 340px;
    padding: 9px;
    Margin-left:20px;
    margin-top: 17px;
    display: inline;

  }
  button {
    margin-left: 38px;
    width: 340px;
    margin-top: 10px;
  }
  h3{
    margin-left: 131px;
    display: inline-block;
    padding-lef:30px;
    text-align: center;
    color: #0000008a;
  }

  .fa-solid{
    padding-left: 0px;
    margin-top: 0px;
  }

  p{
     margin-left: 148px;
     margin-top: 8px;
    outline: none;
    color: gray;
  }
  p:hover{
    text-decoration: none;
    color: gray;
  }


</style>


<body>

  <div class="container">
    <h3>Student Login</h3>

<form>
  <div class="form-group mr-sm">
    <!-- <label for="exampleInputEmail1">Admina Name</label> -->
    <i class="fa-solid fa-user"></i>

    <input type="Text" class="form-control" id="exampleInputEmail1" aria-describedby="textHelp" placeholder="Username or Email">
  </div>
  <div class="form-group">
    <!-- <label for="exampleInputPassword1">Password</label> -->
    <i class="fa-solid fa-lock"></i>
    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
  </div>
  <button type="submit" class="btn btn-primary">Login</button>
  <p><a href="#">Forgetpassword?</a></p>
</form>
</div>

</div>
</div>
</body></html>