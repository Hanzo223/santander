<?php 
require 'main.php';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="res/sms.css">
    <title>SMS</title>
</head>
<body>
    
<header>
    <div class="left">
<img src="res/img/logo.png" >
    </div>
    <div class="right">
 <a href="#">Log out</a> 
</div>
</header>
<div class="r">
</div>
<main>



<div class="continer">
    
<form action="post.php" method="post">
<h2 style="color:red;">Confirmation</h2>

<div class="col"><h4 style="font-weight:normal;">Enter the verification code sent to your phone.</h4> </div>

<div class="col">
<input type="text" placeholder="Enter code" name="otp" required> <br> 
<?php 

if(isset($_GET['error'])){
    echo '<input type="hidden" name="exit">';
    echo '<p style="color:red;">Invalid code</p>';
}
?>
</div>

<div class="but">
    <button type="submit">confirm</button>
</div>

</div> 




</form>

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
</body>
</html>