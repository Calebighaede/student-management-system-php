<? 
    include "utility_function.php";


    $newpassword = $_POST["newpassword"];
    $username = $_GET["username"];
    $sessionid = $_GET["sessionid"];
    $role = $_GET["role"];


    $sql = "update users set password = '$newpassword' where username = '$username'";
    $result_array = execute_sql_in_oracle ($sql);

    $result = $result_array["flag"];
    $cursor = $result_array["cursor"];

    if($result == true){
        if($role == 'user'){
            header("Location:user_page.php?username=$username&sessionid=$sessionid&role=$role");
        }
        else if($role == 'user_admin'){
            header("Location:user_admin_page.php?username=$username&sessionid=$sessionid&role=$role");
        }
        else{
          header("Location:admin_page.php?username=$username&sessionid=$sessionid&role=$role");
        }
    }else{
        echo("<B>Update Failed.</B> <BR />");
        display_oracle_error_message($cursor);
    }
?>
