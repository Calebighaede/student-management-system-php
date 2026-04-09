<?
    include "utility_function.php";

    $sessionid =$_GET["sessionid"];
    $username = $_GET["username"];
    $role = $_GET["role"];

    if($role == "user_admin"){
        verify_session($sessionid);
    }
    else{
        die("<script> alert('you cannot access this page'); 
        window.history.go(-1); </script>");
    }

    echo("<link rel=\"stylesheet\" href=\"css/user_admin_page.css\">");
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
    <div class=\"user_admin\">
        <button onclick=\"window.location.href = 'user_page.php?sessionid=$sessionid&username=$username&role=$role';\">User</button>
        <button onclick=\"window.location.href = 'admin_page.php?sessionid=$sessionid&username=$username&role=$role';\">Admin</button>
    </div>"
    );
?>