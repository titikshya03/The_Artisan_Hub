<?php include_once "navbar.php" ?>

<div class="content">
  <div class="container-fluid homepage-split">
    <div class="row min-vh-100">
      <div class="col-12 col-md-6 d-flex align-items-center justify-content-center order-1">
        <div class="text-center">
          <h1 class="display-3 fw-bold text-center mb-5">The Artisan Hub</h1>
          <div class="text-end">
            <p class="slogan">Where Makers Meet Market</p>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 d-flex align-items-center justify-content-center order-2">
        <div id="homepageCarousel" class="carousel slide shadow-lg rounded" data-bs-ride="carousel" data-bs-interval="3000" data-bs-wrap="true">
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#homepageCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#homepageCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#homepageCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
          </div>

          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="./asset/images/homepage1.png" class="d-block w-100 rounded" alt="Image 1">
            </div>
            <div class="carousel-item">
              <img src="./asset/images/homepage2.jpg" class="d-block w-100 rounded" alt="Image 2">
            </div>
            <div class="carousel-item">
              <img src="./asset/images/homepage3.jpg" class="d-block w-100 rounded" alt="Image 3">
            </div>
          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#homepageCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>

          <button class="carousel-control-next" type="button" data-bs-target="#homepageCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <div class="container my-5">
    <div class="row mb-5 fade-section">
      <div class="col-md-12">
        <h2 class="fw-bold display-5 text-center mb-4" id="about">About Us</h2>
        <section class="seller-platform py-5">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-12 col-md-10 col-lg-8 text-center text-light px-5 py-5 rounded fade-in" 
                   style="background-color: #1a2a4f; box-shadow: 0 0 25px rgba(212, 175, 55, 0.4);">

                <h2 class="text-warning fw-bold display-5 mb-4">Your Dedicated Seller Platform</h2>
                <p class="lead fs-4 mb-4" style="line-height:1.8;">
                  Welcome to <strong>The Artisan Hub</strong>, the exclusive online workspace built by artisans, for artisans.
                  We are not just a marketplace; we are the essential digital tool you need to register, manage, and grow your handmade business efficiently and independently.
                </p>

                <h4 class="text-warning fw-semibold fs-4 mb-3">Our Core Identity: Empowering the Maker</h4>
                <ul class="list-unstyled fs-5 mb-4">
                  <li>✨ We believe creators of handmade goods deserve a robust, intuitive platform to thrive.</li>
                  <li>🌍 In a world of generic e-commerce, we offer a focused space where your craft takes center stage.</li>
                </ul>

                <h4 class="text-warning fw-semibold fs-4 mb-3">🛠 Key Features: Total Control Over Your Digital Shop</h4>
                <ul class="text-start mx-auto fs-5" style="max-width: 700px; line-height:1.7;">
                  <li class="mb-3"><strong>Easy Seller Registration & Profile Building</strong>
                    <ul>
                      <li>✅ <em>Quick Onboarding:</em> Get your shop live in minutes.</li>
                      <li>📊 <em>Seller Dashboard:</em> Track sales, manage listings, and view metrics in one place.</li>
                    </ul>
                  </li>
                  <li class="mb-3"><strong>Comprehensive Product Management (The 3 Cs)</strong>
                    <ul>
                      <li>🗂️ <em>Catalog:</em> Upload unlimited listings with rich descriptions and HD images.</li>
                      <li>🔄 <em>Coordinate:</em> Update prices, sizes, and availability instantly.</li>
                      <li>🧹 <em>Clear:</em> Remove outdated items with one click.</li>
                    </ul>
                  </li>
                  <li class="mb-3"><strong>Pricing and Transparency</strong>
                    <ul>
                      <li>💰 <em>You set the value:</em> Manage secure payments and fair pricing with full control.</li>
                    </ul>
                  </li>
                </ul>

                <h4 class="text-warning fw-semibold fs-4 mt-5 mb-3">Our Commitment to You</h4>
                <p class="fs-5 mb-4" style="line-height:1.8;">
                  The Artisan Hub is your long-term partner, built to simplify logistics so you can focus on what you love: <strong>creating</strong>.
                </p>

                <a href="./registerP.php" class="btn btn-warning btn-lg fw-bold px-5 py-3 mt-3 shadow-sm"><i class="bi bi-person-plus-fill me-2"></i> Register as an Artisan Today
                </a>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center fade-section">
            <div class="col-12 col-md-10 col-lg-8 text-center">
            <h2 class="fw-bold display-5 mb-4" id="contact">Contact Us</h2>
            <p class="fs-5 mb-5">
                Have questions or feedback? Fill out the form below and we’ll get back to you soon.
            </p>
            </div>
            <div class="col-12 col-md-10 col-lg-8 d-flex justify-content-center">
                <form action="contactus_insert.php" method="post" class="p-4 rounded shadow-lg bg-light" style="width: 500px;">
                    <div class="mb-4">
                        <label class="form-label fw-semibold fs-5" style="color: black;"><i class="fa-solid fa-user"></i> Your Name:</label>
                        <input type="text" class="form-control border-secondary" id="name" name="name">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold fs-5" style="color: black;"><i class="fa-solid fa-envelope me-2"></i> Email Address:</label>
                        <input type="email" class="form-control border-secondary" id="email" name="email">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold fs-5" style="color: black;"><i class="fa-solid fa-comment-dots me-2"></i> Message:</label>
                        <textarea class="form-control border-secondary" id="message" name="message" rows="5" placeholder="Write your message"></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-warning btn-lg px-5 py-3 fw-bold shadow-sm"><i class="fa-solid fa-paper-plane me-2"></i> Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
  </div>
</div>

<?php include_once "footer.php" ?>