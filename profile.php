<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: loginpage.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>

<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Content-Type: application/json");

    if (!isset($_SESSION["user"])) {
        echo json_encode(["error" => "Not logged in"]);
        exit;
    }

    echo json_encode([
        "name" => $_SESSION["user"],
        "email" => $_SESSION["email"]
    ]);
    exit;
}


?>


<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
<link rel="stylesheet" href="profile.css">
<link rel="stylesheet" href="mainpage.css">
</head>
<body>
<?php include 'headerpage.php' ?>

<div id="header_div"><h1 id="profile_heading">WELCOME <?php echo  strtoupper($_SESSION['user']) ; ?>!</h1></div>
<div class="profile-box">
    <img src="https://cdn-icons-png.flaticon.com/128/1144/1144760.png" id="profile-image">
   <div id="profile-div">
    <h2 id='name' >Name :faf</h2>
    <h2 id='email'>Email:</h2>
    <a href="logout.php"><button id='profile-button'>Logout</button></a>
   </div>
</div>
<?php include "footerpage.php"  ?>
</body>
<script>
var x = new XMLHttpRequest();
x.open("POST", "profile.php", true);
x.onload = function () {
    var r = JSON.parse(this.responseText);
    if (r.error) {
        window.location.href = "loginpage.php";
        return;
    }
    document.getElementById("name").innerText = 
    'Username : '+r.name;
    document.getElementById("email").innerText = 'Email : ' +r.email;
    
};
x.send();

document.getElementById("logoutBtn").onclick = function () {
    var l = new XMLHttpRequest();
    l.open("POST", "logout.php", true);
    l.onload = function () {
        window.location.href = "loginpage.php";
    };
    l.send();
};
</script>


<script>
    function toggleMenu() {
      document.getElementById("navMenu").classList.toggle("show");
    }
  </script>


<script>
window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>

</html>






