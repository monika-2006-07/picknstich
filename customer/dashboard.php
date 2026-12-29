<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PickNstich | Customer Dashboard</title>

    <link rel="stylesheet" href="../css/customer.css">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <div class="logo">
        <i class="fa-solid fa-scissors"></i>
        Pick<span>N</span>stich
    </div>

    <nav>
        <a href="dashboard.php" class="active">Home</a>
        <a href="designs.php">Designs</a>
        <a href="shops.php">Tailor Shops</a>
        <a href="liked-shops.php">Favourites</a>
        <a href="track-order.php">My Orders</a>
    </nav>

    <div class="nav-right">

        <button class="notification">
            <i class="fa-regular fa-bell"></i>
        </button>

        <div class="profile">
            <i class="fa-solid fa-circle-user"></i>
            <span>Customer</span>
        </div>

    </div>

</header>


<!-- HERO SECTION -->

<section class="hero">

    <div class="hero-content">

        <p class="welcome">WELCOME TO PICKNSTICH</p>

        <h1>
            Your Style,<br>
            Your Design,<br>
            <span>Your Perfect Stitch!</span>
        </h1>

        <p class="hero-description">
            Discover beautiful dress designs, find expert tailors
            and create your own fashion style.
        </p>

        <div class="hero-buttons">

            <a href="designs.php" class="primary-btn">
                Explore Designs
                <i class="fa-solid fa-arrow-right"></i>
            </a>

            <a href="shops.php" class="secondary-btn">
                Find Tailors
            </a>

        </div>

    </div>

    <div class="hero-image">

        <img
        src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=700"
        alt="Fashion Model">

        <div class="floating-card">
            <i class="fa-solid fa-heart"></i>
            <div>
                <strong>Your Style Matters!</strong>
                <small>Design your dream outfit</small>
            </div>
        </div>

    </div>

</section>


<!-- QUICK ACCESS -->

<section class="quick-section">

    <div class="section-heading">

        <div>
            <p class="small-title">EXPLORE PICKNSTICH</p>
            <h2>What would you like to do?</h2>
        </div>

    </div>


    <div class="quick-grid">

        <a href="designs.php" class="quick-card">

            <div class="icon purple">
                <i class="fa-solid fa-shirt"></i>
            </div>

            <h3>Explore Designs</h3>

            <p>Discover trending dress collections.</p>

            <span>Explore <i class="fa-solid fa-arrow-right"></i></span>

        </a>


        <a href="downloadable.php" class="quick-card">

            <div class="icon pink">
                <i class="fa-solid fa-cloud-arrow-down"></i>
            </div>

            <h3>Download Designs</h3>

            <p>Save your favourite dress designs.</p>

            <span>Download <i class="fa-solid fa-arrow-right"></i></span>

        </a>


        <a href="shops.php" class="quick-card">

            <div class="icon orange">
                <i class="fa-solid fa-shop"></i>
            </div>

            <h3>Find Tailors</h3>

            <p>Connect with registered tailor shops.</p>

            <span>Find Shops <i class="fa-solid fa-arrow-right"></i></span>

        </a>


        <a href="measurement.php" class="quick-card">

            <div class="icon green">
                <i class="fa-solid fa-ruler-combined"></i>
            </div>

            <h3>My Measurements</h3>

            <p>Save your body measurements.</p>

            <span>Enter Details <i class="fa-solid fa-arrow-right"></i></span>

        </a>

    </div>

</section>


<!-- FEATURED DESIGNS -->

<section class="design-section">

    <div class="section-heading">

        <div>
            <p class="small-title">TRENDING COLLECTION</p>
            <h2>Popular Dress Designs</h2>
        </div>

        <a href="designs.php" class="view-all">
            View All <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>


    <div class="design-grid">


        <div class="design-card">

            <img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=500"
            alt="Traditional Dress">

            <div class="design-info">

                <span class="tag">Traditional</span>

                <h3>Elegant Traditional Wear</h3>

                <p>Beautiful ethnic fashion collection.</p>

                <button onclick="saveDesign(this)">
                    <i class="fa-regular fa-heart"></i> Save Design
                </button>

            </div>

        </div>


        <div class="design-card">

            <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500"
            alt="Party Wear">

            <div class="design-info">

                <span class="tag">Party Wear</span>

                <h3>Designer Party Wear</h3>

                <p>Perfect outfits for special occasions.</p>

                <button onclick="saveDesign(this)">
                    <i class="fa-regular fa-heart"></i> Save Design
                </button>

            </div>

        </div>


        <div class="design-card">

            <img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=500"
            alt="Modern Dress">

            <div class="design-info">

                <span class="tag">Modern</span>

                <h3>Modern Fashion Style</h3>

                <p>Explore your unique fashion identity.</p>

                <button onclick="saveDesign(this)">
                    <i class="fa-regular fa-heart"></i> Save Design
                </button>

            </div>

        </div>

    </div>

</section>


<!-- FOOTER -->

<footer>

    <div class="footer-logo">
        <i class="fa-solid fa-scissors"></i>
        PickNstich
    </div>

    <p>
        Your fashion journey starts here.
        Design it. Stitch it. Wear it.
    </p>

    <p class="copyright">
        © 2026 PickNstich. All Rights Reserved.
    </p>

</footer>


<script src="../js/customer.js"></script>

</body>
</html>