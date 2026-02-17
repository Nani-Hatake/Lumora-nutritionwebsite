

<?php
session_start();
include "userdb.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: loginpage.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "fetch") {
    header("Content-Type: application/json");

    $result = mysqli_query($conn, "SELECT * FROM audit_logs ORDER BY created_at DESC");

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Audit Logs</title>
<link rel='stylesheet' href='auditlog.css'>
<link rel='stylesheet' href='mainpage.css'>
</head>
<body>

<?php include 'headerpage.php'; ?>

<div class="container">
    <h2 id='auditlog-logo'>Audit Logs</h2>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody id="auditData"></tbody>
        </table>
    </div>
</div>

<script>
function fetchLogs() {
    const x = new XMLHttpRequest();
    x.open("POST", "", true);
    x.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    x.onload = function () {
        const data = JSON.parse(this.responseText);
        renderLogs(data);
    };
    x.send("action=fetch");
}

function renderLogs(list) {
    const tbody = document.getElementById("auditData");

    if (!list.length) {
        tbody.innerHTML = "<tr><td colspan='5' style='text-align:center'>No logs found</td></tr>";
        return;
    }

    tbody.innerHTML = list.map(log => `
        <tr>
            <td>${log.user_name}</td>
            <td><span class="badge role-${log.user_role}">${log.user_role.toUpperCase()}</span></td>
            <td><span class="badge ${log.action_type}">${log.action_type.toUpperCase()}</span></td>
            <td>${log.description}</td>
            <td>${log.created_at}</td>
        </tr>
    `).join("");
}

document.addEventListener("DOMContentLoaded", fetchLogs);
</script>

</body>
</html>
