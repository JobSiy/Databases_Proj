
<?php
    require "db_proj.php";
    session_start();
    if (isset($_POST["logout"])) {
        session_destroy();
        header("Location: employee_login.php");
    }
?>
 <h1 align="left">Employee Main Page
    </h1>
<?php
   
    if( (bool)hasTempPassword($_SESSION["employee_username"]) == TRUE) {
        header("LOCATION:emp_passwd_change.php");
    }
    if (!isset($_SESSION["employee_username"])) {
        header("LOCATION:employee_login.php");
    }else {
        $employeeID = employeeIDFromUsername($_SESSION["employee_username"]);
         if (isset($_POST["restock_item"]) && isset($_POST["r_product_id"]) && isset($_POST["num_restock"])) {
            restockProduct($employeeID, $_POST["r_product_id"], $_POST["num_restock"]);
        }
         if (isset($_POST["reprice_item"]) && isset($_POST["p_product_id"]) && isset($_POST["price_value"])) {
             changePrice($employeeID, $_POST["p_product_id"], $_POST["price_value"]);
        }
        
        echo '<p align="right"> Welcome '. $_SESSION["employee_username"].'</p>';
?>



<form  method="post">
<p align="right">
    <input type="submit" value="logout" name="logout">
</p>
</form> 

<form action="emp_passwd_change.php" method="post">
<p align="right">
    <input type="submit" value="change_password" name="change_passwd">
</p>
</form> 

<form action="orders.php" method="post">
<p align="right">
    <input type="submit" value="orders" name="orders">
</p>
</form> 

<?php
    }
?>

<table>
    <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Threshold</th>
    <th>Image</th>
    <th>Description</th>
    <th>Category</th>
    <th># to Restock</th>
    
    <th>Price To Change</th>

<?php
    if (isset($_SESSION["employee_username"])){
        echo "<th></th>";
    }
?>

</tr>
<?php
    $categories = getCategories();

    foreach ($categories as $cat) {
        $products = getProductsFromCategory($cat['name']);
         foreach ($products as $prod){
            //add the next row
            echo "<tr>";
            echo "<td>" . htmlspecialchars($prod[0]) . "</td>";
            echo "<td>" . htmlspecialchars($prod[1]) . "</td>";
            echo "<td>" . htmlspecialchars($prod[2]) . "</td>";
            echo "<td>" . htmlspecialchars($prod[3]) . "</td>";
            echo "<td>" . htmlspecialchars($prod[4]) . "</td>";
            echo "<td>" . htmlspecialchars($prod[5]) . "</td>";
            echo "<td>" . htmlspecialchars($prod[6]) . "</td>";
            echo "<td>" . htmlspecialchars($prod[7]) . "</td>";
            echo '<td>
                <form  method="post">             
                        <input type="text" name="num_restock">
                        <input type="hidden" name="r_product_id" value="' . $prod[0] . '">
                        <input type="submit" value="restock item" name="restock_item">
                </form> 
                </td>';
             echo '<td>
                <form  method="post">
                
                    <input type="text" name="price_value">
                    <input type="hidden" name="p_product_id" value="' . $prod[0] . '">
                    <input type="submit" value="re-price item" name="reprice_item">

                </form> 
                </td>';
            echo "</tr>";
         }
    }
    echo "</table>";

?>

<h1>
    Stock History
</h1>
<table>
    <tr>
    <th>Old Stock</th>
    <th>New Stock</th>
    <th>Order ID</th>
    <th>Action Date</th>
    <th>Event</th>
    <th>Actor Type</th>
    <th>Employee ID</th>
    <th>Customer ID</th>
    <th>Action</th>
    <th>Product ID</th>
<?php
    if (isset($_SESSION["employee_username"])){
        echo "<th></th>";
    }
?>

</tr>

<?php
    $stockHistories = getStockHistory();
// sh.old_stock, sh.new_stock, sh.order_id,
//                    ph.action_date, ph.event, ph.actor_type,
//                    ph.employee_id, ph.customer_id, ph.action,
//                    ph.product_id
   
    foreach ($stockHistories as $hist){
        //add the next row
        echo "<tr>";
        echo "<td>" . htmlspecialchars($hist[0]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[1]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[2]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[3]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[4]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[5]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[6]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[7]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[8]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[9]) . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";

?>
<h1>
    Price History
</h1>
<table>
    <tr>
    <th>Old Price</th>
    <th>New Price</th>
    <th>% Change</th>
    <th>Order ID</th>
    <th>Action Date</th>
    <th>Event</th>
    <th>Actor Type</th>
    <th>Employee ID</th>
    <th>Customer ID</th>
    <th>Action</th>
    <th>Product ID</th>
<?php
    if (isset($_SESSION["employee_username"])){
        echo "<th></th>";
    }
?>

</tr>

<?php
    $stockHistories = getPriceHistory();
// sh.old_stock, sh.new_stock, sh.order_id,
//                    ph.action_date, ph.event, ph.actor_type,
//                    ph.employee_id, ph.customer_id, ph.action,
//                    ph.product_id
   
    foreach ($stockHistories as $hist){
        //add the next row
        $percent_change = 100 * ($hist[1] -  $hist[0])/$hist[0];
        echo "<tr>";
        echo "<td>" . htmlspecialchars($hist[0]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[1]) . "</td>";
         echo "<td>" . $percent_change . "</td>";
        echo "<td>" . htmlspecialchars($hist[2]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[3]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[4]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[5]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[6]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[7]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[8]) . "</td>";
        echo "<td>" . htmlspecialchars($hist[9]) . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";

?>




