<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: inde1.html");
    exit();
}

// Ensure $firstname is set to avoid undefined variable errors
$firstname = isset($_SESSION['firstname']) ? $_SESSION['firstname'] : 'Guest';
?>

<?php 
    session_start();
    $connect = mysqli_connect("localhost", "root", "", "tset");
    
    if (!$connect) {
        die("Connection failed: " . mysqli_connect_error());
    }
    

    if(isset($_POST['add_to_cart'])){
        $name = $_POST['name'];
        $price = $_POST['price'];
        $image = $_POST['image'];
        $quantity = 1;
     
        $select_cart = mysqli_query($connect, "SELECT * FROM cart WHERE name = '$name'");
     
        if(mysqli_num_rows($select_cart) > 0){
           $message[] = 'product already added to cart';
        }else{
           $query = "INSERT INTO cart(name , price , image , quantity) VALUES ( '$name' , '$price' , '$image' , '$quantity')";
           $insert_product = mysqli_query($connect,$query); 
           $message[] = 'product added to cart succesfully';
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
    
    <!-- Styles & Fonts -->
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=League+Spartan:wght@100..900&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" href="img/Pet.png" type="image/png">

    <style>
        .profile-container {
            position: relative;
            display: inline-block;
        }
        .profile-icon {
            font-size: 24px;
            color: black;
            cursor: pointer;
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            box-shadow: 0px 4px 8px rgba(215, 212, 212, 0.48);
            min-width: 250px;
            border-radius: 8px;
            overflow: hidden;
            padding: 12px 20px; /* Add padding for spacing */
            font-size: 20px; /* Slightly bigger text */
        }
        .dropdown-menu a {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: black;
        }
        .dropdown-menu a:hover {
            background-color: #ddd;
        }
        .profile-container:hover .dropdown-menu {
            display: block;
        }
        .welcome-message {
            padding: 15px;+++
            color: black;
            background-color: white;
            text-align: center;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
            margin-bottom: 10px; /* Add spacing below */
            
        }
        .dropdown-menu a:nth-child(3) { /* Target "Logout" link */
           margin-top: 15px; /* Add more spacing above Logout */
           
          padding-top: 20px; /* Extra padding */
        }
        /* Styling Fixes */
        .about-header {
            background-image: url('img/banner2.webp');
            width: 100%;
            height: 40vh;
            background-size: cover;
            display: flex;
            justify-content: center;
            text-align: center;
            flex-direction: column;
            padding: 20px;
        }

        .food-header h1 {
            margin-top: 30px;
            margin-bottom: 5px;
            text-align: left;
            padding-left: 100px;
            color: #066d5b;
            font-weight: bold;
        }

        #product1 {
            margin-top: 0;
            padding-top: 0;
        }

        .product-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            justify-content: center;
            align-items: stretch;
            padding: 20px;
        }

        .product-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            text-align: center;
        }

        .product-card:hover {
            transform: scale(1.05);
        }

        .product-img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            width: 200px; /* Adjust the width as needed */
            height: 250px; /* Adjust the height as needed */
            object-fit: cover; /* Ensures images maintain aspect ratio and fill the space */
            display: block;
            margin: 0 auto;
        }

        .add-btn {
            font-size: 14px;
            font-weight: 600;
            padding: 10px 20px;
            color: #fff;
            background-color: #088178;
            border-radius: 30px;
            cursor: pointer;
            border: none;
            outline: none;
            transition: 0.3s ease-in-out;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 10px;
            display: inline-block;
        }

        .add-btn:hover {
            background-color: #066b60;
            transform: scale(1.05);
        }

        .add-btn:active {
            background-color: #055a4e;
            transform: scale(0.98);
        }
        #product1 .product-card .des i{
            font-size: 12px;
            color: rgb(243, 181, 25);
        }
        #product1 .product-card .des h5 {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        #product1 .product-card .des h4{
            padding-top:7px ;
            font-size: 15px;
            font-weight: 700;
            color: #088178;
        }
        /* Add Button */
        .add {
    width: 50px;
    height: 50px;
    float: right;
    background-color: #00a99d;
    box-shadow: var(--outer-shadow);
    padding: 1rem;
    margin: 1rem;
    border-radius: 50%;
    text-align: center;
    margin-right:100px;
    text-decoration: none;
   }

    </style>
</head>

<body>
<!-- Header -->
<section id="header">
        <a href="#"><img src="img/Pet.png" class="logo" alt="logo"></a>
        <div>
            <ul id="navbar">
                <li><a href="index1.html">Home</a></li>
                <li><a class="active" href="Category.php">Categories</a></li>
                <li><a href="About.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="cart.php"><i class="fas fa-shopping-cart"></i></a></li>
                <li>
                    
                    <div class="profile-container">
                        <i class="fas fa-user-circle profile-icon"></i>
                        <div class="dropdown-menu">
                            <div class="welcome-message">Hello, <?php echo htmlspecialchars($firstname); ?>!</div>
                            <a href="myaccount.php">My Account</a>
                            <a href="index1.html">Logout</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- Page Header -->
<section id="page-header" class="about-header">
    <h1>DOG</h1>
</section>
<a href="insert.php" class="add">+</a>

<!-- Food Section -->
<div class="food-header">
    <h1>Food</h1>
</div>

<section id="product1" class="section-p1">
    <div class="product-container">
        <?php
        $query = "SELECT * FROM tbl_product ORDER BY id ASC";
        $result = mysqli_query($connect, $query);
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_array($result)) {
        ?>
        <div class="product-card">
            <form method="post" action="category2.php?action=add&id=<?php echo $row["id"]; ?>">
                <a href="productdetails.html">
                    <img src="img/<?php echo $row["image"]; ?>" alt="<?php echo $row["name"]; ?>" class="product-img">
                </a>
                <div class="des">
                    <h5><?php echo $row["name"]; ?></h5>
                    <div class="5-star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Rs. <?php echo $row["price"]; ?></h4>
                    
                    <input type="hidden" name="name" value="<?php echo $row["name"]; ?>">
                    <input type="hidden" name="price" value="<?php echo $row["price"]; ?>">
                    <input type="hidden" name="image" value="<?php echo $row['image'];?>">
                </div>
                <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
            </form>
        </div>
        <?php
            }
        }
        mysqli_close($connect);
        ?>
    </div>
</section>

    
<!---Snacks & Treats---->
<div class="food-header">
    <h1>Snacks & Treats</h1>
</div>
<section id="product1" class="section-p1">
    <div class="pro-container">
        <div class="pro">
            <img src="img\treat1.webp" alt="">
            <div class="des">
                <h5>Woofbix Dog Biscuits 200g</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs 580</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
        <div class="pro">
            <img src="img\treat2.webp" alt="">
            <div class="des">
                <h5>Dog Minis Chicken 120g</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>From Rs. 1450</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
        <div class="pro">
            <img src="img\treat3.webp" alt="">
            <div class="des">
                <h5>Dog Maxis 180g</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 1,750</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
        <div class="pro">
            <img src="img\treat4.webp" alt="">
            <div class="des">
                <h5>Vetgrow Bone Flakes 100g</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 220</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
        <div class="pro">
            <img src="img\treat5.webp" alt="">
            <div class="des">
                <h5>Beaphar Fresh Breath Easy Dog Treat 150g</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs.1,290</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
        <div class="pro">
            <img src="img\treat6.webp" alt="">
            <div class="des">
                <h5>Sprats and Moringa Buddies Dog Treats with Vitamin-E 150g</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 900</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
        <div class="pro">
            <img src="img\treat7.webp" alt="">
            <div class="des">
                <h5>JA! Chicken Chewing Strips for Dogs (20 Pieces)</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 450</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
        <div class="pro">
            <img src="img\treat8.webp" alt="">
            <div class="des">
                <h5>T&A Chicken Liver Treats</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 500</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
    </div>
</section>

<!--- Health & Wellness---->
<div class="food-header">
    <h1>Health & Wellness</h1>
</div>
<section id="product1" class="section-p1">
    <div class="pro-container">
        <div class="pro">
            <img src="img\Product9.webp" alt="">
            <div class="des">
                <h5>Vetzyme Stress Powder 150g</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs 2,800</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
        
        
        <div class="pro">
            <img src="img\Product14.webp" alt="">
            <div class="des">
                <h5>Vetgrow Red Dogs 200ml</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 1,500</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
        <div class="pro">
            <img src="img\hnm1.webp" alt="">
            <div class="des">
                <h5>Frontline Spot On Dog</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 1,800</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
        <div class="pro">
            <img src="img\Product16.webp" alt="">
            <div class="des">
                <h5>Pet Medicine Feeder</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 780</h4>
            </div>
            <button type="submit" name="add_to_cart" class="add-btn">Add to Cart</button>
        </div>
    </div>
</section>

<!----Footer--->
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
</footer>
    
</body>
</html>