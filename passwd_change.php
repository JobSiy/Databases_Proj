
<h1>
Change Password
</h1>
<form action="passwd_change.php" method="post">
<label>Username</label>
<input type="text" name="username">
<p></p>
<label>Password</label>
<input type="password" name="password">
<p></p>
<label>New Password</label>
<input type="password" name="new_passwd">
<p></p>
<input type="submit" name="submit"
value="submit">
</form>
<form action="main.php" method="post">
<p></p>
<input type="submit" name="cancel" value="cancel">
</form>
<?php
    require "db_proj.php";
    session_start();
    if (isset($_POST["submit"])) {
        if (authenticate($_POST["username"], $_POST["password"]) ==1) {
            changePasswd($_POST["username"], $_POST["new_passwd"]);
            echo "<p style='color:blue'>";
            echo "Password Changed</p>";
            header("LOCATION:main.php");
        }else{
            echo "<p style='color:red'>";
            echo "Incorrect Original Name or Password</p>";
            return;
        }
    }
?>