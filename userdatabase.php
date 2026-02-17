
<?php
session_start();
include "userdb.php";

if (!isset($_SESSION['user'])) {
    header("Location: loginpage.php");
    exit;
}

$role = $_SESSION['role'] ?? 'user';
$userId = $_SESSION['user_id'] ?? 0;
$userName = $_SESSION['user'] ?? 'Unknown';

function logAudit($conn, $userId, $userName, $userRole, $actionType, $tableName, $recordId, $oldValues, $newValues, $description) {
    if (!$userId) return;
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, user_name, user_role, action_type, table_name, record_id, old_values, new_values, description, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $oldStr = $oldValues ? json_encode($oldValues) : null;
    $newStr = $newValues ? json_encode($newValues) : null;
    $stmt->bind_param("issssissss", $userId, $userName, $userRole, $actionType, $tableName, $recordId, $oldStr, $newStr, $description, $ip);
    $stmt->execute();
}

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
        $newId = $stmt->insert_id;

        $newValues = ["name" => $name, "number" => $number, "state" => $state, "country" => $country];
        $description = "User $userName ($role) created a new record: $name in $country, $state";
        logAudit($conn, $userId, $userName, $role, "CREATE", "crudtask", $newId, null, $newValues, $description);

        echo json_encode(["ok" => 1]);
        exit;
    }

    if ($action === "update") {
        if ($role !== "admin" && $role!=="manager"  ) {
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

        $stmtOld = $conn->prepare("SELECT * FROM crudtask WHERE id = ?");
        $stmtOld->bind_param("i", $id);
        $stmtOld->execute();
        $oldValues = $stmtOld->get_result()->fetch_assoc();

        $stmt = $conn->prepare("UPDATE crudtask SET name=?, number=?, state=?, country=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $number, $state, $country, $id);
        $stmt->execute();

        $newValues = ["name" => $name, "number" => $number, "state" => $state, "country" => $country];
        
        $diff = [];
        if($oldValues['name'] !== $name) $diff[] = "Changed name from '".$oldValues['name']."' to '$name'";
        if($oldValues['number'] !== $number) $diff[] = "Changed number from '".$oldValues['number']."' to '$number'";
        if($oldValues['state'] !== $state) $diff[] = "Changed state from '".$oldValues['state']."' to '$state'";
        if($oldValues['country'] !== $country) $diff[] = "Changed country from '".$oldValues['country']."' to '$country'";
        
        $descDiff = count($diff) > 0 ? ": " . implode(", ", $diff) : " (no actual changes)";
        $description = "User $userName ($role) updated record #$id ($name)$descDiff";
        logAudit($conn, $userId, $userName, $role, "UPDATE", "crudtask", $id, $oldValues, $newValues, $description);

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

      
        $stmtOld = $conn->prepare("SELECT * FROM crudtask WHERE id = ?");
        $stmtOld->bind_param("i", $id);
        $stmtOld->execute();
        $oldValues = $stmtOld->get_result()->fetch_assoc();

        $stmt = $conn->prepare("DELETE FROM crudtask WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $description = "User $userName ($role) deleted record #$id (".$oldValues['name'].") from ".$oldValues['country'].", ".$oldValues['state'];
        logAudit($conn, $userId, $userName, $role, "DELETE", "crudtask", $id, $oldValues, null, $description);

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
    <style>
        .form-error{color:red;font-size:13px;margin:4px 0}
    </style>
</head>
<body>
<?php include 'headerpage.php';?>
<div class="firstcrud-container">
    <h2 id='record-header'>Nutrition Records</h2>
    <div class="top-bar">
        <select id="f_country" >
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
                <?php if ($role === "admin" || $role==='manager') { ?><th>Action</th><?php } ?>
            </tr>
        </thead>
        <tbody id="data"></tbody>
    </table>
</div>
<div id="modal" class="modals">
    <div class="modal-box">
        <h3 id='form-header'>Add Record</h3>
        <input type="hidden" id="m_id">
        <input id="m_name" placeholder="Name">
        <div id="err_name" class="form-error"></div>
        <input id="m_number" placeholder="Number">
        <div id="err_number" class="form-error"></div>
        <select id="m_country" style="width:100%">
            <option value="">Select country</option>
        </select>
        <div id="err_country" class="form-error"></div>
        <select id="m_state" style="width:100%" disabled>
            <option value="">Select state</option>
        </select>
        <div id="err_state" class="form-error"></div>
        <div id="record-buttons">
            <button id='save-btn' onclick="submitForm()">Save</button>
            <button id='cancel-btn' onclick="closeModal()">Cancel</button>
        </div>
    </div>
</div>
<div id="confirm" class="modals">
    <div class="confirm-box">
        <p>Are you sure want to delete this record?</p>
        <button onclick="confirmDelete()">Yes</button>
        <button onclick="closeConfirm()">No</button>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    var userRole = "<?php echo $role; ?>";
    const countryStates={
        India:["Andhra Pradesh","Telangana","Kerala","Tamil Nadu","Karnataka"],
        Japan:["Tokyo","Kanto","Osaka","Shinjuku"],
        USA:["Texas","California","Florida","Dallas"],
        Australia:["Victoria","Tasmania"],
        Germany:["Berlin","Saarland"],
        UK:["Scotland"]
    }
    let deleteId=null
    function ajax(d,cb){
        let x=new XMLHttpRequest()
        x.open("POST","",true)
        x.setRequestHeader("Content-Type","application/x-www-form-urlencoded")
        x.onload=()=>cb(JSON.parse(x.responseText))
        x.send(d)
    }
    function fetchData(){
        let c=$("#f_country").val()||""
        let s=$("#f_state").val()||""
        ajax("action=fetch&country="+encodeURIComponent(c)+"&state="+encodeURIComponent(s),render)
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
${userRole==="admin" || userRole==="manager" ? `
<td>
<button onclick='edit(${JSON.stringify(v)})'>Edit</button>
${userRole==="admin" ? `<button onclick='askDelete(${v.id})'>Delete</button>` : ``}
</td>` : ``}

</tr>`).join("")
}
    function loadCountries(){
        Object.keys(countryStates).forEach(c=>{
            $("#f_country,#m_country").append(new Option(c,c))
        })
    }
    function loadStates(select,country){
        select.empty().append(new Option(select.attr("id").includes("f_")?"Filter by state":"Select state",""))
        if(countryStates[country]){
            countryStates[country].forEach(s=>{
                select.append(new Option(s,s))
            })
        }
    }
    $(document).ready(function(){
        loadCountries()
        $("#f_country,#f_state").select2({
            width: '220px'
        });

        $("#m_country,#m_state").select2({
            dropdownParent: $("#modal"),
            width: '100%'
        });

        $("#f_country").on("change",function(){
            let v=$(this).val()
            if(v){
                $("#f_state").prop("disabled",false)
                loadStates($("#f_state"),v)
            }else{
                $("#f_state").prop("disabled",true).val("").trigger("change")
            }
            fetchData()
        })
        $("#f_state").on("change",function(){fetchData()})
        $("#m_country").on("change",function(){
            let v=$(this).val()
            if(v){
                $("#m_state").prop("disabled",false)
                loadStates($("#m_state"),v)
            }else{
                $("#m_state").prop("disabled",true).val("").trigger("change")
            }
        })
        fetchData()
    })
    function openModal(){
        m_id.value=""
        m_name.value=""
        m_number.value=""
        $("#m_country").val("").trigger("change")
        $("#m_state").val("").trigger("change").prop("disabled",true)
        err_name.innerText=""
        err_number.innerText=""
        err_country.innerText=""
        err_state.innerText=""
        modal.style.display="flex"
    }
    function closeModal(){modal.style.display="none"}
    function edit(d){
        openModal()
        m_id.value=d.id
        m_name.value=d.name
        m_number.value=d.number
        $("#m_country").val(d.country).trigger("change")
        $("#m_state").prop("disabled",false)
        loadStates($("#m_state"),d.country)
        $("#m_state").val(d.state).trigger("change")
    }
    function submitForm(){
        err_name.innerText=""
        err_number.innerText=""
        err_country.innerText=""
        err_state.innerText=""
        let name=m_name.value.trim()
        let number=m_number.value.trim()
        let state=$("#m_state").val()||""
        let country=$("#m_country").val()||""
        let valid=true
        if(!name){
            err_name.innerText="Name required";valid=false
        }
        if(!number){
            err_number.innerText="Number required";valid=false
        }
        if(!country){
            err_country.innerText="Country required";valid=false
        }
        if(!state){
            err_state.innerText="State required";valid=false
        }
        if(!valid) return
        let action=m_id.value?"update":"create"
        ajax(`action=${action}&id=${m_id.value}&name=${encodeURIComponent(name)}&number=${encodeURIComponent(number)}&state=${encodeURIComponent(state)}&country=${encodeURIComponent(country)}`,()=>{
            closeModal()
            fetchData()
        })
    }
    function askDelete(id){
        deleteId=id
        document.getElementById('confirm').style.display='flex'
    }
    function confirmDelete(){
        ajax("action=delete&id="+deleteId,()=>{
            document.getElementById('confirm').style.display='none'
            fetchData()
        })
    }
    function closeConfirm(){
        document.getElementById('confirm').style.display='none'
    }
</script>
</body>
</html>