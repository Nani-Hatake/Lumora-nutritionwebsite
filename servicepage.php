







<?php 
session_start();
if(!isset($_SESSION['user'])){
   header('location:index.php');
   exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<link rel="stylesheet" href="mainpage.css">
<link rel="stylesheet" href="servicepage.css">
</head>

<?php include 'headerpage.php'; ?>

<h1 id="main_heading"></h1>

<div id="block1">  
<div id="div1_block_image">
<img id="aboutimage">
</div>
<div id="div2_block_para">
<p id="about_header"></p>
</div>
</div>

<h2 id="block3_header"></h2>

<div id="block3">
<div id="inner_block3_image">
<img id="block3_image">
</div>
<div id="inner_block3_para">
<p id="block3_para"></p>
</div>
</div>

<h1 id="main_heading_2"></h1>

<div id="block1">  
<div id="div1_block_image">
<img id="aboutimage_2">
</div>
<div id="div2_block_para">
<p id="about_header_2"></p>
</div>
</div>

<div id="final_block4">
<div id="final_block4_para">
<h2 id="final_heading"></h2>
<p id="final_para"></p>
</div>
</div>

<div id="final_block4_image">
<img id="final_image">
</div>

<?php include 'footerpage.php'; ?>

<script>
var x = new XMLHttpRequest();
x.open("GET","service_data.php",true);
x.onload = function(){
    var r = JSON.parse(this.responseText);

    if(r.logout){
        window.location.href = "index.php";
        return;
    }

    document.getElementById("main_heading").innerText = r.main_heading_1;
    document.getElementById("aboutimage").src = r.image_1;
    document.getElementById("about_header").innerText = r.para_1;

    document.getElementById("block3_header").innerText = r.block3_header;
    document.getElementById("block3_image").src = r.image_2;
    document.getElementById("block3_para").innerText = r.para_2;

    document.getElementById("main_heading_2").innerText = r.main_heading_2;
    document.getElementById("aboutimage_2").src = r.image_3;
    document.getElementById("about_header_2").innerText = r.para_3;

    document.getElementById("final_heading").innerText = r.final_heading;
    document.getElementById("final_para").innerText = r.final_para;
    document.getElementById("final_image").src = r.final_image;
};
x.send();
</script>

<script>
function toggleMenu() {
  document.getElementById("navMenu").classList.toggle("show");
}
</script>

</body>
</html>
