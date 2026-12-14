
<h1>
Change Password
</h1>
<p>You must choose another password</p>
<form action="emp_passwd_change.php" method="post">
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

<?php
    require "db_proj.php";
    session_start();
    if (isset($_POST["submit"])) {
        if  (authenticate_employee($_POST["username"], $_POST["password"]) ==1) {
            changeEmpPasswd($_POST["username"], $_POST["new_passwd"]);
            echo "<p style='color:blue'>";
            echo "Password Changed</p>";
            header("LOCATION:employee_main.php");
        }else{
            echo "<p style='color:red'>";
            echo "Incorrect  Name or Password</p>";
            return;
        }
    }
?>