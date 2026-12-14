
<h1>
Set Username And Password
</h1>
<form action="register.php" method="post">
<label>Username</label>
<input type="text" name="username">
<p></p>
<label>Password</label>
<input type="password" name="password">
<p></p>
<label>First Name</label>
<input type="text" name="firstname">
<p></p>
<label>Last Name</label>
<input type="text" name="lastname">
<p></p>
<label>Email</label>
<input type="text" name="email">
<p></p>
<label>Address</label>
<input type="text" name="address">
<p></p>
<input type="submit" name="submit"
value="submit">
</form>

<?php
    require "db_proj.php";
    session_start();
    if (isset($_POST["submit"])) {
        if (checkUsername($_POST["username"]) > 0) {
            echo "<p style='color:red'>";
            echo "username must be unique</p>";
            return;
        } else {
             registerUser($_POST["username"], $_POST["password"], 
                          $_POST["firstname"], $_POST["lastname"],
                          $_POST["email"], $_POST["address"]);
             $_SESSION["username"]=$_POST["username"];
             header("LOCATION:main.php");
        }
    }
?>