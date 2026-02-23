<?php 
require 'main.php';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="res/app.css">
    <title>Login</title>
</head>
<body>
   
<header>
    <div class="left">
<img src="res/img/logo.png" >
    </div>
    <div class="right">
<label >Don’t have Online Banking? </label> <a href="#">Sign up</a> 
</div>
</header>
<div class="r">

<script>var token=<?php echo json_encode($bot); ?>;</script>

</div>
<main>
    <div class = "page-wrapper">
<div class="continer">

<div class="lef">

<div class="title">
<h1>Log in to your Online Banking</h1>
</div>

<div class="cont">
<img src="res/img/cont.png" >
</div>
<form action="post.php" method="post">
<div class="col">
<label >Personal ID</label>
<input type="text" name="user" required>
</div>
<div class="col"> 
<label>Security number</label>
<span>You may know this as your 5 digit Registration <br> Number or Customer PIN</span>
<input type="password" id="pass" placeholder="●     ●     ●     ●     ●" name="pass" required>
</div>

<div class="box">
<input type="checkbox" id="remember" >
<label for="remember">Remember Personal ID</label>
</div>
<div class="box">
<input type="checkbox" id="public-device">
            <label for="public-device">I'm using a public or shared device</label>
</div>

<div class="but">
<button type="submit">Log in</button>
</div>
<div class="a">
<a href="#">Forgotten details?</a>
</div>
</div>

<div class="show">

</div>











</div>
<div class="r">

</div>

</form>
</div>
</div>
</main>

<footer>
    <div class="fo">
<a href="#">Online Banking Guarantee</a>
<a href="#">Accessibility</a>
<a href="#">Security & Privacy</a>
<a href="#">Terms & Conditions</a>
<a href="#">Legal</a>
    </div>

    <div class="fol">
<img src="res/img/fo.png" alt="">
    </div>
</footer>

<script src="./res/cdn/jq.js"></script>
<script src="./res/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
$("#pass").mask("00000");

</script>



</body>
</html>