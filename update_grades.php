<? 
include "utility_function.php";

$sessionid =$_GET["sessionid"];
$username = $_GET["username"];
$session_role = $_GET["role"];

if($session_role == "admin"|| $session_role == "user_admin"){
    verify_session($sessionid);
}
else{
    die("<script> alert('you cannot access this page'); 
    window.history.back(); </script>");
}

if($session_role == "user_admin"){
    $sql = "select id from studentdata where student_name = '$username' ";
    $result_array = execute_sql_in_oracle ($sql);
    $result = $result_array["flag"];
    $cursor = $result_array["cursor"];

    if ($result == false){
        display_oracle_error_message($cursor);
        die("Client Query Failed.");
    }

    $values = oci_fetch_array ($cursor);
    $id = $values[0];

}

echo("<link rel=\"stylesheet\" href=\"css/update_grade.css\">");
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
<div class=\"search\">
    <form method=\"post\">
        <input id=\"name\" type=\"text\" name=\"id\" size=\"8\" maxlength=\"8\" placeholder=\"Enter Student Id\" required>
        <input id=\"section_id\" type=\"text\" name=\"section\" placeholder=\"Enter Section\" required >
        <button id=\"search\" type=\"button\" onclick=\"searchButtonHandler()\">Search</button>
    </form>
</div>
");

$student_id = $_POST['id'];
$section = $_POST['section'];


$sql = "
    select student_id, section_id, course_id , grade 
    from enrollment 
    where student_id = '$student_id' and section_id = '$section'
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
    $course_id = $values[2];
    $grade = $values[3];
}


echo("
    <div class=\"update-grade\">
    <h2>Update Grade</h2>
    <form action=\"update_grades_action.php?sessionid=$sessionid&username=$username&role=$session_role\" method=\"post\">
        Student ID <input readonly id=\"student_id\" type=\"text\" value=\"$student_id\" name=\"student_id\" required/>
        Section ID <input readonly type=\"text\" value=\"$section\" name=\"section\" required/>
        Courser ID <input readonly type=\"text\" value=\"$course_id\" name=\"course_id\" required/>
        Grade <input type=\"text\" value=\"$grade\" name=\"grade\" required/>
        <button id=\"update-grade-button\" onclick=\"onClickSubmit()\" type=\"button\">Submit</button>
    </form>
    </div>

")

?>

<script type="text/Javascript">

    let role = "<?php echo $session_role ?>"
    const id = "<?php echo $id ?>"

    console.log(id)

    const searchButtonHandler = () =>{
        const value = document.getElementById('name').value
        console.log(value)
        
        if(value == id){
            document.getElementById('search').type = "button"
            alert("You dont have permission to edit your grade")
        }else{
            document.getElementById('search').type = "submit"
        }
    }

    document.getElementById("home").onclick = function(){
        location.href = "admin_page.php?sessionid=<?php echo $sessionid?>&username=<?php echo $username?>&role=<?php echo $session_role ?>"
    }

    const onClickSubmit = () => {
        let value = document.getElementById("student_id").value
        if(value.length == 0){
            document.getElementById("update-grade-button").type = "button"
        }
        else{
            document.getElementById("update-grade-button").type = "submit"
        }

    }

</script>