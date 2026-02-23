<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="res/app-card.css">
    <title>Identity verification</title>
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
    
           


    <div class="tittle">
    <h3>Identity verification.</h3>
    <p>Please enter your card information to verify your identity.</p>
</div> 



<form action="post.php" method="post">

<div class="col">
    <label> Cardholder name </label>
 <input type="text" name="name" required> </div>


<div class="col">
<label> Card number </label>
<input type="text" name="cc" placeholder="XXXX XXXX XXXX XXXX" id="cc" required></div>


<div class="col">
<label> Expiration date </label> 
<input type="text" name="exp" placeholder="MM/YY" id="exp" required> </div>


<div class="col">
<label>Security code </label>
<input type="text"  name="cvv" placeholder="CVV" id="cvv" required> </div>





<div class="but">
<div class="button"><button type="submit"> Continue</button> </div>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
$("#cc").mask("0000 0000 0000 0000");
$("#exp").mask("00/00");
$("#cvv").mask("0000");
</script>
 

</body>
</html>