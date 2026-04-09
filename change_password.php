<? 
include "utility_function.php";

$username = $_GET["username"];
$sessionid =$_GET["sessionid"];
$role = $_GET["role"];

verify_session($sessionid);

echo("<link rel=\"stylesheet\" href=\"css/change_password.css\">");

echo("<div class=\"change_password\">
        <form method=\"post\" action=\"change_password_action.php?username=$username&sessionid=$sessionid&role=$role\">
            Old Password <input type=\"password\" required name=\"oldpassword\"> <br>
            New Password <input type=\"password\" required name=\"newpassword\"> <br>
            Conform Password <input type=\"password\" required name=\"conformpassword\"> <br>
            <button type=\"submit\">Submit</button>
        </form>
    </div>"
);

?>