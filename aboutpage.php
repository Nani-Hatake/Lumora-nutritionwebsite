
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
<link rel="stylesheet" href="aboutpage.css">
</head>
<body>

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

<div id="block2">
<div id="inner_block2">
<h2 id="block2_heading"></h2>
<p id="block2_para"></p>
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

<div id="block4">
<div id="block4_para">
<h2 id="block4_heading"></h2>
<div id="final_div">
<p id="block4_para_text"></p>
</div>
</div>

<div id="block4_image">
<img id="block4_image_img">
</div>
</div>

<?php include 'footerpage.php'; ?>

<script>
var x = new XMLHttpRequest();
x.open("GET","about_data.php",true);
x.onload = function(){
    var r = JSON.parse(this.responseText);

    if(r.logout){
        window.location.href = "index.php";
        return;
    }

    document.getElementById("main_heading").innerText = r.main_heading;
    document.getElementById("aboutimage").src = r.about_image;
    document.getElementById("about_header").innerText = r.about_header;

    document.getElementById("block2_heading").innerText = r.block2_heading;
    document.getElementById("block2_para").innerText = r.block2_para;

    document.getElementById("block3_header").innerText = r.block3_header;
    document.getElementById("block3_image").src = r.block3_image;
    document.getElementById("block3_para").innerText = r.block3_para;

    document.getElementById("block4_heading").innerText = r.block4_heading;
    document.getElementById("block4_para_text").innerText = r.block4_para;
    document.getElementById("block4_image_img").src = r.block4_image;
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
