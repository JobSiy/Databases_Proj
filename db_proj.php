<?php
function connectDB()
{
    $config = parse_ini_file("/local/my_web_files/jtsiy/db.ini"); 
    $dbh = new PDO($config['dsn'], $config['username'], $config['password']);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $dbh;
}
//return number of rows matching the given user and passwd.
function authenticate($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd); //Use PHP's hash function, same as sha2()
        $statement = $dbh->prepare("SELECT count(*) FROM Customer_proj ".
        "where username = :username and password = :hashed");
        $statement->bindParam(":username", $user);
        //bind the password parameter
        $statement->bindParam(":hashed", $hashed);
        $result = $statement->execute();
        $row=$statement->fetch();
        $dbh=null;
        return $row[0];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
function authenticate_employee($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd); //Use PHP's hash function, same as sha2()
        $statement = $dbh->prepare("SELECT count(*) FROM Employee_proj ".
        "where username = :username and password = :hashed");
        $statement->bindParam(":username", $user);
        //bind the password parameter
        $statement->bindParam(":hashed", $hashed);
        $result = $statement->execute();
        $row=$statement->fetch();
        $dbh=null;
        return $row[0];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
function checkUsername($user) {
    try {
        $dbh = connectDB();
       
        $statement = $dbh->prepare("SELECT count(*) FROM Customer_proj ".
        "where username = :username");
        $statement->bindParam(":username", $user);
        $result = $statement->execute();
        $row=$statement->fetch();
        $dbh=null;
        return $row[0];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
function registerUser($user, $passwd, $firstname, $lastname, $email, $address) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);
        $statement = $dbh->prepare("INSERT INTO Customer_proj (username, password, firstname, lastname, email, address) VALUES".
        "(:username, :password, :firstname, :lastname, :email, :address)");

        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $statement->bindParam(":firstname", $firstname);
        $statement->bindParam(":lastname", $lastname);
        $statement->bindParam(":email", $email);
        $statement->bindParam(":address", $address);

        $result = $statement->execute();

        $newID = $dbh->lastInsertId();
       
        $dbh=null;
        return $newID;
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
function changePasswd($user, $new_passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $new_passwd);
        $statement = $dbh->prepare("UPDATE Customer_proj set password=:password where ".
        "username=:username");

        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);

        $result = $statement->execute();
        $dbh=null;
        return $result;
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
function changeEmpPasswd($user, $new_passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $new_passwd);
        $statement = $dbh->prepare("UPDATE Employee_proj set password=:password where ".
        "username=:username");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $result = $statement->execute();
        $statement = $dbh->prepare("UPDATE Employee_proj set temp=FALSE where ".
        "username=:username");
        $statement->bindParam(":username", $user);
        $result = $statement->execute();
        $dbh=null;
        return $result;
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function getCategories()
    {
        try {
            $dbh = connectDB();
            $statement = $dbh->prepare("SELECT name FROM Category_proj");
            $statement->execute();
            $result = $statement->fetchAll();
            $dbh = null;
            return $result;
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
    }
function getProductsFromCategory($category)
    {
        try {
            $dbh = connectDB();
            $statement = $dbh->prepare("
            SELECT id, name, price, stock, threshold, image, description, category, discontinued 
            FROM Product_proj 
            where category=:category
            AND discontinued = FALSE
            ");
            $statement->bindParam(":category", $category);
            $statement->execute();
            $result = $statement->fetchAll();
            $dbh = null;
            return $result;
            
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
    }
function idFromUsername($user)
    {
        try {
            $dbh = connectDB();
            $statement = $dbh->prepare("
            SELECT id
            FROM Customer_proj 
            where username=:username
            ");
            $statement->bindParam(":username", $user);
            $statement->execute();
            $result = $statement->fetchColumn();
            $dbh = null;
            return $result;
            
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
    }
function priceFromProductID($product)
    {
        try {
            $dbh = connectDB();
            $statement = $dbh->prepare("
            SELECT price
            FROM Product_proj 
            where id=:product
            ");
            $statement->bindParam(":product", $product);
            $statement->execute();
            $result = $statement->fetchColumn();
            $dbh = null;
            return $result;
            
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
    }
function checkCartItemExists($userID, $product){
    try {
            try {
                $dbh = connectDB();
            
                $statement = $dbh->prepare("SELECT count(*) FROM Cart_Entry_proj  ".
                "where customer_id=:userID and product_id=:product_id");
                $statement->bindParam(":userID", $userID);
                $statement->bindParam(":product_id", $product);
                $result = $statement->execute();
                $row=$statement->fetch();
                $dbh=null;
                return $row[0];
            }catch (PDOException $e) {
                print "Error!" . $e->getMessage() . "<br/>";
                die();
            }
            
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
}
function incrementCartProduct($userID, $product){
     try {
            $dbh = connectDB();
            $statement = $dbh->prepare("
                UPDATE Cart_Entry_proj
                SET quantity = quantity + 1
                WHERE customer_id = :custID
                AND product_id = :product
            ");
            $statement->bindParam(":custID", $userID);
            $statement->bindParam(":product", $product);
            $result = $statement->execute();
            $dbh = null;
            return $result;
            
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
    }
}

function addToCart($user, $product)
    {
        try {
           
            $dbh = connectDB();
            $custID = idFromUsername($user);
            if(checkCartItemExists($custID, $product) > 0){
                $dbh = null;
                return incrementCartProduct($custID, $product);
            }
            $price = priceFromProductID($product);
            $statement = $dbh->prepare("
            INSERT INTO Cart_Entry_proj (customer_id, product_id, display_price, quantity) 
            VALUES
            (:custID, :product, :price, 1)
            ");
            $statement->bindParam(":custID", $custID);
            $statement->bindParam(":product", $product);
            $statement->bindParam(":price", $price);
            $result = $statement->execute();
            $dbh = null;
            return $result;
            
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
    }
function getCartByID($user)
    {
         try {
            $dbh = connectDB();
            $custID = idFromUsername($user);
            $statement = $dbh->prepare("
            SELECT customer_id, product_id, display_price, quantity
            FROM Cart_Entry_proj  
            where customer_id=:custID
            ");
            $statement->bindParam(":custID", $custID);
            $statement->execute();
            $result = $statement->fetchAll();
            $dbh = null;
            return $result;
            
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
    }
function deleteCartEntry($user, $product){
        $dbh = connectDB();
        $custID = idFromUsername($user);
        $statement = $dbh->prepare("
            DELETE FROM Cart_Entry_proj
            WHERE customer_id=:custID
            AND product_id=:product
        ");
        $statement->bindParam(":custID", $custID);
        $statement->bindParam(":product", $product);
        $result =  $statement->execute();
        $dbh = null;
        return $result;
}
function create_order($dbh, $user){
   
    $total = 0;
    $custID = idFromUsername($user);
    $statement = $dbh->prepare("
    INSERT INTO Order_proj (total_price, status, order_date, customer_id)
    VALUES (:total, 'Processing', CURDATE(), :custID)
    ");

    $statement->bindParam(":total", $total);
    $statement->bindParam(":custID", $custID);

    $statement->execute();

    $orderID = $dbh->lastInsertId();
   
    return $orderID;
}
//  $dbh = connectDB();
//             $statement = $dbh->prepare("
//                 UPDATE Cart_Entry_proj
//                 SET quantity = quantity + 1
//                 WHERE customer_id = :custID
//                 AND product_id = :product
//             ");
//             $statement->bindParam(":custID", $userID);
//             $statement->bindParam(":product", $product);
//             $result = $statement->execute();
//             $dbh = null;
//             return $result;
// VALUES (:total, 'Processing', CURDATE(), :custID)
function update_order($dbh, $order_id, $price){
   
    
    $statement = $dbh->prepare("
        Update Order_proj set
        total_price=total_price+:price
        where id=:order_id
    ");
    $statement->bindParam(":price", $price);
    $statement->bindParam(":order_id", $order_id);

    $result = $statement->execute();

    return $result;
}
//  SELECT customer_id, product_id, display_price, quantity
//  FROM Cart_Entry_proj  
//  where customer_id=:custID
function checkout($user){
        $dbh = connectDB();
        $cart_entries = getCartByID($user);
        $custID = idFromUsername($user);
        if (count($cart_entries) <= 0) {
            return null;
        }
        try {
            $dbh->beginTransaction();
            $order_id = create_order($dbh, $user);
            foreach($cart_entries as $cart_item){
                $statement = $dbh->prepare("
                    INSERT INTO Order_Item_proj  (product_id, order_id, quantity, item_price) 
                    VALUES (:product_id, :order_id, :quantity, :price)
                ");
                $statement->bindParam(":product_id", $cart_item[1]);
                $statement->bindParam(":price", $cart_item[2]);
                $statement->bindParam(":quantity", $cart_item[3]);
                $statement->bindParam(":order_id", $order_id);
                $result = $statement->execute();
                $result = buyProduct($dbh, $cart_item[3], $cart_item[1], $custID, $order_id);
                if ($result == -1) {
                    $dbh->rollBack();
                    return -1;
                }
                $full_price = $cart_item[2]*$cart_item[3];
                update_order($dbh, $order_id, $full_price);
                deleteCartEntry($user, $cart_item[1]);
                
            }
            $dbh->commit();
            $dbh = null;
            return $order_id;
        }catch (PDOException $e) {
            if ($dbh->inTransaction()) {
                $dbh->rollBack();
            }
            print "Error!" . $e->getMessage() . "<br/>";

        }
}
function getOrderByID($user)
    {
         try {
            $dbh = connectDB();
            $custID = idFromUsername($user);
            $statement = $dbh->prepare("
            SELECT id, total_price, status, order_date
            FROM Order_proj  
            where customer_id=:custID
            ");
            $statement->bindParam(":custID", $custID);
            $statement->execute();
            $result = $statement->fetchAll();
            $dbh = null;
            return $result;
            
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
    }
function getOrderItemByOrderID($order_id)
    {
         try {
            $dbh = connectDB();
            $statement = $dbh->prepare("
            SELECT product_id, order_id, quantity, item_price
            FROM Order_Item_proj  
            where order_id=:order_id
            ");
            $statement->bindParam(":order_id", $order_id);
            $statement->execute();
            $result = $statement->fetchAll();
            $dbh = null;
            return $result;
            
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
    }

function checkProductStock($dbh, $product){
      try {
        
            $statement = $dbh->prepare("SELECT stock FROM Product_proj where ".
            "id=:product_id");
            $statement->bindParam(":product_id", $product);
            $result = $statement->execute();
            $result=$statement->fetchColumn();
           
            return $result;
        }catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        
        }
}
function checkProductPrice($dbh, $product){
      try {
        
            $statement = $dbh->prepare("SELECT price FROM Product_proj where ".
            "id=:product_id");
            $statement->bindParam(":product_id", $product);
            $result = $statement->execute();
            $result=$statement->fetchColumn();
           
            return $result;
        }catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        
        }
}
function logProductHistory($dbh, $event, $actor_type, $employee_id, $customer_id, $action, $product_id){
  
    $statement = $dbh->prepare("
        INSERT INTO Product_History_proj (action_date, event, actor_type, employee_id, customer_id, action, product_id) 
        VALUES
        (CURDATE(), :event, :actor_type, :employee_id, :customer_id, :action, :product_id)
    ");
    $statement->bindParam(":event", $event);
    $statement->bindParam(":actor_type", $actor_type);
    $statement->bindParam(":employee_id", $employee_id);
    $statement->bindParam(":customer_id", $customer_id);
    $statement->bindParam(":action", $action);
    $statement->bindParam(":product_id", $product_id);
    $result = $statement->execute();
    $historyID = $dbh->lastInsertId();
  
    return $historyID;
}
function logStockHistory($dbh, $old_stock, $new_stock, $order_id, $history_id){
   
    
    $statement = $dbh->prepare("
        INSERT INTO Stock_History_proj (old_stock, new_stock, order_id, history_id) 
        VALUES
        (:old_stock, :new_stock, :order_id, :history_id)
    ");
    $statement->bindParam(":old_stock", $old_stock);
    $statement->bindParam(":new_stock", $new_stock);
    $statement->bindParam(":order_id", $order_id);
    $statement->bindParam(":history_id", $history_id);
    $result = $statement->execute();
   
    return $result;
}
function logPriceHistory($dbh, $old_price, $new_price, $order_id, $history_id){

    $statement = $dbh->prepare("
        INSERT INTO Price_History_proj (old_price, new_price, order_id, history_id) 
        VALUES
        (:old_price, :new_price, :order_id, :history_id)
    ");
    $statement->bindParam(":old_price", $old_price);
    $statement->bindParam(":new_price", $new_price);
    $statement->bindParam(":order_id", $order_id);
    $statement->bindParam(":history_id", $history_id);
    $result = $statement->execute();
   
    return $result;
}
function employeeIDFromUsername($user)
    {
        try {
            $dbh = connectDB();
            $statement = $dbh->prepare("
            SELECT id
            FROM Employee_proj 
            where username=:username
            ");
            $statement->bindParam(":username", $user);
            $statement->execute();
            $result = $statement->fetchColumn();
            $dbh = null;
            return $result;
            
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
    }
function restockProduct($employeeID, $product, $quantity){
    
        $dbh = connectDB();
        try {
            $dbh->beginTransaction();
            $old_stock = checkProductStock($dbh, $product);
            $new_stock = $old_stock + $quantity;
            $statement = $dbh->prepare("
                UPDATE Product_proj
                SET stock = stock + :quantity
                WHERE id = :product
            ");
            $statement->bindParam(":product", $product);
            $statement->bindParam(":quantity", $quantity);
            $result = $statement->execute();
            $historyID = logProductHistory($dbh, 'Restock', 'Employee', $employeeID, null, 'UPDATE', $product);
            logStockHistory($dbh, $old_stock, $new_stock, null, $historyID);
            $dbh->commit();
            $dbh = null;
            return $result;
            
        } catch (PDOException $e) {
            if ($dbh->inTransaction()) {
                $dbh->rollBack();
            }
            print "Error!" . $e->getMessage() . "<br/>";
            die();
    }
}
function checkDiscontinued($dbh, $product){
    $statement = $dbh->prepare("
        SELECT discontinued
        FROM Product_proj
        WHERE id = :product
    ");
     $statement->bindParam(":product", $product);
    $statement->execute();
    $result = $statement->fetchColumn();

   
    return $result;
}
function buyProduct($dbh, $quantity, $product, $custID, $orderID){
 
    $old_stock = checkProductStock($dbh, $product);
    $discontinued = (bool) checkDiscontinued($dbh, $product);
    if($old_stock < $quantity || $discontinued == true){
        return -1;
    }
    $new_stock = $old_stock-$quantity;
    $statement = $dbh->prepare("
        UPDATE Product_proj
        SET stock=stock-:quantity
        WHERE id=:product
    ");
    $statement->bindParam(":product", $product);
    $statement->bindParam(":quantity", $quantity);
    $result = $statement->execute();
    if (!$result) {
        return 0;
    }
    $historyID = logProductHistory($dbh, 'Purchase', 'Customer', null, $custID, 'UPDATE', $product);
    logStockHistory($dbh, $old_stock, $new_stock, $orderID, $historyID);
    return 1;

}
function changePrice($employeeID, $product, $price){
    $dbh = connectDB();
    try {
        $dbh->beginTransaction();
        $old_price = checkProductPrice($dbh, $product);
        $statement = $dbh->prepare("
            UPDATE Product_proj
            SET price = :price
            WHERE id = :product
        ");
        $statement->bindParam(":product", $product);
        $statement->bindParam(":price", $price);
        $result = $statement->execute();
        $historyID = logProductHistory($dbh, 'Price Change', 'Employee', $employeeID, null, 'UPDATE', $product);
        logPriceHistory($dbh, $old_price, $price, null, $historyID);
        $dbh->commit();
        $dbh = null;
        return $result;
        
    } catch (PDOException $e) {
        if ($dbh->inTransaction()) {
            $dbh->rollBack();
        }
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
function getStockHistory(){
     try {
            $dbh = connectDB();
            $statement = $dbh->prepare("
            SELECT sh.old_stock, sh.new_stock, sh.order_id,
                   ph.action_date, ph.event, ph.actor_type,
                   ph.employee_id, ph.customer_id, ph.action,
                   ph.product_id
            FROM Stock_History_proj sh
            JOIN Product_History_proj ph
                ON sh.history_id = ph.history_id
            ");
            $statement->execute();
            $result = $statement->fetchAll();
            $dbh = null;
            return $result;
            
        } catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
        }
}
function getPriceHistory(){
     try {
        $dbh = connectDB();
        $statement = $dbh->prepare("
        SELECT prh.old_price, prh.new_price, prh.order_id,
                   ph.action_date, ph.event, ph.actor_type,
                   ph.employee_id, ph.customer_id, ph.action,
                   ph.product_id
            FROM Price_History_proj prh
            JOIN Product_History_proj ph
                ON prh.history_id = ph.history_id
        ");
        $statement->execute();
        $result = $statement->fetchAll();
        $dbh = null;
        return $result;
        
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
function hasTempPassword( $user){
     $dbh = connectDB();
    $empID = employeeIDFromUsername($user);
    $statement = $dbh->prepare("
        SELECT temp
        FROM Employee_proj 
        WHERE id = :empID
    ");
     $statement->bindParam(":empID", $empID);
    $statement->execute();
    $result = $statement->fetchColumn();

    $dbh = null;
    return $result;
}
?>

