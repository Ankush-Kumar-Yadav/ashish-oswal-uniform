<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Our Products</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

  <!-- Custom CSS -->

  <link rel="stylesheet" href="assets/css/products.css" />
  <link rel="stylesheet" href="assets/css/header.css">
  <link rel="stylesheet" href="assets/css/footer.css">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg">
      <div class="container">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="index.html">
          <img src="assets/img/logo.png" alt="Logo" class="img-fluid ms-3 me-2">
        </a>

        <!-- Toggler button for mobile -->
       <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="offcanvas"
      data-bs-target="#mobileMenu"
      aria-controls="mobileMenu"
    >
      <span class="navbar-toggler-icon"></span>
    </button>

        <!-- Navbar Links -->
       <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <ul id="links" class="navbar-nav ms-auto me-3">
          <li class="nav-item">
            <a class="nav-link active" href="index.php#carousel slide">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="index.php#about-us">About Us</a>
          </li>
          <li class="nav-item dropdown">
  <a
    class="nav-link dropdown-toggle"
    href="#"
    id="productsDropdown"
    role="button"
    data-bs-toggle="dropdown"
    aria-expanded="false"
  >
     Our Products
  </a>
 <ul class="dropdown-menu" aria-labelledby="productsDropdown">
  <li><a class="dropdown-item" href="#shirts">Shirts</a></li>
  <li><a class="dropdown-item" href="#trousers">Trousers & Skirts</a></li>
  <li><a class="dropdown-item" href="#blazers">Blazers</a></li>
  <li><a class="dropdown-item" href="#sportswear">Sportswear</a></li>
  <li><a class="dropdown-item" href="#sweaters">Sweaters & Jackets</a></li>
</ul>

</li>
          <li class="nav-item">
            <a class="nav-link" href="index.php#contact">Contact Us</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
    </nav>
  </header>

  <!-- 🔹 Hero Section -->
  <section class="py-5 text-center bg-dark text-white">
    <div class="container">
      <h1 class="display-5 fw-bold">Our Products</h1>
      <p class="lead">We manufacture and supply high-quality school and corporate uniforms with full customization options for bulk orders.</p>
    </div>
  </section>

  <!-- 🔹 Products Section -->
  <section class="bg-light">
    <div class="container">

      <!-- Shirts -->
      <h2 id="shirts"  class="mb-4 mt-5 fw-bold">Shirts</h2>
      <div class="row g-4 mb-5">
        <!-- Plain School Shirts -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/shirt_plain.jpg" class="card-img-top" alt="Plain Shirt" />
            <div class="card-body">
              <h5 class="card-title">Plain Shirt</h5>
              <p class="card-text">High-quality plain shirts, perfect for daily school uniforms and for corporates.</p>
              <p><strong>Sizes:</strong> S – XXL</p>
              <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact"  class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>

        <!-- Shirts with Custom Logo & Embroidery -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/shirt_logo.jpg" class="card-img-top" alt="Custom Logo Shirt" />
            <div class="card-body">
              <h5 class="card-title">Custom Logo & Embroidery Shirts</h5>
              <p class="card-text">Personalize shirts with your school or corporate logo using high-quality embroidery.</p>
              <p><strong>Sizes:</strong> S – XXL</p>
              <p><strong>Available Colors:</strong> White, Light Blue, Grey, Navy</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>

        <!-- Shirts for Marketing Use -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/shirt_marketing.jpg" class="card-img-top" alt="Marketing Shirt" />
            <div class="card-body">
              <h5 class="card-title">Shirts for Marketing Use</h5>
              <p class="card-text">Bright and eye-catching shirts ideal for marketing campaigns, events, and promotions.</p>
              <p><strong>Sizes:</strong> S – XXL</p>
              <p><strong>Available Colors:</strong> Red, Yellow, Blue, White</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Trousers & Skirts -->
      <h2  id="trousers" class="mb-4 fw-bold">Trousers & Skirts</h2>
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/trouser1.jpg" class="card-img-top" alt="Trousers" />
            <div class="card-body">
              <h5 class="card-title">Boys’ Uniform Trousers</h5>
              <p class="card-text">Smart-fit trousers for daily school wear. Designed for comfort and durability.</p>
              <p><strong>Sizes:</strong> 26–42</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/skirt1.jpg" class="card-img-top" alt="School Skirt" />
            <div class="card-body">
              <h5 class="card-title">Girls’ Pleated Skirt</h5>
              <p class="card-text">Classic pleated skirt with adjustable waist. Available in all school colors.</p>
              <p><strong>Sizes:</strong> Kids to Adult</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/trouser2.jpg" class="card-img-top" alt="Formal Trousers" />
            <div class="card-body">
              <h5 class="card-title">Corporate Trousers</h5>
              <p class="card-text">Elegant trousers for office staff with fabric and fit customization available.</p>
              <p><strong>Sizes:</strong> 28–44</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Blazers -->
      <h2  id="blazers" class="mb-4 fw-bold">Blazers</h2>
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/blazer1.jpg" class="card-img-top" alt="School Blazer" />
            <div class="card-body">
              <h5 class="card-title">School Blazer</h5>
              <p class="card-text">Premium school blazers with optional embroidered logo and custom lining.</p>
              <p><strong>Sizes:</strong> Kids to Adult</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/blazer2.jpg" class="card-img-top" alt="Office Blazer" />
            <div class="card-body">
              <h5 class="card-title">Corporate Blazer</h5>
              <p class="card-text">Elegant formal blazers for professional settings. Available in various colors and fabrics.</p>
              <p><strong>Sizes:</strong> S – XXL</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/blazer3.jpg" class="card-img-top" alt="Girls Blazer" />
            <div class="card-body">
              <h5 class="card-title">Girls' Tailored Blazer</h5>
              <p class="card-text">Comfortable tailored fit with double stitching. Ideal for formal school wear.</p>
              <p><strong>Sizes:</strong> Kids to XL</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Sportswear -->
      <h2  id="sportswear" class="mb-4 fw-bold">Sportswear</h2>
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/sports1.jpg" class="card-img-top" alt="Polo Shirt" />
            <div class="card-body">
              <h5 class="card-title">Sports Polo T-Shirt</h5>
              <p class="card-text">Custom-colored polos for school or team uniforms. Add house colors and names.</p>
              <p><strong>Sizes:</strong> XS – XL</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/sports2.png" class="card-img-top" alt="Track Suit" />
            <div class="card-body">
              <h5 class="card-title">Tracksuit</h5>
              <p class="card-text">Complete tracksuit set for physical education programs. Multiple designs available.</p>
              <p><strong>Sizes:</strong> Kids to Adults</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/sports3.png" class="card-img-top" alt="Team Jersey" />
            <div class="card-body">
              <h5 class="card-title">Team Jerseys</h5>
              <p class="card-text">Fully customizable jerseys for school and college sports teams. Names and numbers can be printed.</p>
              <p><strong>Sizes:</strong> All sizes</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Sweaters & Jackets -->
      <h2 id="sweaters" class="mb-4 fw-bold">Sweaters & Jackets</h2>
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/sweater1.jpg" class="card-img-top" alt="School Sweater" />
            <div class="card-body">
              <h5 class="card-title">School Sweater</h5>
              <p class="card-text">Warm wool-blend sweater with ribbed cuffs. Choose from v-neck or round-neck styles.</p>
              <p><strong>Sizes:</strong> Kids to Adults</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/jacket1.png" class="card-img-top" alt="Zip Jacket" />
            <div class="card-body">
              <h5 class="card-title">Zip-Up Jacket</h5>
              <p class="card-text">Lightweight zip jackets perfect for winter uniforms. Available with fleece lining.</p>
              <p><strong>Sizes:</strong> S – XXL</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="assets/img/jacket2.jpg" class="card-img-top" alt="Corporate Jacket" />
            <div class="card-body">
              <h5 class="card-title">Corporate Winter Jacket</h5>
              <p class="card-text">Professional jackets for corporate staff. Available in solid and company colors.</p>
              <p><strong>Sizes:</strong> M – XXXL</p>
               <p><strong>Available Colors:</strong> White, Light Blue, Cream</p>
              <a href="index.php#contact" class="btn btn-outline-dark btn-sm rounded-pill">Request Custom Order</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- 🔹 Custom Order CTA Section -->
  <section id="custom-orders" class="py-5 bg-white">
    <div class="container text-center">
      <h2 class="fw-bold mb-3">We Accept Bulk & Customized Orders</h2>
      <p class="mb-4">Partner with us to create fully customized uniforms for your school, college, or company. Choose fabrics, colors, logo embroidery, and get delivery on time — every time.</p>
      <a href="index.php#contact" class="btn btn-dark btn-lg rounded-pill">Get in Touch</a>
    </div>
  </section>
<?php include('assets/footer/footer.php')?>
  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
