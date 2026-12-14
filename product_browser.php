
<?php
    require "db_proj.php";
    session_start();
    if (isset($_POST["logout"])) {
        session_destroy();
        header("Location: product_browser.php");
    }
?>

 <h1 align="left">Store
    </h1>

<?php
   
   
    if (!isset($_SESSION["username"])) {
        //header("LOCATION:login.php");
?>
<form action="login.php"  method="post">
<p align="right">
    <input type="submit" value="login" name="login">
</p>
</form> 

<?php
    }else {
        if (isset($_POST["add_item"]) && isset($_POST["product_id"])) {
            addToCart($_SESSION["username"], $_POST["product_id"]);
        }
        if (isset($_POST["remove_item"]) && isset($_POST["remove_pid"])) {
            deleteCartEntry($_SESSION["username"], $_POST["remove_pid"]);
        }
         if (isset($_POST["checkout"])) {
           
             $result = checkout($_SESSION["username"]);

            if ($result === -1) {
                echo "<p>Checkout failed: insufficient stock or product discontinued.</p>";
            } elseif ($result === null) {
                echo "<p>Your cart is empty.</p>";
            } elseif ($result !== false) {
                echo "<p>Order successfully placed! Order ID: " . htmlspecialchars($result) . "</p>";
            } else {
                echo "<p>Checkout failed.</p>";
            }
            
        }
        echo '<p align="right"> Welcome '. $_SESSION["username"].'</p>';
?>



    <form  method="post">
    <p align="right">
        <input type="submit" value="logout" name="logout">
    </p>
    </form> 

    <form action="main.php" method="post">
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
<form method="post">
    <label for="category">Choose a category:</label>
    <select name="category" id="category">
        <option value="All">All</option>
        <?php
            $categories = getCategories();
            foreach ($categories as $cat) {
                echo '<option value="' . htmlspecialchars($cat['name']) . '">'
                    . htmlspecialchars($cat['name']) .
                    '</option>';
            }
        ?>
    </select>
    <input type="submit" name="choose_category" value="Browse">
</form>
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
<?php
    if (isset($_SESSION["username"])){
        echo "<th></th>";
    }
?>

</tr>
<?php
    $categories = getCategories();

    if (isset($_POST["choose_category"]) && $_POST["category"] != "All") {
        $products = getProductsFromCategory($_POST["category"]);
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
                if (isset($_SESSION["username"])){
                    echo '<td>
                    <form  method="post">
                    <p>
                        <input type="hidden" name="product_id" value="' . $prod[0] . '">
                        <input type="submit" value="add item" name="add_item">
                    </p>
                    </form> 
                    </td>';
                }
                echo "</tr>";
            }
        } else {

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
                if (isset($_SESSION["username"])){
                    echo '<td>
                    <form  method="post">
                    <p>
                        <input type="hidden" name="product_id" value="' . $prod[0] . '">
                        <input type="submit" value="add item" name="add_item">
                    </p>
                    </form> 
                    </td>';
                }
                echo "</tr>";
            }
        }
    }
    echo "</table>";
    if (isset($_SESSION["username"])) {
?>


<h1>
Cart
</h1>
<form   method="post">
    <p>
        <input type="submit" value="checkout" name="checkout">
    </p>
</form> 

<table>
    <tr>
    <th>Customer ID</th>
    <th>Product ID</th>
    <th>Price</th>
    <th>Quantity</th>
    <th></th>

</tr>
<?php
        $cart_entries = getCartByID($_SESSION["username"]);

        
        foreach ($cart_entries as $entry){
            //add the next row
            echo "<tr>";
            echo "<td>" . htmlspecialchars($entry[0]) . "</td>";
            echo "<td>" . htmlspecialchars($entry[1]) . "</td>";
            echo "<td>" . htmlspecialchars($entry[2]) . "</td>";
            echo "<td>" . htmlspecialchars($entry[3]) . "</td>";
            echo '<td>
                <form  method="post">
                <p>
                    <input type="hidden" name="remove_pid" value="' . $entry[1] . '">
                    <input type="submit" value="remove item" name="remove_item">
                </p>
                </form> 
                </td>';
            
            echo "</tr>";
        }
        echo "</table>";
    }
?>