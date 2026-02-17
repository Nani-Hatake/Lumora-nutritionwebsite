<?php
session_start();



header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>
<?php
session_start();
include "userdb.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  header("Content-Type: application/json");
    $errors = [];

    $name = trim($_POST['username'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $repassword = $_POST['repassword'] ?? "";

    if ($name === "") {
        $errors["username"] = "Name is required";
    }

    if ($email === "") {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format";
    }

    if ($password === "") {
        $errors["password"] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters";
    }

    if ($repassword === "") {
        $errors["repassword"] = "Confirm password is required";
    } elseif ($password !== $repassword) {
        $errors["repassword"] = "Passwords do not match";
    }

    if ( !$dberror && empty($errors)) {

        $stmt = mysqli_prepare($conn, "SELECT id FROM signupusers WHERE email=?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if (mysqli_fetch_assoc($res)) {
            $errors["email"] = "Email already registered";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO signupusers(name,email,password) VALUES(?,?,?)");
            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hash);
            mysqli_stmt_execute($stmt);
            echo json_encode(["success" => true,
        'redirect'=>'loginpage.php'
        ]);
            exit;
        }
    }

    if ($db_error) {
        $errors["server"] = $db_error;
    }

    echo json_encode($errors);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="loginpage.css">
     <link rel="stylesheet" href="signup.css">
<title>Signup</title>
</head>
<body>

<div class="div-form">
<form id="signupForm">

<div id="swap-form">
<h2>Signup</h2>
<h2><a href="loginpage.php">Sign-In</a></h2>
</div>


<input type="text" name="username" placeholder="Name">
<p id="nameError" style="color:red"></p><br><br>

<input type="email" name="email" placeholder="Email">
<p id="emailError" style="color:red"></p><br><br>

<input type="password" name="password" placeholder="Password">
<p id="passwordError" style="color:red"></p><br><br>

<input type="password" name="repassword" placeholder="Confirm Password">
<p id="repasswordError" style="color:red"></p><br><br>
<p id="serverError" style="color:red"></p>

<div class="btn-wrap">
<button id="login-button">Signup</button>
</div>

</form>

</div>
<div id="db_error">
    <h2 id="dberror">
        <?php
        if($db_error){
    echo $db_error;
        }
    ?>
    </h2>
</div>
<script>
document.getElementById("signupForm").onsubmit = function(e){
e.preventDefault();

nameError.innerText = "";
emailError.innerText = "";
passwordError.innerText = "";
repasswordError.innerText = "";
serverError.innerText = "";

var r = new XMLHttpRequest();
r.open("POST", "signup.php", true);
r.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

r.onload = function(){
var res = JSON.parse(this.responseText);

if(res.success){
window.location.href = res.redirect;
return;
}

if(res.username) {
    nameError.innerText = res.username;
}
if(res.email){
     emailError.innerText = res.email;
}
if(res.password){ 
    passwordError.innerText = res.password;
}
if(res.repassword){
    repasswordError.innerText = res.repassword;
}
    if(res.server){
         serverError.innerText = res.server;
    }
};

var data =
"username=" + encodeURIComponent(signupForm.username.value) +
"&email=" + encodeURIComponent(signupForm.email.value) +
"&password=" + encodeURIComponent(signupForm.password.value) +
"&repassword=" + encodeURIComponent(signupForm.repassword.value);
"&username="+encodeURIComponent(signupForm.username.value);

r.send(data);
};
</script>

</body>
</html>




