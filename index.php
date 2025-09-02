<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>main</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

     
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

   <link rel="stylesheet" href="assets/css/style.css">
   <link rel="stylesheet" href="assets/css/header.css">
   <link rel="stylesheet" href="assets/css/footer.css">
</head>
<body>
<?php include('assets/header/header.php')?>
  <main>
    <section>
      <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="assets/img/shirts.png" class="d-block" alt="Banner 1" />
          </div>
          <div class="carousel-item">
            <img src="assets/img/trousers-skirts-banner.jpg" class="d-block" alt="Banner 2" />
          </div>
          <div class="carousel-item">
            <img src="assets/img/blazers-banner.jpg" class="d-block" alt="Banner 3" />
          </div>
          <div class="carousel-item">
            <img src="assets/img/sports-wear-banner.jpg" class="d-block" alt="Banner 4" />
          </div>
          <div class="carousel-item">
            <img src="assets/img/sweater-jacket-banner.png" class="d-block" alt="Banner 5" />
          </div>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>

        <!-- Indicators -->
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Banner 1"></button>
          <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="1" aria-label="Banner 2"></button>
          <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="2" aria-label="Banner 3"></button>
          <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="3" aria-label="Banner 4"></button>
          <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="4" aria-label="Banner 5"></button>
        </div>
      </div>
    </section>

<!-- About Us Section -->
<section class="about-section py-5 bg-light" id="about-us">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Text Column -->
     <div class="col-lg-6 mb-4 mb-lg-0">
  <h2 class="section-title mb-4">About Us</h2>
  <p class="lead text-muted">
    Founded by <strong>Ashish Oswal</strong>, we are a trusted manufacturing company specializing in high-quality school uniforms and corporate wear. Our garments are designed to offer exceptional comfort, durability, and a polished, professional appearance.
  </p>
  <p class="text-muted">
    With modern production capabilities and years of industry experience, we take pride in delivering uniforms that align with institutional standards—whether for schools or workplaces—and consistently exceed expectations.
  </p>
  <a href="#our-products" class="btn btn-dark btn-lg mt-3 rounded-pill">Explore Our Products</a>
</div>

      <!-- Image Column -->
      <div class="col-lg-6 text-center">
        <img src="assets/img/uniform-logo (2).png" alt="Manufacturing Facility" class="img-fluid rounded shadow-sm about-img" />
      </div>

    </div>
  </div>
</section>

    
     <!-- Our Products Section -->
<section class="py-5 bg-light" id="our-products">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">Our Products</h2>
    <div class="row g-4">
      
      <!-- Shirt Card -->
        <div class="col-md-4">
          <div class="card product-card h-100 text-center shadow-sm border-0">
            <img src="assets/img/shirts.png" class="card-img-top" alt="Shirts">
            <div class="card-body">
              <h5 class="card-title">Shirts</h5>
              <p class="card-text">Smart, durable shirts ideal for both students and corporate staff—offering comfort, breathability, and a neat appearance all day.</p>
              <a href="products.php#shirts" class="btn btn-outline-dark rounded-pill">View Shirts</a>
            </div>
          </div>
        </div>
      <!-- Trousers & Skirts Card -->
      <div class="col-md-4">
        <div class="card product-card h-100 text-center shadow-sm border-0">
          <img src="assets/img/trousers-skirts-banner.jpg" class="card-img-top" alt="Trousers & Skirts">
          <div class="card-body">
            <h5 class="card-title">Trousers & Skirts</h5>
            <p class="card-text">Smart-fit trousers and pleated skirts tailored for daily school use and durability.</p>
            <a href="products.php#trousers" class="btn btn-outline-dark rounded-pill">View Trousers & Skirts</a>
          </div>
        </div>
      </div>

      <!-- Blazers Card -->
      <div class="col-md-4">
        <div class="card product-card h-100 text-center shadow-sm border-0">
          <img src="assets/img/blazers-banner.jpg" class="card-img-top" alt="Blazers">
          <div class="card-body">
            <h5 class="card-title">Blazers</h5>
            <p class="card-text">Classic school blazers for a polished look, crafted from premium fabric for long-lasting wear.</p>
            <a href="products.php#blazers" class="btn btn-outline-dark rounded-pill">View Blazers</a>
          </div>
        </div>
      </div>

      <!-- Sports Wear Card -->
      <div class="col-md-4">
        <div class="card product-card h-100 text-center shadow-sm border-0">
          <img src="assets/img/sports-wear-banner.jpg" class="card-img-top" alt="Sports Wear">
          <div class="card-body">
            <h5 class="card-title">Sports Wear</h5>
            <p class="card-text">Flexible and breathable sports uniforms perfect for school physical activities and events.</p>
            <a href="products.php#sweaters" class="btn btn-outline-dark rounded-pill">View Sports Wear</a>
          </div>
        </div>
      </div>

      <!-- Sweaters & Jackets Card -->
      <div class="col-md-4">
        <div class="card product-card h-100 text-center shadow-sm border-0">
          <img src="assets/img/sweater-jacket-banner.png" class="card-img-top" alt="Sweaters & Jackets">
          <div class="card-body">
            <h5 class="card-title">Sweaters & Jackets</h5>
            <p class="card-text">Warm and professional sweaters and jackets designed to keep students and corporate teams comfortable during colder days.</p>
            <a href="sweaters-jackets.html" class="btn btn-outline-dark rounded-pill">View Sweaters & Jackets</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!--  Contact Us Section -->
<section class="contact-section-modern py-5" id="contact">
  <div class="container">
    <div class="row align-items-center shadow-lg rounded-4 overflow-hidden">

      <!-- Left Side: Info & Social -->
      <div class="col-lg-6 bg-teal-gradient text-white p-5">
        <h2 class="mb-4 fw-bold">Get in Touch</h2>
        <p class="mb-4">We’d love to hear from you! Whether you’re a school, distributor, or a company — reach out to us with any questions or requests.</p>

       <div class="d-flex align-items-center mb-3">
  <i class="fas fa-map-marker-alt fa-lg me-3 text-white"></i>
  <span class="text-white">Vakillan Street, Kucha Pandit Beli Ram Rd, Purana Bazar, Ludhiana, Punjab 141008</span>
</div>

<div class="d-flex align-items-center mb-3">
  <i class="fas fa-phone-alt fa-lg me-3 text-white"></i>
  <span class="text-white">094170 04500</span>
</div>

<div class="d-flex align-items-center mb-4">
  <i class="fas fa-envelope fa-lg me-3 text-white"></i>
  <span class="text-white">info@ashishoswaluniforms.com</span>
</div>


        <div>
          <h6>Follow Us</h6>
          <a href="https://www.facebook.com/ashishoswalunifo/" class="me-3 text-white fs-5"><i class="fab fa-facebook-f"></i></a>
          <a href="https://x.com/OswalUniforms" class="me-3 text-white fs-5"><i class="fab fa-x-twitter"></i></a>
          <a href="https://www.youtube.com/channel/UC7MgFDbEUBo5IsgSJ9BLzAA" class="text-white fs-5"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

      <!-- Right Side: Form -->
     <div class="col-lg-6 bg-white p-5">
  <h4 class="mb-4 fw-semibold text-dark">Send Us a Message</h4>
  <form action="mailer.php" method="POST"> 
    <!-- Name -->
    <div class="mb-3">
      <label for="name" class="form-label">Your Name</label>
      <input type="text" id="name" class="form-control rounded-pill" placeholder="Enter your full name" required>
    </div>

    <!-- Email -->
    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" id="email" class="form-control rounded-pill" placeholder="you@example.com" required>
    </div>

    <!-- Phone -->
    <div class="mb-3">
      <label for="phone" class="form-label">Phone Number</label>
      <input type="tel" id="phone" class="form-control rounded-pill" placeholder="+91 9876543210" required>
    </div>

    <!-- Product of Interest -->
   <div class="mb-3">
  <label class="form-label">Products of Interest</label>
  
  <div class="form-check">
    <input class="form-check-input" type="checkbox" id="shirts" name="products[]" value="shirts">
    <label class="form-check-label" for="shirts">Shirts</label>
  </div>
  
  <div class="form-check">
    <input class="form-check-input" type="checkbox" id="trousers" name="products[]" value="trousers">
    <label class="form-check-label" for="trousers">Trousers & Skirts</label>
  </div>
  
  <div class="form-check">
    <input class="form-check-input" type="checkbox" id="blazers" name="products[]" value="blazers">
    <label class="form-check-label" for="blazers">Blazers</label>
  </div>
  
  <div class="form-check">
    <input class="form-check-input" type="checkbox" id="sportswear" name="products[]" value="sportswear">
    <label class="form-check-label" for="sportswear">Sportswear</label>
  </div>
  
  <div class="form-check">
    <input class="form-check-input" type="checkbox" id="sweaters" name="products[]" value="sweaters">
    <label class="form-check-label" for="sweaters">Sweaters & Jackets</label>
  </div>
</div>


    <!-- Message -->
    <div class="mb-3">
      <label for="message" class="form-label">Your Message</label>
      <textarea id="message" class="form-control rounded-4" rows="4" placeholder="Type your message..." required></textarea>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn btn-teal px-4 py-2 rounded-pill fw-semibold">Send Message</button>
  </form>
</div>


    </div>
  </div>
</section>


  </main>

  <?php include('assets/footer/footer.php')?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
