<?php
$host = "localhost";
$user = "root";  
$pass = "";   
$dbname = "db"; 

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
<!DOCTYPE html> 
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetPicks</title>
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">


    
    <!-- Favicon -->
    <link rel="icon" href="img/Pet.png" type="image/png">
    <link rel="stylesheet" href="style1.css">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=League+Spartan:wght@100..900&display=swap" rel="stylesheet">

    
</head>

<body>



<!-- Header -->
    
    <section id="header">
        <a href="#"><img src="img/Pet.png" class="logo" alt="logo"></a>
        <div>
            <ul id="navbar">
                <li><a class="active" href="index1.php">Home</a></li>
                <li><a href="Category.php">Categories</a></li>
                <li><a href="About.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="cart.php"><i class="fas fa-shopping-cart"></i></a></li>
                <li><a href="login.php"><i class="fas fa-user"></i></a></li>
                <li><a href="registration.php" class="btn-signup">Sign Up</a></li>

            </ul>
        </div>
        
    </section>
    
<!-- Home Page images with text moving together -->
<section id="slider"> 
    <div class="slides">
        <!-- Slide 1 -->
        <div class="slide">
            <div class="slide-content">
                <div class="hero-text">
                    <h4>Pet Lover's Deals</h4>
                    <h2>For Your Furry Friends</h2>
                    <h1>Shop Premium Pet Product</h1>
                    <button>Shop Now</button>
                </div>
                <img src="img/slide1.jpg" alt="Slide 1">
            </div>
        </div>
        <!-- Slide 2 -->
        <div class="slide">
            <div class="slide-content">
                <div class="hero-text">
                    <h4>Exclusive Offers</h4>
                    <h2>Best for Your Pets</h2>
                    <h1>Healthy & Nutritious Products</h1>
                    
                </div>
                <img src="img/slide2.jpeg" alt="Slide 2">
            </div>
        </div>
    </div>
    <!-- Navigation arrows -->
    <a class="prev" onclick="moveSlide(-1)">&#10094;</a>
    <a class="next" onclick="moveSlide(1)">&#10095;</a>
</section>

<section id="feature" class="section-p1">
    <div class="fe-box" >
        <img src="img\free-shipping.png" alt="">
        <h6>Free Shipping</h6>
    </div>
    <div class="fe-box" >
        <img src="img\fast-delivery.jpg" alt="">
        <h6>Fast Delivery</h6>
    </div>
    <div class="fe-box" >
        <img src="img\support24.jpg" alt="">
        <h6>24/7 Support</h6>
    </div>
    <div class="fe-box" >
        <img src="img\save money.jpeg" alt="">
        <h6>Save Money</h6>
    </div>

    </div>
    <div class="fe-box" >
        <img src="img\payment options.webp" alt="">
        <h6>Flexible Payment Option</h6>
    </div>
</section>

<section id="product1" class="section-p1">
    <h2>Featured Products</h2>
    <p>Top Choice For Your Pets</p>
    <div class="pro-container">
        <div class="pro">
            <a href="productdetails.html"><img src="img\product1.jpeg" alt=""></a>
            <div class="des">
                <span>Pedigree<span>
                <h5>Adult Dog Chicken & Vegetables</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 2890</h4>
            </div>
            <a href="productdetails.html"><i class="fal fa-shopping-cart cart"></i></a>
        </div>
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
            <img src="img\Product3.webp" alt="">
            <div class="des">
                <span><span>
                <h5>Drools Adult Cat Ocean Fish</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 555</h4>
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
            <img src="img\Product6.webp" alt="">
            <div class="des">
                <h5>Grooming Brush</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 350</h4>
            </div>
            <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
        </div>
        <div class="pro">
            <img src="img\Product7.webp" alt="">
            <div class="des">
                <h5>Red & Black Double-Sided Brush</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 1,150</h4>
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

<section id="banner" class="section-m1">
    <h4>Enjoy your Offer</h4>
    <h2>Up to <span>50% off</span> for all things</h2>
    <button class="normal"><a href="Category.html">Explore More</button></a>
</section>

<section id="product1" class="section-p1">
    <h2>New Arrivals</h2>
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
            <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
        </div>
        <div class="pro">
            <img src="product10.webp" alt="">
            <div class="des">
                <h5>Rectangular Cuddler Pet Bed</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>From Rs. 4,000</h4>
            </div>
            <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
        </div>
        <div class="pro">
            <img src="Product11.webp" alt="">
            <div class="des">
                <h5>Dog Poop Scooper</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 1,100</h4>
            </div>
            <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
        </div>
        <div class="pro">
            <img src="img\Product12.webp" alt="">
            <div class="des">
                <h5>Cat Scratching Tower</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 2,890</h4>
            </div>
            <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
        </div>
        <div class="pro">
            <img src="img\product13.webp" alt="">
            <div class="des">
                <h5>Petma Strawberry Scented Deodorant Spray for Dogs & Cats 100ml</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 675</h4>
            </div>
            <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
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
            <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
        </div>
        <div class="pro">
            <img src="img\Product15.webp" alt="">
            <div class="des">
                <h5>Royal Canin Babydog Milk</h5>
                <div class="5-star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>Rs. 10,500</h4>
            </div>
            <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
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
</footer>
    <script src="script.js"></script>
</body>
</html>
