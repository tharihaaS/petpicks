<?php  
session_start();
$connect = mysqli_connect("localhost", "root", "", "tset");

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['update_btn'])) {
    $update_value = $_POST['update_quantity'];
    $update_id = $_POST['update_quantity_id'];

    $update_query = mysqli_query($connect, "UPDATE `cart` SET quantity = '$update_value' WHERE id = '$update_id'") or die('Query failed');
    if ($update_query) {
        header('location:cart.php');
    }
}

if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    mysqli_query($connect, "DELETE FROM `cart` WHERE id = '$remove_id'");
    header('location:cart.php');
}

if (isset($_GET['delete_all'])) {
    mysqli_query($connect, "DELETE * FROM `cart`");
    header('location:cart.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetPicks</title>
    
    <!-- Styles & Fonts -->
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=League+Spartan:wght@100..900&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" href="img/Pet.png" type="image/png">
    <link rel="stylesheet" href="stylecart.css">
</head>
<body>
    <div class="cart-container">
        <h1 class="heading">Shopping Cart</h1>
        <table>
            <thead>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Action</th>
            </thead>
            <tbody>
                <?php   
                $select_cart = mysqli_query($connect, "SELECT * FROM `cart`");
                $grand_total = 0;
                if (mysqli_num_rows($select_cart) > 0) {
                    while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
                        // Ensure correct image path
                        $image_path = "img/" . htmlspecialchars($fetch_cart['image']);

                        // Fallback image if missing
                        if (!file_exists($image_path) || empty($fetch_cart['image'])) {
                            $image_path = "img/default.png";
                        }
                ?>
                <tr>
                    <td><img src="<?php echo $image_path; ?>" alt="Product Image"></td>
                    <td><?php echo htmlspecialchars($fetch_cart['name']); ?></td>
                    <td>RS. <?php echo number_format($fetch_cart['price'], 2); ?>/-</td>
                    <td class="quantity">
                        <form method="post">
                            <input type="hidden" name="update_quantity_id" value="<?php echo $fetch_cart['id']; ?>">
                            <input type="number" name="update_quantity" min="1" value="<?php echo isset($fetch_cart['quantity']) ? $fetch_cart['quantity'] : 1; ?>">
                            <input type="submit" value="Update" name="update_btn" class="update-btn">
                        </form>   
                    </td>
                    <td>RS. <?php 
                        $sub_total = $fetch_cart['price'] * (isset($fetch_cart['quantity']) ? $fetch_cart['quantity'] : 1);
                        echo number_format($sub_total, 2);
                    ?>/-</td>
                    <td>
                        <a href="cart.php?remove=<?php echo $fetch_cart['id']; ?>" onclick="return confirm('Remove item from cart?');" class="delete-btn">Remove</a>
                    </td>
                </tr>
                <?php 
                    $grand_total += $sub_total;
                    }
                }
                ?>
                <tr class="table-bottom">
                    <td><a href="category2.php" class="option-btn">Continue Shopping</a></td>
                    <td colspan="3"><h3>TOTAL AMOUNT PAYABLE</h3></td>
                    <td style="font-weight: bold;">RS. <?php echo number_format($grand_total, 2); ?>/-</td>
                    <td><a href="cart.php?delete_all" onclick="return confirm('Are you sure you want to delete all items from cart?');" class="delete-btn">Delete All</a></td>
                </tr>
            </tbody>
        </table>
        
    </div>
</body>
</html>
