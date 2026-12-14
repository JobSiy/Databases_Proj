
<?php
    require "db_proj.php";
    session_start();
    if (!isset($_SESSION["username"])) {
        header("LOCATION:login.php");
    }
    ?>
    
<h1>
Orders
</h1>

<form action="product_browser.php" method="post">
<p align="right">
    <input type="submit" value="to products" name="to_products">
</p>
</form> 
<table>
    <tr>
    <th>Product ID</th>
    <th>Order ID</th>
    <th>Quantity</th>
    <th>Item Price</th>
   
</tr>
<?php
   
    $orders =  getOrderByID($_SESSION["username"]);

    foreach ($orders as $order) {
      
        $order_items = getOrderItemByOrderID($order[0]);
        foreach ($order_items as $order_item) {
            //add the next row
            echo "<tr>";
            echo "<td>" . $order_item[0] . "</td>";
            echo "<td>" . $order_item[1] . "</td>";
            echo "<td>" . $order_item[2] . "</td>";
            echo "<td>" . $order_item[3] . "</td>";
            echo "</tr>";
        }
         
    }
    echo "</table>";
    ?>