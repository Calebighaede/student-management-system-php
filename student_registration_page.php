<? 
include "utility_function.php";
session_start();

$sessionid =$_GET["sessionid"];
$id = $_GET["id"];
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

echo("<link rel=\"stylesheet\" href=\"css/navbar.css\">");
echo("<link rel=\"stylesheet\" href=\"css/student_registration_page.css\">");

echo("
    <nav class=\"navbar\">
        <ul>
            <li><a id=\"home\">Home</a></li>
            <li><a href=\"logout_action.php?sessionid=$sessionid\">Logout</a></li>
        </ul>
    </nav>
");


$sql = "
        select c.course_id, c.course_title, c.credits, s.section_id, s.date_time,
        s.semester, s.enrollment_date,s.seats
        FROM course c
        INNER JOIN section s ON s.course_id = c.course_id
";

$result_array = execute_sql_in_oracle ($sql);
$result = $result_array["flag"];
$cursor = $result_array["cursor"];

if ($result == false){
    display_oracle_error_message($cursor);
    die("Client Query Failed.");
}

echo("
    <div class = \"enroll\">
        <button id=\"enroll\" onclick=\"onClickEnroll()\">Enroll</button>
    </div>
");

echo("
<div  class=\"table_view\">
    <table id=\"registration\">
    <thead>
        <tr>
            <th>Select</th>
            <th>Course ID</th>
            <th>Course Name</th>
            <th>Credits</th>
            <th>Section</th>
            <th>Timings</th>
            <th>Seats Available</th>
            <th>Registration Deadline</th>
        </tr>  
    </thead>
");

$values = oci_fetch_array($cursor);
do {
    if($values == null){
        echo(
            "<tr>
                <td colspan='6'>No Data Found</td>
            </tr>"
        );
    }else{
        $course_id = $values[0];
        $course_title = $values[1];
        $credits = $values[2];
        $section = $values[3];
        $timings = $values[4];
        $deadline = $values[6];
        $seats = $values[7];
        echo("<tr>
                <td><input type=\"checkbox\" name=\"select\" /></td> 
                <td>$course_id</td> 
                <td>$course_title</td> 
                <td>$credits</td> 
                <td>$section</td>
                <td>$timings</td> 
                <td>$seats</td> 
                <td>$deadline</td>
            </tr>"
        );
    }
} while ($values = oci_fetch_array ($cursor));

echo("</table> </div>");

?>

<script type="text/JavaScript">
    
    let role='<?php echo $role ?>'

    document.getElementById("home").onclick = function(){
        if(role == 'user' || role == "user_admin"){
            location.href = "user_page.php?sessionid=<?php echo $sessionid?>&username=<?php echo $username?>&role=<?php echo $role ?>"
        }
    }


    const onClickEnroll = () =>{
        let grid = document.getElementById("registration")
        let checkbox = grid.getElementsByTagName("INPUT")
        let count = 0
        const value = []
        const courses = []
        for (let i = 0; i < checkbox.length; i++) {
            if (checkbox[i].checked) {
                value[count] = i;
                count+=1
            }
            
        }
        if(count == 0){
            alert("select atleast 1 or 3 courses")
        }
        else if(count <= 3 && count>=1){
            for(let i=0;i<value.length;i++){
                let row = checkbox[value[i]].parentNode.parentNode;
                courses[i] = row.cells[1].innerHTML
                
            }
            location.href = "student_registration_action_page.php?sessionid=<?php echo $sessionid?>&username=<?php echo $username?>&id=<?php echo $id?>&role=<?php echo $role ?>&course="+courses
        }else{
                alert("Only 3 or less courses allowed to register")
        }
        
    }

</script>