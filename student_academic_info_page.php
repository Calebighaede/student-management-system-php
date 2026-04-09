<?
include "utility_function.php";
session_start();

$sessionid =$_GET["sessionid"];
$username = $_GET["username"];
$student_id = $_GET["id"];
$role = $_GET["role"];

$grades = array();
$credits = 0;
$total = 0;
$grade_values = array(
    "A" => 10,
    "B" => 8,
    "C" => 6,
    "D" => 4,
    "F" => 2
);

if($role == "user_admin" || $role == "user"){
    verify_session($sessionid);
}
else{
    die("<script> alert('you cannot access this page'); 
    window.history.go(-1); </script>");
}

verify_session($sessionid, $role);

echo("<link rel=\"stylesheet\" href=\"css/student_academic_info_page.css\">");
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
    SELECT e.course_id, e.section_id, e.grade, c.course_title, c.credits
    FROM enrollment e
    INNER JOIN course c ON c.course_id = e.course_id
    where e.student_id = '$student_id' and e.grade IN ('A', 'B', 'C', 'D')
";

$result_array = execute_sql_in_oracle ($sql);
$result = $result_array["flag"];
$cursor = $result_array["cursor"];

if ($result == false){
    display_oracle_error_message($cursor);
    die("Client Query Failed.");
}

echo("
    <h1>Completed Courses</h1>
    <div class=\"academic-info\">
        <div class=\"completed-courses\">
            <table class=\"finished\">
                <thead>
                    <tr>
                        <th>Course ID</th>
                        <th>Course Title</th>
                        <th>Section</th>
                        <th>Grade</th>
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
        $course_title = $values[3];
        $section = $values[1];
        $grade = $values[2];
        $grades[] = $values[2];
        $credits += $values[4];
        $total += ($grade_values[$values[2]]*$values[4]);
        echo("<tr>
                <td>$course_id</td> 
                <td>$course_title</td> 
                <td>$section</td>
                <td>$grade</td> 
            </tr>"
        );
    }
} while ($values = oci_fetch_array ($cursor));
echo("</table> </div>");

$cgpa = $total / $credits;

echo("
    <div class=\"grade-card\"> 
        <h2> CGPA </h2>
        <h1>$cgpa/10</h1>
    </div> 
  
    </div>
");


$sql1 = "
    SELECT e.course_id, e.section_id, c.course_title, c.credits, s.semester, s.section_id
    FROM enrollment e
    INNER JOIN course c ON c.course_id = e.course_id
    INNER JOIN section s ON s.course_id = c.course_id
    where e.student_id = '$student_id' and e.grade ='N'
";


$result_array1 = execute_sql_in_oracle ($sql1);
$result1 = $result_array1["flag"];
$cursor1 = $result_array1["cursor"];

if ($result1 == false){
    display_oracle_error_message($cursor);
    die("Client Query Failed.");
}


echo("
    <h1>Registerd Courses</h1>
    <div class=\"current-courses\">
            <table class=\"current\">
                <thead>
                    <tr>
                        <th>Section ID</th>
                        <th>Course ID</th>
                        <th>Course Title</th>
                        <th>Section</th>
                        <th>Credits</th>
                        <th>Year</th>
                    </tr>  
                </thead>  
");

$values1 = oci_fetch_array($cursor1);
do {
    if($values1 == null){
        echo(
            "<tr>
                <td colspan='6'>No Data Found</td>
            </tr>"
        );
    }else{
        $course_id = $values1[0];
        $course_title = $values1[2];
        $section = $values1[1];
        $credit = $values1[3];
        $year = $values1[4];
        $section = $values1[5];
        echo("<tr>
                <td>$section</td>
                <td>$course_id</td> 
                <td>$course_title</td> 
                <td>$section</td>
                <td>$credit</td> 
                <td>$year</td>
            </tr>"  
        );
    }
} while ($values1 = oci_fetch_array ($cursor1));
echo("</table> </div>");

?>



<script type="text/JavaScript">
    
    let role='<?php echo $role ?>'

    document.getElementById("home").onclick = function(){
        if(role == 'user' || role == 'user_admin'){
            location.href = "user_page.php?sessionid=<?php echo $sessionid?>&username=<?php echo $username?>&role=<?php echo $role ?>"
        }
    }

</script>