
<!DOCTYPE html>
<html lang="en">
<head>
    

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Responsive  Flower Website Design Tutorials</title>
     <!--Font awesome cdn link-->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <!--custom css file link-->
     <link rel="stylesheet" href="style.css"> 
</head>
<body>

   



        <!--Home section starts-->
       
     <section class="home" id="home">
        <div class="content">
            <h3>Fresh Flowers</h3>
            <span>Natural & beautiful flowers</span>
 <p>Our fresh flowers are more than just beautiful blooms — they are symbols of love, joy, and elegance. Perfect for every occasion, each bouquet is carefully crafted to make your moments unforgettable.</p>
            <a href="product.php" class="btn"> Shop Now</a>
        </div>
     </section>


    <!--Home section ends-->


  <!--About section starts-->
<section class="about" id="about">
    <h1 class="heading"><span>about</span> us</h1>
    <div class="row">
        <div class="video-container">
            <video src="./images/about-vid.mp4 " loop autoplay muted></video>
            <h3>best flowers sellers</h3>
        </div>
        <div class="content">
            <h3>why choose us?</h3>
<p>We deliver fresh, vibrant bouquets directly from growers—ensuring each arrangement is beautiful and long-lasting.</p>
 <p>Our expert florists handcraft every order with care and attention to detail, for weddings, gifts, or special events.</p>
            <a href="#" class="btn">Learn More</a>

        </div>
    </div>
</section>

  <!--About section ends-->

<!--icons section starts-->

<section class="icons-container">
    <div class="icons">
        <img src="./images/icon-1.png" alt="">
        <div class="info">
            <h3>Free delivery</h3>
            <span>on all orders</span>
        </div>
    </div>

    <div class="icons">
        <img src="./images/icon-2.png" alt="">
        <div class="info">
            <h3>2 days returns</h3>
            <span>Moneyback guarantee</span>
        </div>
    </div>

    <div class="icons">
        <img src="./images/icon-3.png" alt="">
        <div class="info">
            <h3>offer & gits</h3>
            <span>on all orders</span>
        </div>
    </div>

    <div class="icons">
        <img src="./images/icon-4.png" alt="">
        <div class="info">
            <h3>secure Payments</h3>
            <span>protected by paypal</span>
        </div>
    </div>
</section>

<!--icons section ends-->

<!--Products section stars-->


<!--Products section stars-->
<?php
session_start();
?>
<?php include 'db.php'; ?>
<?php include 'includes/header.php'; ?>


<!-- Fariin guul ah -->
<?php if (isset($_SESSION['success_message'])): ?>
    <div style="background: #d4edda; color: #155724; padding: 15px; margin: 20px auto; border-radius: 6px; width: 80%; text-align: center; font-weight: bold;">
        <?php 
            echo $_SESSION['success_message']; 
            unset($_SESSION['success_message']); // Clear after showing
        ?>
    </div>
<?php endif; ?>

<section class="products" id="products">
    <h1 class="heading">latest <span>products</span></h1>
    <div class="box-container">


    <?php
    // Ensure connection is established
    $conn = new mysqli("localhost", "root", "", "flowerfusion");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $result = mysqli_query($conn, "SELECT * FROM products");
    while($row = mysqli_fetch_assoc($result)) {
        $discountedPrice = $row['price'] - ($row['price'] * $row['discount'] / 100);
        echo '
        <div class="box">
            <span class="discount">-' . $row['discount'] . '%</span>
            <div class="image">
                <img src="images/' . htmlspecialchars($row['image']) . '" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart" title="Add to Wishlist"></a>
                    <a href="add_to_cart.php?product=' . urlencode($row['name']) . '&price=' . $discountedPrice . '&image=' . urlencode($row['image']) . '" class="cart-btn">Add to cart</a>
                    <a href="#" class="fas fa-share" title="Share"></a>
                </div>
            </div>
            <div class="content">
                <h3>' . htmlspecialchars($row['name']) . '</h3>
                <div class="price">$' . number_format($discountedPrice, 2) . ' <span>$' . number_format($row['price'], 2) . '</span></div>
            </div>
        </div>';
    }
    ?>
    
    </div>
</section>

    








<!--review section starts-->
<!-- review section starts -->
<section class="review" id="review">
    <h1 class="heading">Customer <span>Reviews</span></h1>

    <div class="box-container">
        <!-- Box 1 -->
        <div class="box">
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <p>I am very satisfied with the service and the quality of the flowers. Delivery was fast and everything was exactly as I expected.</p>
            <div class="user">
                <img src="./images/pic-1.png" alt="Customer 1">
                <div class="user-info">
                    <h3>Suheyb</h3>
                    <span>Happy Customer</span>
                </div>
            </div>
            <span class="fas fa-quote-right"></span>
        </div>

        <!-- Box 2 -->
        <div class="box">
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <p>The flowers were fresh and beautiful. I am impressed with the quality and will definitely order again. Thank you!</p>
            <div class="user">
                <img src="./images/pic-2.png" alt="Customer 2">
                <div class="user-info">
                    <h3>marwa osman</h3>
                    <span>Happy Customer</span>
                </div>
            </div>
            <span class="fas fa-quote-right"></span>
        </div>

        <!-- Box 3 -->
        <div class="box">
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <p>I ordered flowers as a gift and I loved how beautifully they were arranged. Delivery was fast and reliable.</p>
            <div class="user">
                <img src="./images/pic-3.png" alt="Customer 3">
                <div class="user-info">
                    <h3>Abdullahi Ali</h3>
                    <span>Happy Customer</span>
                </div>
            </div>
            <span class="fas fa-quote-right"></span>
        </div>

        <!-- Box 4 -->
        <div class="box">
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <p>The flowers were stunning! I will definitely choose this service again whenever I need a perfect gift.</p>
            <div class="user">
                <img src="./images/pic-4.jpg" alt="Customer 4">
                <div class="user-info">
                    <h3>Sofia updi</h3>
                    <span>Happy Customer</span>
                </div>
            </div>
            <span class="fas fa-quote-right"></span>
        </div>
    </div>
</section>
<!-- review section ends -->

<!--review section ends-->


<!--contact section starts-->
<section class="contact" id="contact">
    <h1 class="heading"><span>contact</span> us</h1>
    <div class="row">
        <form action="submit_contact.php" method="POST">
            <input type="text" name="name" class="box" placeholder="Name" required>
            <input type="email" name="email" class="box" placeholder="Email" required>
            <input type="text" name="number" class="box" placeholder="Number" required>
            <textarea name="message" class="box" placeholder="Message" cols="30" rows="10" required></textarea>
            <input type="submit" value="Send Message" class="btn">
        </form>
        <div class="image">
            <img src="./images/contact-img.svg" alt="Contact Us">
        </div>
    </div>
</section>
<!--contact section ends-->

<!--footer section starts-->
<section class="footer">
    <div class="box-container">
         
        <div class="box">
            <h3>quick links</h3>
            <a href="./index.php">home</a>
            <a href="#">about</a>
            <a href="#">products</a>
            <a href="#">review</a>
            <a href="#">contact</a>
        </div>
        <div class="box">
            <h3>Extra links</h3>
            <a href="./admin/login.php" class="admin-login-btn">Admin Login</a>
            <a href="./login.php">my account</a>
            <a href="cart.php">my order</a>
            <a href="#">my favorites</a>
        </div>
        <div class="box">
            <h3>Locations</h3>
            <a href="#">india</a>
            <a href="#">USA</a>
            <a href="#">France</a>
            <a href="#">Japan</a>
            <a href="#">Ukraine</a>
        </div>

        <div class="box">
            <h3>contact info</h3>
            <a href="#">+225 637578232</a>
            <a href="#">safa@gmail.com</a>
            <a href="#">hargeiss, somaliland - 500203</a>
          <img src="./images/payment.png" alt="">
       
        </div>
    </div>
    <div class="credit">
        &copy; Created by <span> [SA]</span> All Right Reserved.
    </div>
</section>

<!--footer section ends-->






</body>
</html>