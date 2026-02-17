<footer>
        <div class="footer-sec">
            
<div class="left-side">
    <h3>Lumora </h3>
    <p>Get news about our latest sale dates</p>
</div>

<div class="middle-left">
<h5>Company</h5>
            <?php 
$middleleft_arr=["<a href='main.php'>Home</a>","<a href='aboutpage.php'>About</a>","<a href='servicepage.php'>Service</a>"];
    foreach($middleleft_arr as $ml_arr){
    echo "<h6>$ml_arr</h6>";
}
?>
</div>

<div class="middle-right">
<h5>Services</h5>
<?php 
$middleright_arr=["Personalized nutrition plans","Health and wellness coaching","Expand your spiritual","Knowledge"];
foreach($middleright_arr as $mr_arr){
    echo "<h6><a href='servicepage.php'>$mr_arr</a></h6>";
}    
?>
</div>

<div class="right">
<h5>Address</h5>
<p>4517 Washington Ave. Manchester, Kentucky 39495</p>
</div>

</div>
    </footer>