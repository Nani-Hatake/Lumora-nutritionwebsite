


<?php
session_start();
include "userdb.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_SESSION['user'])) {
    header("Location: main.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    header("Content-Type: application/json");

    if (!$conn) {
        echo json_encode(["error" => "Database connection failed"]);
        exit;
    }

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $errors = [];

    if ($email === "") {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format";
    }

    if ($password === "") {
        $errors["password"] = "Password is required";
    }

    if (!empty($errors)) {
        echo json_encode($errors);
        exit;
    }

    $stmt = mysqli_prepare($conn, "SELECT id, name, email, password, role FROM signupusers WHERE email=?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($res)) {

        if (password_verify($password, $row["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $row["id"];
            $_SESSION["user"] = $row["name"];
            $_SESSION["email"] = $row["email"];
            $_SESSION["role"] = $row["role"];

            echo json_encode([
                "success" => true,
                "redirect" => "main.php"
            ]);
            exit;

        } else {
            echo json_encode(["password" => "Wrong password"]);
            exit;
        }

    } else {
        echo json_encode(["email" => "User not found"]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="loginpage.css">
<title>Login</title>
</head>
<body>

<div class="div-form">
<form id="loginForm">
    <div id="swap-form">
        <h2>Sign-In</h2>
        <h2><a href="signup.php">Signup</a></h2>
    </div>

    <input type="email" name="email" placeholder="Email">
    <p id="emailError" style="color:red"></p><br><br>

    <input type="password" name="password" placeholder="Password">
    <p id="passwordError" style="color:red"></p>
    <p id="serverError" style="color:red"></p>

    <button id="login-button" type="submit">Login</button>
</form>
</div>

<script>
document.getElementById("loginForm").onsubmit = function(e) {

    e.preventDefault();

    document.getElementById("emailError").innerText = "";
    document.getElementById("passwordError").innerText = "";
    document.getElementById("serverError").innerText = "";

    var x = new XMLHttpRequest();
    x.open("POST", "loginpage.php", true);

    x.onload = function () {
        if (this.status === 200) {

            try {
                var r = JSON.parse(this.responseText);

                if (r.success) {
                    window.location.href = r.redirect;
                    return;
                }

                if (r.email) document.getElementById("emailError").innerText = r.email;
                if (r.password) document.getElementById("passwordError").innerText = r.password;
                if (r.error) document.getElementById("serverError").innerText = r.error;

            } catch (e) {
                document.getElementById("serverError").innerText = "Invalid server response";
            }
        }
    };

    x.send(new FormData(document.getElementById("loginForm")));
};
</script>

</body>
</html>
