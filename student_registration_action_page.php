<? 
include "utility_function.php";
session_start();

$sessionid =$_GET["sessionid"];
$student_id = $_GET["id"];
$username = $_GET["username"];
$role = $_GET["role"];
$courses = explode(",",$_GET["course"]);

if($role == "user_admin" || $role == "user"){
    verify_session($sessionid);
}
else{
    die("<script> alert('you cannot access this page'); 
    window.history.go(-1); </script>");
}

verify_session($sessionid, $role);

$prereqs = array();
$sections = array();

$flag = 0;

foreach($courses as $course){

    $sql = "
        select course_id from enrollment where course_id='$course' and student_id='$student_id'
    ";

    $result_array = execute_sql_in_oracle ($sql);
    $result = $result_array["flag"];
    $cursor = $result_array["cursor"];

    if($result == false){
        display_oracle_error_message($cursor);
        die("Client Query Failed.");
    }

    $value = oci_fetch_array($cursor);

    if($value == null){

        $sql1 = "
            Select prerequisite_id, course_id 
            from prerequisite
            where course_id = '$course'
        ";
        $result_array1 = execute_sql_in_oracle ($sql1);
        $result1 = $result_array1["flag"];
        $cursor1 = $result_array1["cursor"];

        if($result1 == false){
            display_oracle_error_message($cursor1);
            die("Client Query Failed.");
        }

        $prereqs[] = oci_fetch_array($cursor1);


        $sql2 = "
            select seats, section_id from section where seats != 0 and course_id = '$course'
        ";

        $result_array2 = execute_sql_in_oracle ($sql2);
        $result2 = $result_array2["flag"];
        $cursor2 = $result_array2["cursor"];

        if($result2 == false){
            display_oracle_error_message($cursor2);
            die("Client Query Failed.");
        }
        $available_seats = oci_fetch_array($cursor2);
        if($available_seats == null){
            echo("
                Seats where not available for this course {$course}</br>
            ");
            $flag = 1;
        }else{
            $sections[] = $available_seats[1];
        }

    }
    else{
        echo("
                You have already taken this course {$value[0]}</br>
        ");
        $flag = 1;
    }

}

foreach($prereqs as $prereq){
    if($prereq != null){
        $prereq_id = $prereq[0];
        $course_id = $prereq[1];

        echo("
                You have to take this course {$prereq_id} before taking this course {$course_id}
        ");
        $flag = 1;
    }
}

if($flag == 0){
    for($i = 0; $i<count($courses); $i++){
        $sql = "insert into enrollment(student_id, section_id, course_id, grade) values ('$student_id', '$sections[$i]', '$courses[$i]', 'N')";

        $result_array = execute_sql_in_oracle ($sql);
        $result = $result_array["flag"];
        $cursor = $result_array["cursor"];

        if($result == false){
            display_oracle_error_message($cursor);
            die("Client Query Failed.");
        }
    }
    header("Location:student_registration_page.php?sessionid=$sessionid&username=$username&id=$student_id&role=$role");
}else{
    echo("
        <button onclick= \"window.location.href='student_registration_page.php?sessionid=$sessionid&username=$username&id=$student_id&role=$role'\"> Go Back </button>
    ");
}



?>