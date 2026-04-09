<? 
    include "utility_function.php";

    $sessionid =$_GET["sessionid"];
    $username = $_GET["username"];
    $session_role = $_GET["role"];

    $student_id = $_POST["student_id"];
    $section = $_POST["section"];
    $course_id = $_POST["course_id"];
    $grade = strtoupper($_POST["grade"]);

    
    if($session_role == "admin" || $session_role == "user_admin"){
        verify_session($sessionid);
    }
    else{
        die("<script> alert('you cannot access this page'); 
        window.history.back(); </script>");
    }
    
    $sql = "update enrollment set grade='$grade' where student_id='$student_id' and section_id='$section' ";

    $result_array = execute_sql_in_oracle ($sql);
    $result = $result_array["flag"];
    $cursor = $result_array["cursor"];


    if ($result == false){
        display_oracle_error_message($cursor);
        die("Client Query Failed.");
    }else{
        header("Location:update_grades.php?sessionid=$sessionid&username=$username&role=$session_role");
    }
?>