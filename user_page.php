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

$sql = "
    Select id from studentdata where student_name = '$username'
";

$result_array = execute_sql_in_oracle ($sql);
$result = $result_array["flag"];
$cursor = $result_array["cursor"];

if ($result == false){
    display_oracle_error_message($cursor);
    die("Client Query Failed.");
}

$values = oci_fetch_array($cursor);
$id = $values[0];

echo("<link rel=\"stylesheet\" href=\"css/user_page.css\">");
echo("<link rel=\"stylesheet\" href=\"css/navbar.css\">");

echo("
    <nav class=\"navbar\">
        <ul>
            <li><a id=\"home\">Home</a></li>
            <li><a href=\"logout_action.php?sessionid=$sessionid\">Logout</a></li>
        </ul>
    </nav>
");
echo("
    <div class=\"student-page\">
        <a href='student_info_page.php?sessionid=$sessionid&username=$username&role=$role'><p>Student Info</p></a>
        <a href='student_academic_info_page.php?sessionid=$sessionid&username=$username&id=$id&role=$role'><p>Academic Info</p></a>
        <a href='student_registration_page.php?sessionid=$sessionid&username=$username&id=$id&role=$role'><p>Registration</p></a>
    </div>

");


?>


<script type="text/JavaScript">
    
    let role='<?php echo $role ?>'

    document.getElementById("home").onclick = function(){
        if(role == 'user_admin'){
            location.href = "user_admin_page.php?sessionid=<?php echo $sessionid?>&username=<?php echo $username?>&role=<?php echo $role ?>"
        }
    }
</script>