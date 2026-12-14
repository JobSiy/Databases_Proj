
<?php
    require "db_proj.php";
    session_start();
    
    if (isset($_POST["employee_login"])) {
        if(!isset($_POST["username"]) || !isset($_POST["password"])){
            session_destroy();
            header("Location:employee_login.php");
        }
        if (authenticate_employee($_POST["username"], $_POST["password"]) ==1) {
            $_SESSION["employee_username"]=$_POST["username"];
            header("LOCATION:employee_main.php");
            return;
        } else {
            echo "<p style='color:red'>";
            echo "incorrect username and password</p>";
        }
    }
?>

<form action="employee_login.php" method="post">
<label>Username</label>
<input type="text" name="username">
<p></p>
<label>Password</label>
<input type="password" name="password">
<p></p>
<input type="submit" name="employee_login"
value="login">
<p></p>
</form>
