<?
include "utility_function.php";

// Get the client id and password and verify them
$username = $_POST["username"];
$password = $_POST["password"];

$sql = "select * from users where username='$username'
        and password ='$password'";

$result_array = execute_sql_in_oracle ($sql);
$result = $result_array["flag"];
$cursor = $result_array["cursor"];

if ($result == false){
  display_oracle_error_message($cursor);
  die("Client Query Failed.");
}

if($values = oci_fetch_array ($cursor)){
  oci_free_statement($cursor);

  $role = $values[6];

  $sessionid = md5(uniqid(rand()));

  $sql = "insert into usersession (session_id, username, session_date) values ('$sessionid', '$username', sysdate)";

  $result_array = execute_sql_in_oracle ($sql);
  $result = $result_array["flag"];
  $cursor = $result_array["cursor"];

  if($result == true){
    $session['username'] = $username;
    $session['session_id'] = $sessionid;
    $_SESSION['role'] = $role;

    if($username == $password){
      header("Location:change_password.php?username=$username&sessionid=$sessionid&role=$role");
    }
    else{
      if($role == 'user'){
          header("Location:user_page.php?username=$username&sessionid=$sessionid&role=$role");
      }
      else if($role == 'user_admin'){
          header("Location:user_admin_page.php?username=$username&sessionid=$sessionid&role=$role");
      }
      else{
        header("Location:admin_page.php?username=$username&sessionid=$sessionid&role=$role");
      }
    }

  }
  else{
    display_oracle_error_message($cursor);
    die("Failed to create a new session");
  }
  
}
else { 
  // client username not found
  die ("<script> 
          alert('User/password are not correct please try again');
          self.location = 'login.html' 
        </script>");
} 
?>