
<?php
session_start();
include "userdb.php";

if (!isset($_SESSION['user'])) {
    header("Location: loginpage.php");
    exit;
}

$role = $_SESSION['role'] ?? 'user';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Content-Type: application/json");
    $action = $_POST["action"] ?? "";

    if ($action === "fetch") {
        $state = trim($_POST["state"] ?? "");
        $country = trim($_POST["country"] ?? "");

        if ($country === "" && $state === "") {
            $stmt = $conn->prepare("SELECT * FROM crudtask ORDER BY id DESC");
        } elseif ($country !== "" && $state === "") {
            $stmt = $conn->prepare("SELECT * FROM crudtask WHERE country=? ORDER BY id DESC");
            $stmt->bind_param("s", $country);
        } elseif ($country !== "" && $state !== "") {
            $stmt = $conn->prepare("SELECT * FROM crudtask WHERE country=? AND state=? ORDER BY id DESC");
            $stmt->bind_param("ss", $country, $state);
        } else {
            echo json_encode([]);
            exit;
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        exit;
    }

    if ($action === "create") {
        if ($role !== "admin") {
            echo json_encode(["error" => "Access denied"]);
            exit;
        }

        $name = trim($_POST["name"] ?? "");
        $number = trim($_POST["number"] ?? "");
        $state = trim($_POST["state"] ?? "");
        $country = trim($_POST["country"] ?? "");

        if ($name === "" || $number === "" || $state === "" || $country === "") {
            echo json_encode(["error" => "Required fields missing"]);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO crudtask (name,number,state,country) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $number, $state, $country);
        $stmt->execute();

        echo json_encode(["ok" => 1]);
        exit;
    }

    if ($action === "update") {
        if ($role !== "admin") {
            echo json_encode(["error" => "Access denied"]);
            exit;
        }

        $id = (int)($_POST["id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $number = trim($_POST["number"] ?? "");
        $state = trim($_POST["state"] ?? "");
        $country = trim($_POST["country"] ?? "");

        if ($id <= 0) {
            echo json_encode(["error" => "Invalid id"]);
            exit;
        }

        $stmt = $conn->prepare("UPDATE crudtask SET name=?, number=?, state=?, country=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $number, $state, $country, $id);
        $stmt->execute();

        echo json_encode(["ok" => 1]);
        exit;
    }

    if ($action === "delete") {
        if ($role !== "admin") {
            echo json_encode(["error" => "Access denied"]);
            exit;
        }

        $id = (int)($_POST["id"] ?? 0);
        if ($id <= 0) {
            echo json_encode(["error" => "Invalid id"]);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM crudtask WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        echo json_encode(["ok" => 1]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Nutrition Records</title>
<link rel="stylesheet" href="mainpage.css">
<link rel="stylesheet" href="addclientinfo.css">
<link rel="stylesheet" href="popup.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body>
<?php include 'headerpage.php';?>

<div class="firstcrud-container">
<h2>Nutrition Records</h2>
<div class="top-bar">
<select id="f_country">
<option value="">Filter by country</option>
</select>
<select id="f_state" disabled>
<option value="">Filter by state</option>
</select>
<?php if ($role === "admin") { ?>
<button onclick="openModal()">Add Record</button>
<?php } ?>
</div>
</div>

<div class="crud-container">
<table>
<thead>
<tr>
<th>Name</th>
<th>Number</th>
<th>Country</th>
<th>State</th>
<?php if ($role === "admin") { ?><th>Action</th><?php } ?>
</tr>
</thead>
<tbody id="data"></tbody>
</table>
</div>

<script>
var userRole = "<?php echo $role; ?>";

function ajax(d,cb){
let x=new XMLHttpRequest()
x.open("POST","",true)
x.setRequestHeader("Content-Type","application/x-www-form-urlencoded")
x.onload=()=>cb(JSON.parse(x.responseText))
x.send(d)
}

function fetchData(){
ajax("action=fetch",render)
}

function render(list){
if(!list.length){
data.innerHTML="<tr><td colspan='5' style='text-align:center'>No records found</td></tr>"
return
}

data.innerHTML=list.map(v=>`
<tr>
<td>${v.name}</td>
<td>${v.number}</td>
<td>${v.country}</td>
<td>${v.state}</td>
${userRole==="admin" ? `
<td>
<button onclick='edit(${JSON.stringify(v)})'>Edit</button>
<button onclick='askDelete(${v.id})'>Delete</button>
</td>` : ``}
</tr>`).join("")
}

document.addEventListener("DOMContentLoaded",fetchData)
</script>

</body>
</html>
