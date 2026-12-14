<?php
    session_start();
    if (isset($_POST["logout"])) {
        session_destroy();
        header("Location: login.php");
    }
    if (!isset($_SESSION["username"])) {
        header("LOCATION:login.php");
    }else {
        echo '<p align="right"> Welcome '. $_SESSION["username"].'</p>';
?>



<form  method="post">
<p align="right">
    <input type="submit" value="logout" name="logout">
</p>
</form> 

<form action="passwd_change.php" method="post">
<p align="right">
    <input type="submit" value="change_password" name="change_passwd">
</p>
</form> 



<h1 align="left">Welcome to Store
</h1>
<!-- <form action="customer_operation.php" method="post">
    <input type="submit" name="transfer" value="transfer">
    <input type="submit" name="accounts" value="accounts">
</form> -->
<form action="product_browser.php" method="post">
<p>
    <input type="submit" value="product browser" name="product_browser">
</p>
</form> 
<?php
    }
?>