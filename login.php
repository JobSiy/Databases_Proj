
<?php
    require "db_proj.php";
    session_start();
     if (isset($_POST["register"])) {
        header("LOCATION:register.php");
     }
    if (isset($_POST["login"])) {
        if(!isset($_POST["username"]) || !isset($_POST["password"])){
            session_destroy();
            header("Location: login.php");
        }
        if (authenticate($_POST["username"], $_POST["password"]) ==1) {
            $_SESSION["username"]=$_POST["username"];
            header("LOCATION:main.php");
            return;
        } else {
            echo "<p style='color:red'>";
            echo "incorrect username and password</p>";
        }
    }
?>

<form action="login.php" method="post">
<label>Username</label>
<input type="text" name="username">
<p></p>
<label>Password</label>
<input type="password" name="password">
<p></p>
<input type="submit" name="login"
value="login">
<p></p>
<p>No Account?</p>
<input type="submit" name="register"
value="register">
</form>
