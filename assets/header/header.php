<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title> Header</title>

  <!-- Custom CSS -->
   <!-- <link rel="stylesheet" href="/Ashish-Oswal-Uniforms/assets/css/header.css"> -->

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  


</head>
<body>

  <!-- Header Navbar -->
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
            <a class="nav-link active" href="#carousel slide">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#about-us">About Us</a>
          </li>
          <li class="nav-item dropdown">
  <a
    class="nav-link dropdown-toggle"
    href="index.php#our-products"
    id="productsDropdown"
    role="button"
    data-bs-toggle="dropdown"
    aria-expanded="false"
  >
     Our Products
  </a>
 <ul class="dropdown-menu" aria-labelledby="productsDropdown">
  <li><a class="dropdown-item" href="products.php#shirts">Shirts</a></li>
  <li><a class="dropdown-item" href="products.php#trousers">Trousers & Skirts</a></li>
  <li><a class="dropdown-item" href="products.php#blazers">Blazers</a></li>
  <li><a class="dropdown-item" href="products.php#sportswear">Sportswear</a></li>
  <li><a class="dropdown-item" href="products.php#sweaters">Sweaters & Jackets</a></li>
</ul>

</li>
          <li class="nav-item">
            <a class="nav-link" href="#contact">Contact Us</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
    </nav>
  </header>


  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
