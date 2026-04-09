<?
include "utility_function.php";
session_start();

$sessionid =$_GET["sessionid"];
$username = $_GET["username"];
$role = $_GET["role"];

if($role == "user_admin" || $role == "user"){
    verify_session($sessionid);
}
else{
    die("<script> alert('you cannot access this page'); 
    window.history.go(-1); </script>");
}

verify_session($sessionid, $role);

echo("<link rel=\"stylesheet\" href=\"css/student_info_page.css\">");
echo("<link rel=\"stylesheet\" href=\"css/navbar.css\">");

echo("
    <nav class=\"navbar\">
        <ul>
            <li><a id=\"home\">Home</a></li>
            <li><a href=\"logout_action.php?sessionid=$sessionid\">Logout</a></li>
        </ul>
    </nav>
");


$sql = "
    SELECT u.username, u.first_name, u.last_name, sd.id, u.age, u.address, sd.student_type, sd.status
    FROM users u
    INNER JOIN studentdata sd ON u.username = sd.student_name
    where u.username = '$username'
";

$result_array = execute_sql_in_oracle ($sql);
$result = $result_array["flag"];
$cursor = $result_array["cursor"];

if ($result == false){
    display_oracle_error_message($cursor);
    die("Client Query Failed.");
}

if($values = oci_fetch_array ($cursor)){
    oci_free_statement($cursor);
    $name = $values[0];
    $first_name = $values[1];
    $last_name = $values[2];
    $id = $values[3];
    $age = $values[4];
    $address = $values[5];
    $student_type = $values[6];
    $status = $values[7];
}

echo("
    <div class=\"student-info\">
            <div class=\"left\">
                <div class=\"id\">
                    <label> ID </label> 
                    <h4>$id</h4>
                </div>
                <hr>  
                <div class=\"username\">  
                    <label> User Name </label> 
                    <h4>$name</h4>
                </div>
                <hr>
                <div class=\"firstname\">
                    <label> First Name </label> 
                    <h4>$first_name</h4>
                </div>
                <hr>
                <div class=\"lastname\">
                    <label> Last Name </label> 
                    <h4>$last_name</h4>
                </div>
                <hr>
                <div class=\"age\">
                    <label> Age </label> 
                    <h4>$age</h4>
                </div>
                <hr>
            </div>
            <div class=\"right\">
                <div class=\"address\">
                    <label> Address </label> 
                    <h4>$address</h4>
                </div>
                <hr>
                <div class=\"studenttype\">
                    <label> Student Type </label>
                    <h4>$student_type</h4>
                </div>
                <hr>
                <div class=\"status\">
                    <label> Prohibation Status </label> 
                    <h4>$status</h4>
                </div>
                <hr>
            <div>
    </div>
");

?>



<script type="text/JavaScript">
    
    let role='<?php echo $role ?>'

    document.getElementById("home").onclick = function(){
        if(role == 'user' || role == 'user_admin'){
            location.href = "user_page.php?sessionid=<?php echo $sessionid?>&username=<?php echo $username?>&role=<?php echo $role ?>"
        }
    }

</script>