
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
include "userdb.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Content-Type: application/json");

    if ($_POST["action"] === "fetch") {
        $email = $_SESSION["email"];
        $res = mysqli_query($conn,"SELECT * FROM appointments WHERE user_email='$email'");
        $rows = [];
        while ($r = mysqli_fetch_assoc($res)) {
            $rows[] = $r;
        }
        echo json_encode($rows);
        exit;
    }

    if ($_POST["action"] === "add") {
        if (!$_POST["service"] || !$_POST["date"] || !$_POST["time"]) {
            echo json_encode(["error"=>"All fields required"]);
            exit;
        }

        $email = $_SESSION["email"];
        mysqli_query(
            $conn,
            "INSERT INTO appointments(user_email,service,date,time)
             VALUES('$email','$_POST[service]','$_POST[date]','$_POST[time]')"
        );

        echo json_encode(["success"=>true]);
        exit;
    }

    if ($_POST["action"] === "delete") {
        mysqli_query($conn,"DELETE FROM appointments WHERE id=$_POST[id]");
        echo json_encode(["success"=>true]);
        exit;
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="appointment.css">
  <link rel="stylesheet" href="mainpage.css">
</head>

<body>

<?php include "headerpage.php"; ?>

<div class="container">

    <div class="block11">
        <h1>Book Your Appointment</h1>
        <p>Start your wellness journey with personalized health coaching</p>
    </div>

    <div class="block44">

        <div class="form-box">
            <h2>Book Appointment</h2>

            <label>Service</label>
            <select id="service">
                <option>Personalized Nutrition Plan</option>
                <option>Weight Management Counseling</option>
            </select>

            <label>Date</label>
            <input type="date" id="date">

            <label>Time</label>
            <input type="time" id="time">
<p id='fields'>  </p>
            <button onclick="addAppointment()">Confirm Appointment</button>
        </div>

        <div class="history-box">
            <h2>Your Appointments</h2>
            <div id="history"></div>
            
        </div>
  


    </div>
</div>


<script>
function loadAppointments(){
    var x = new XMLHttpRequest();
    x.open("POST","appointment.php",true);
    x.onload = function(){
        var d = JSON.parse(this.responseText);
        document.getElementById("history").innerHTML = "";
        d.forEach(function(a){
            document.getElementById("history").innerHTML +=
            "<div><span>"+a.date+" "+a.time+"</span> "+a.service+
            " <button onclick='del("+a.id+")'>Delete</button></div>";
        });
    };
    var f = new FormData();
    f.append("action","fetch");
    x.send(f);
}

function addAppointment(){
    var x = new XMLHttpRequest();
    x.open("POST","appointment.php",true);
    x.onload = function(){
let data=JSON.parse(this.responseText)
if(data.error){
       document.getElementById('fields').innerText=data.error
} 
       loadAppointments();
    };
    var f = new FormData();
    f.append("action","add");
    f.append("service",service.value);
    f.append("date",date.value);
    f.append("time",time.value);
    x.send(f);
}

function del(id){
    var x = new XMLHttpRequest();
    x.open("POST","appointment.php",true);
    x.onload = function(){
        loadAppointments();
    };
    var f = new FormData();
    f.append("action","delete");
    f.append("id",id);
    x.send(f);
}

loadAppointments();
</script>

<script>
    function toggleMenu() {
      document.getElementById("navMenu").classList.toggle("show");
    }
  </script>
</body>

</html>


