 <!--Header section starts-->
    <header>
        <input type="checkbox" name="" id="toggler">
        <label for="toggler" class="fas fa-bars"></label>
        <a href="" class="logo"> SummerFlower<span>.</span></a>
        
        <nav class="navbar">
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#products">Products</a>
            <a href="#review">Review</a>
            <a href="#contact">Contact</a>
        </nav>
     <div class="icons">
    <a href="add_to_cart.php" class="fas fa-shopping-cart"></a>
    
    <!-- User Dropdown -->
    <div class="account-dropdown">
        <button class="user-btn">
            <i class="fas fa-user"></i> 
        </button>
        <ul class="account-menu">
            <li><a href="./login.php"><i class="fas fa-sign-in-alt"></i> SignUp</a></li>
        </ul>
    </div>
</div>
            <style>
               .icons {
    display: flex;
    gap: 20px;
    align-items: center;
    position: relative;
}

.icons a {
    color: black;
    font-size: 10px;
    text-decoration: none;
    transition: color 0.3s;
}

.icons a:hover {
    color: #ff3c3c;
}

/* User Dropdown */
.account-dropdown {
    position: relative;
}

.user-btn {
    background: #111;
    color: #fff;
    border: none;
    padding: 9px 12px;
    border-radius: 85px;
    cursor: pointer;
    font-size: 25px;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: background 0.3s;
}

.user-btn:hover {
    background: #ff3c3c;
}

.account-menu {
    display: none;
    position: absolute;
    top: 40px;
    right: 0;
    background: #111;
    border-radius: 5px;
    list-style: none;
    padding: 10px 0;
    min-width: 140px;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
    z-index: 100;
}

.account-menu li {
    padding: 8px 15px;
}

.account-menu li a {
    color: #fff;
    text-decoration: none;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.account-menu li:hover {
    background: #ff3c3c;
}

.account-menu li a:hover {
    color: #fff;
}

/* Show menu on hover */
.account-dropdown:hover .account-menu {
    display: block;
}
            </style>
        </ul>
    </div>
</div>
    </header>
     <!--Header section ends-->

     <script>
document.getElementById("userBtn").onclick = function() {
    document.getElementById("userModal").style.display = "flex";
}
document.querySelector(".close-modal").onclick = function() {
    document.getElementById("userModal").style.display = "none";
}
window.onclick = function(event) {
    if (event.target == document.getElementById("userModal")) {
        document.getElementById("userModal").style.display = "none";
    }
}
</script>