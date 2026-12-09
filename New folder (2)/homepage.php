<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>My Page</title>
</head>
<?php 
include("conn.php");
?>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="#"><h style="font-family: algerian; color: Green; "><i class="fa fa-house"></i>Gboardiha Farmimg Company</h5></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Employee</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Product</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Store</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Order</a>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Our Services</a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="#">Bananas</a>
          <a class="dropdown-item" href="#">Lemon</a>
          <a class="dropdown-item" href="#">Mushroom</a> 
        </div>
      </li>
      
    </ul>
    <form class="form-inline my-2 my-lg-0">
      <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
      <!-- Button trigger modal -->
      <?php
include("login.php"); 
?>
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalLong">
  Login
</button>

<?php
include("sign.php"); 
?>
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalLong">
  Login
</button>



    </form>
  </div>
</nav>
	<div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-block w-100" src="img/banana.jpg" alt="First slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="img/farm.jpg" alt="Second slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="img/mushroom.jpg" alt="third slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="img/lemon.jpg" alt="fourth slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="img/farm.jpg" alt="fifth slide">
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>


 <h1 style="text-align: center; font-family: algerian;"> More Detials</h1>

<!-- cards -->
<div class="row">

  <div class="col-lg-3">
<div class="card" style="width: 18rem;">
  <img class="card-img-top" src="img/1.jpg" alt="Card image cap">
  <div class="card-body">
    <h5 class="card-title">Ghandruk Nepal</h5>
    <p class="card-text">Ghandruk is the village of annapurna Rural Muncipaulity</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
</div>
<div class="col-lg-3">
<div class="card" style="width: 18rem;">
  <img class="card-img-top" src="img/banana.jpg" alt="Card image cap">
  <div class="card-body">
    <h5 class="card-title">Ghandruk Nepal</h5>
    <p class="card-text">Ghandruk is the village of annapurna Rural Muncipaulity</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
</div>
<div class="col-lg-3">
<div class="card" style="width: 18rem;">
  <img class="card-img-top" src="img/farm.jpg" alt="Card image cap">
  <div class="card-body">
    <h5 class="card-title">Ghandruk Nepal</h5>
    <p class="card-text">Ghandruk is the village of annapurna Rural Muncipaulity</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
</div>
<div class="col-lg-3">
<div class="card" style="width: 18rem;">
  <img class="card-img-top" src="img/lemon.jpg" alt="Card image cap">
  <div class="card-body">
    <h5 class="card-title">Ghandruk Nepal</h5>
    <p class="card-text">Ghandruk is the village of annapurna Rural Muncipaulity</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
</div>

</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Reset some default styles */
        body, h1, h2, h3, p, ul, li {
            margin: 0;
            padding: 0;
        }

        /* Footer styles */
        footer {
            background-color: lightblue;
            color: #fff;
            padding: 20px 0;
            text-align: center;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-content {
            flex: 1;
            margin: 0 20px;
        }

        .footer-content h3 {
            margin-bottom: 10px;
        }

        .footer-content ul {
            list-style: none;
            padding: 0;
        }

        .footer-content li {
            margin-bottom: 5px;
        }

        .footer-content a {
            text-decoration: none;
            color: #fff;
            font-weight: bold;
        }

        .copyright {
            margin-top: 20px;
        }
    </style>
    <title>Rapti Engineeing College</title>
</head>
<body>
<div class="row">
 <div class="col-lg-3">
<div class="card" style="width: 18rem;">
  <img class="card-img-top" src="2.jpg" alt="Card image cap">
  <div class="card-body">
    <h5 class="card-title">Ghandruk Nepal</h5>
    <p class="card-text">Ghandruk is the village of annapurna Rural Muncipaulity</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
</div>
 <div class="col-lg-3">
<div class="card" style="width: 18rem;">
  <img class="card-img-top" src="2.jpg" alt="Card image cap">
  <div class="card-body">
    <h5 class="card-title">Ghandruk Nepal</h5>
    <p class="card-text">Ghandruk is the village of annapurna Rural Muncipaulity</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
</div>
 <div class="col-lg-3">
<div class="card" style="width: 18rem;">
  <img class="card-img-top" src="2.jpg" alt="Card image cap">
  <div class="card-body">
    <h5 class="card-title">Ghandruk Nepal</h5>
    <p class="card-text">Ghandruk is the village of annapurna Rural Muncipaulity</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
</div>
 <div class="col-lg-3">
<div class="card" style="width: 18rem;">
  <img class="card-img-top" src="2.jpg" alt="Card image cap">
  <div class="card-body">
    <h5 class="card-title">Ghandruk Nepal</h5>
    <p class="card-text">Ghandruk is the village of annapurna Rural Muncipaulity</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
</div>

</div>

    <!-- Your page content here -->

    <footer>
        <div class="footer-container">
            <div class="footer-content">
                <h3>Contact Us</h3>
              
               <a href="https://mail.google.com/mail/u/0/#inbox?compose=DmwnWtDnGDPkHgjbsNWffFBzsqvQMzvRptvxFNHbwxrrfsjrCcxJHRQlnfhFWSCVbVBqBsPpjxcL"> <p>   <i class="fa fa-envelope"></i> Email: sabotchaudhary@gmail.com</p></a>
                <p>Phone: +977 9841888855</p>
            </div>
            <div class="footer-content">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; <?php echo date("Y"); ?> Your Website. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>

</body>
</html>