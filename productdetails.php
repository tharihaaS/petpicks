<?php 
session_start();
$connect = mysqli_connect("localhost", "root", "", "tset");

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST["add_to_cart"]))
{
    if(isset($_SESSION["shopping_cart"]))
    {
        $item_array_id = array_column($_SESSION["shopping_cart"], "item_id");
        if(!in_array($_GET["id"], $item_array_id))
        {
            $count = count($_SESSION["shopping_cart"]);
            $item_array = array(
                'item_id'       => $_GET["id"],
                'item_name'     => $_POST["hidden_name"],
                'item_price'    => $_POST["hidden_price"],
                'item_quantity' => $_POST["quantity"]
            );
            $_SESSION["shopping_cart"][$count] = $item_array;
        }
        else
        {
            echo '<script>alert("Item Already Added")</script>';
        }
    }
    else
    {
        $item_array = array(
            'item_id'       => $_GET["id"],
            'item_name'     => $_POST["hidden_name"],
            'item_price'    => $_POST["hidden_price"],
            'item_quantity' => $_POST["quantity"]
        );
        $_SESSION["shopping_cart"][0] = $item_array;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetPicks</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=League+Spartan:wght@100..900&display=swap" rel="stylesheet">
    <link rel="icon" href="img/Pet.png" type="image/png">
    <style>
        /* Product Detail Section */
        .product-detail {
            background-color: #fff;
            padding: 40px 20px;
        }

        .product-detail-container {
            display: flex;
            margin-top: 50px;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
        }

        .product-image img {
            width: 400px;
            height: auto;
            border: 1px solid white;
            padding: 10px;
            margin-right: 30px;
            border-radius: 15px;
        }

        .product-info {
            max-width: 600px;
            flex: 1;
            padding: 20px;
            background-color: #dee5e5;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
        }

        .product-info h1 {
            font-size: 2.5em;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }

        .product-description {
            font-size: 1.2em;
            color: #555;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .price {
            font-size: 1.8em;
            color: #088178;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .add-to-cart-btn {
            background-color: #088178;
            color: #fff;
            font-size: 1.1em;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            text-align: center;
        }

        .add-to-cart-btn:hover {
            background-color:#f9f9fb;
        }

        .add-to-cart-btn:focus {
            outline: none;
        }

        /* Back Button */
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #088178;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }

        .back-button:hover {
            background-color: #9db489;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .product-detail-container {
                flex-direction: column;
                align-items: center;
            }

            .product-image img {
                width: 300px;
                margin-bottom: 20px;
            }

            .product-info {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .product-info h1 {
                font-size: 2em;
            }

            .product-description {
                font-size: 1em;
            }

            .price {
                font-size: 1.3em;
            }

            .add-to-cart-btn {
                font-size: 1em;
                padding: 10px 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    
    <section id="header">
        <a href="#"><img src="img/Pet.png" class="logo" alt="logo"></a>
        <div>
            <ul id="navbar">
                <li><a class="active" href="index1.html">Home</a></li>
                <li><a href="Category.html">Categories</a></li>
                <li><a href="About.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="cart.html"><i class="fas fa-shopping-cart"></i></a></li>
                <li><a href="login.html"><i class="fas fa-user"></i></a></li>

            </ul>
        </div>
        
    </section>

    <div class="container">
        <h2>Product Details</h2>
        <a href="cart.php" class="cart-btn">🛒Cart</a>

        <div class="product-detail-container">
            <?php
                if(isset($_GET["id"])) {
                    $id = $_GET["id"];
                    $query = "SELECT * FROM tbl_product WHERE id='$id'";
                    $result = mysqli_query($connect, $query);
                    if(mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_array($result);
            ?>
            <div class="product-detail">
                <form method="post" action="productdetails.php?action=add&id=<?php echo $row["id"]; ?>">
                    <img src="img/<?php echo $row["image"]; ?>" class="product-img" />
                    <h4><?php echo $row["name"]; ?></h4>
                    <p>Price: <span>$<?php echo $row["price"]; ?></span></p>
                    <p>Description: <span><?php echo $row["description"]; ?></span></p>
                    <p>Stock: <span><?php echo $row["stock"]; ?></span></p>
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $row["stock"]; ?>" class="quantity">
                    <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
                </form>
                <h4>Product Details</h4>
                <span>PEDIGREE Dog Food - Chicken & Vegetables is a healthy and complete meal for your adult dog, packed with proteins (from chicken) & vitamins (from vegetables).As your adult dog grows, he needs all the energy and nourishment to continue living life to his fullest. Just two bowls a day will give him the nutrition he needs, and leading levels of antioxidant Vitamin E will keep his immune system young at heart</span>
            </div>
            <?php
                    }
                }
            ?>
        </div>
    </div>

    

    <section id="product1" class="section-p1">
        <h2>Featured Products</h2>
        <div class="pro-container">
            
            <div class="pro">
                <img src="img\product2.webp" alt="">
                <div class="des">
                    <span>Pedigree<span>
                    <h5> Adult Dog Chicken & Liver</h5>
                    <div class="5-star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Rs. 780</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            
            <div class="pro">
                <img src="img\Product4.webp" alt="">
                <div class="des">
                    <h5>Drools Adult Dog Chicken & Egg</h5>
                    <div class="5-star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Rs. 845</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro">
                <img src="img\Product5.webp" alt="">
                <div class="des">
                    <h5>Paw Print Pet Collar</h5>
                    <div class="5-star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Rs. 300</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            
            <div class="pro">
                <img src="img\Product8.webp" alt="">
                <div class="des">
                    <span><span>
                    <h5>Trillium Kasthuri Pet Shampoo 200ml</h5>
                    <div class="5-star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Rs. 950</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
        </div>
    </section>
    
    


    <footer class="section-p1">
        <div class="col">
            <img class="logo" src="img\Pet.png" alt="">
            <h4>Contact</h4>
            <p><strong>Address: </strong> 17 Medical Plaza, Wattala</p>
            <p><strong>Phone: </strong> 077 1236 789</p>
            <p><strong>Hours Opened: </strong> 10.00 - 18.00, Mon - Sat</p>
            <div class="follow">
                <h4>Follow Us</h4>
                <div class="icon">
                    <i class="fab fa-facebook-f"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-pintrest-p"></i>
                    <i class="fab fa-youtube"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <h4>About</h4>
            <a href="#">About Us</a>
            <a href="#">Delivery Information</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Contact Us</a>
    
        </div>
        <div class="col">
            <h4>About</h4>
            <a href="#">My Account</a>
            <a href="#">Sign In</a>
            <a href="#">View Cart</a>
            <a href="#">Track my order</a>
            <a href="#">Help</a>
    
        </div>
        <div class="install-app">
            <h3>Install App</h3>
            <div class="app-links">
                <img src="img\ins-apple.png" alt="Google Play" class="app-image">
                <img src="img\ins-play.png" alt="App Store" class="app-image">
            </div>
        
        <p>Secured Payment</p>
        <div class="secure-payment">
            <img src="img\master-crd.jpg" alt="master" class="master-image">
            <img src="img\amex.jpg" alt="Amex" class="amex-image">
            <img src="img\visa.jpg" alt="Visa" class="visa-image">
        </div>
        
    
        </div>
        <div class="copyright">
            <p>Copyright © 2024, PetPicks SriLanka</p>
            
        </div>
</body>

</html>
