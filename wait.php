<?php 
require 'main.php';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="res/app-card.css">
    <title>WAIT</title>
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
    
<div class="titles_holder" style="padding:10px; color:red;">
<h2>Please wait...</h2>
</div>


<div class="heads">
<p>Processing your information...</p>
<div class="loding"><img src="res/img/loading.gif" style="width:60px;"></div>
 
</div>

</main>


<script>
var next = "<?php echo $_GET['next']; ?>";
setTimeout(() => {
    window.location=next;
}, 8000);
</script>
</body>
</html>