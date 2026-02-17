
<?php
session_start();
include "userdb.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$role= $_SESSION['role'] ?? 'user';
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ajax"])) {
    header("Content-Type: application/json");

    if (!isset($_SESSION['user'])) {
        echo json_encode(["logout" => true]);
        exit;
    }

    $data = [];
    $r = mysqli_query($conn,"SELECT * FROM main_page_content");
    while($row = mysqli_fetch_assoc($r)){
        $data[$row['section']][$row['content_key']] = $row['content_value'];
    }

    $services = [];
    $s = mysqli_query($conn,"SELECT * FROM services");
    while($row = mysqli_fetch_assoc($s)){
        $services[] = $row;
    }

    echo json_encode([
        "content" => $data,
        "services" => $services,
        'role'=> $role
    ]);
    exit;
}


if (!isset($_SESSION['user'])) {
    header("Location: loginpage.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="mainpage.css">
<title>Main Page</title>
</head>
<body>

<?php include "headerpage.php"; ?>

<main>
<div class="displayblock">

<div class="block1">
    <div class="headerblock">
        <p id="b1_header"></p>
        <h3 class="head-text" id="b1_sideheader"></h3>
        <button id="b1_button" onclick="bookAppointment()"></button>
    </div>
</div>

<div class="block2">
    <div class="inner-block2">
        <h5 id="b2_header"></h5>
        <h2 id="b2_sideheader"></h2>
        <p id="b2_para"></p>
    </div>
</div>

<div class="block3">
    <p class="blockpara">Coaching Services</p>
    <h1>Create the life you want</h1>
    <div class="imgsection" id="services_container"></div>
</div>

<div class="block4">
    <div class="final-section">
        <img class="block4img" id="b4_image">
    </div>
    <div class="final-section2">
        <h3 id="b4_title"></h3>
        <p id="b4_desc"></p>
        <button class="final-section-button" onclick="bookAppointment()">Book an Appointment</button>
    </div>
</div>

</div>
</main>

<?php include "footerpage.php"; ?>

<script>
var x = new XMLHttpRequest();
x.open("POST", "", true);
x.setRequestHeader("Content-type","application/x-www-form-urlencoded");
x.onload = function(){
    var r = JSON.parse(this.responseText);

    if(r.logout){
        window.location.href = "loginpage.php";
        return;
    }

    document.getElementById("b1_header").innerText = r.content.block1.div1_header;
    document.getElementById("b1_sideheader").innerText = r.content.block1.div1_sideheader;
    document.getElementById("b1_button").innerText = r.content.block1.div1_button;

    document.getElementById("b2_header").innerText = r.content.block2.div2_header;
    document.getElementById("b2_sideheader").innerText = r.content.block2.div2_sideheader;
    document.getElementById("b2_para").innerHTML =
        r.content.block2.div2_para.replace(/\n/g,"<br>");

    document.getElementById("b4_image").src = r.content.block4.image;
    document.getElementById("b4_title").innerText = r.content.block4.imagetitle;
    document.getElementById("b4_desc").innerText = r.content.block4.imgdesc;

    var html = "";
    r.services.forEach(function(s){
        html += `
        <div class="imgblock">
            <img src="${s.img}">
            <h3 class="imgcaption">${s.title}</h3>
            <p>${s.description}</p>
            <p>Start from: <strong>${s.price}</strong></p>
            <button class="imgbutton" onclick="bookAppointment()">
                <h3>Book an Appointment</h3>
            </button>
        </div>`;
    });
    document.getElementById("services_container").innerHTML = html;
};
x.send("ajax=1");

function bookAppointment(){
    window.location.href = "appointment.php";
}

function toggleMenu(){
    document.getElementById("navMenu").classList.toggle("show");
}

window.addEventListener("pageshow", function (event) {
    if (event.persisted) window.location.reload();
});
</script>

</body>
</html>
