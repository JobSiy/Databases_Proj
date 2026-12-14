

<?php
    require "db.php";
    session_start();
        if (!isset($_SESSION['username'])) {
        header("LOCATION:login.php");
        exit;
    }
    if (isset($_POST["accounts"])) {
        $accounts = get_accounts($_SESSION["username"]);
?>
<style>
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>

<table>
    <tr>
    <th>Account</th>
    <th>Balance</th>
</tr>
<?php
    foreach ($accounts as $row) {
        //add the next row
        echo "<tr>";
        //add account col in the row
        echo "<td>" . $row[0] . "</td>";
        // add the balance col in the row
        echo "<td>" . $row[1] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    }
?>
<?php
if (isset($_POST["transfer"])) {
        $accounts = get_accounts($_SESSION["username"]);
?>
    <form action="bankoperation.php" method="post">
    <label>From Account</label>
    <input type="text" name="from">
    <p></p>
    <label>To Account</label>
    <input type="text" name="to">
    <p></p>
    <label>Amount</label>
    <input type="number" name="amount">
    <p></p>
    <input type="submit" name="confirm"
    value="confirm">
<?php
    
}
?>

<?php
    if (isset($_POST["confirm"])) {
        //assign the variables with the values of $_POST
        $from = $_POST["from"];
        $to = $_POST["to"];
        $amount = $_POST["amount"];
        $user = $_SESSION["username"];
        $result = transfer($from, $to, $amount, $user);
        echo $result;
    }
?>
<?php
    function get_accounts($user)
    {
        //connect to database
        //retrieve the data and display
        try {
            // replace ??? to connect to the database
            $dbh = connectDB();
            $statement = $dbh->prepare("SELECT account_no, balance FROM lab8_accounts where username =
            :username ");
            // replace ??? to bind the username parameter and execute the statement
            $statement->bindParam(":username", $user);
            $statement->execute();
            return $statement->fetchAll();
            $dbh = null;
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
    };

    

?>

<?php

function transfer($from, $to, $amount, $user)
    {
    try {
        $dbh = connectDB();
        $dbh->beginTransaction();
        // check if there are enough balance in the from account
        $statement = $dbh->prepare("select balance from lab8_accounts where account_no=:from ");
        $statement->bindParam(":from", $from);
        $result = $statement->execute();
        $row = $statement->fetch();
        // if the from account exists
        if ($row) {
            $currentBalance = $row[0];
            if ($currentBalance < $amount) {
                $dbh->rollBack();
                $dbh = null;
                return "Not enough balance in $from";
            }
        } else {
            $dbh->rollBack();
            $dbh = null;
            return "Account $from does not exist";
        }
        // withdraw the money from the source account
        $statement = $dbh->prepare("update lab8_accounts set balance = balance - :amount " .
        "where account_no=:from");
        // bind the parameter and execute the statement
        $statement->bindParam(":amount", $amount);
        $statement->bindParam(":from", $from);
        $statement->execute();
        //find the rowcount that has been updated
        $rowCount = $statement->rowCount();
        if ($rowCount != 1) {
            $dbh->rollback();
            return "Something is not right because the total number of rows that will be affected is " .
            $rowCount;
        }
        // add the money to the destination account
        $statement = $dbh->prepare("update lab8_accounts set balance = balance + :amount " .
        "where account_no=:to");
        //bind the parameter and execute the statement
        $statement->bindParam(":amount", $amount);
        $statement->bindParam(":to", $to);
        $statement->execute();
        //find the rowcount that has been updated.
         $rowCount = $statement->rowCount();
        // if it is not 1, then roll back the transaction and then return an error message
        // commit the transaction
        if ($rowCount != 1) {
            $dbh->rollback();
            return "Something is not right because the total number of rows that will be affected is " .
            $rowCount;
        }
        $dbh->commit();
        return "Money has been transfered successfully";
    } catch (Exception $e) {
        $dbh->rollBack();
        echo "Failed: " . $e->getMessage();
    }
}

?>
