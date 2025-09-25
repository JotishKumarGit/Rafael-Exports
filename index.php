<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Rafael Exports</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <meta content="" name="keywords" />
  <meta content="" name="description" />

  <!-- Favicon -->
  <link href="img/favicon.ico" rel="icon" />

  <!-- Google Web Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap"
    rel="stylesheet" />

  <!-- Icon Font Stylesheet -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />

  <!-- Libraries Stylesheet -->
  <link href="lib/animate/animate.min.css" rel="stylesheet" />
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />
  <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

  <!-- Customized Bootstrap Stylesheet -->
  <link href="css/bootstrap.min.css" rel="stylesheet" />

  <!-- Template Stylesheet -->
  <link href="css/style.css" rel="stylesheet" />

  <style>
    .service-item-top .overflow-hidden {
      height: 300px;
    }

    .service-item-top img {
      height: 100%;
      object-fit: cover;
    }

    .service_text p {
      font-size: 1rem;
      line-height: 1.6;
      margin: 0 0 1em;
      padding: 0;
      max-width: 100%;
      word-wrap: break-word;
    }

    /* Responsive text scaling */
    @media (max-width: 768px) {
      .service_text p {
        font-size: 0.95rem;
      }
    }

    @media (max-width: 480px) {
      .service_text p {
        font-size: 0.9rem;
      }
    }
  </style>
</head>

<body>
  <!-- Spinner Start -->
  <div id="spinner"
    class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem" role="status">
      <span class="sr-only">Loading...</span>
    </div>
  </div>
  <!-- Spinner End -->

  <!-- header -->
  <?php include('header.php') ?>
  <!-- Carousel Start -->
  <div class="container-fluid p-0 mb-5">
    <div class="owl-carousel header-carousel position-relative">
      <div class="owl-carousel-item position-relative">
        <img class="img-fluid" src="img/baner_1.jpeg" alt="" style="height: 600px !important;" />
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
          style="background: rgba(0, 0, 0, 0.4)">
          <div class="container">
            <div class="row justify-content-start">
              <div class="col-10 col-lg-8">
                <h5 class="text-white text-uppercase mb-3 animated slideInDown" style="color: white !important">
                  Latest Handmade Wooden Collection
                </h5>
                <h1 class="display-3 animated slideInDown mb-4" style="color: white">
                  Elevate Your Space with Exquisite Wooden Handicrafts
                </h1>
                <p class="fs-5 fw-medium text-white mb-4 pb-2" style="color: white !important">
                  Discover the latest additions to our exclusive wooden
                  collection. Elegant, handcrafted, and perfect for every
                  space.
                </p>
                <a href="#" class="btn bg-primary btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">
                  Shop Now
                </a>
                <a href="#" class="btn text-light bg-primary btn-secondary py-md-3 px-md-5 animated slideInRight">
                  Get Offer
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="owl-carousel-item position-relative">
        <img class="img-fluid" src="img/img2.jpg" alt="" style="height: 600px !important" />
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
          style="background: rgba(0, 0, 0, 0.4)">
          <div class="container">
            <div class="row justify-content-start">
              <div class="col-10 col-lg-8">
                <h5 class="text-white text-uppercase mb-3 animated slideInDown" style="color: white !important">
                  Premium Handcrafted Wooden Artworks
                </h5>
                <h1 class="display-3 text-white animated slideInDown mb-4" style="color: white !important">
                  Elevate Your Space with Top-Quality Handmade Wooden
                  Creations
                </h1>
                <p class="fs-5 fw-medium text-white mb-4 pb-2" style="color: white !important">
                  Experience unmatched quality and craftsmanship with our
                  latest collection of handmade wooden creations, designed to
                  beautify and last.
                </p>
                <a href="#" class="btn bg-primary btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">
                  Shop Now
                </a>
                <a href="#" class="btn text-light bg-primary btn-secondary py-md-3 px-md-5 animated slideInRight">
                  Get Offer
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Carousel End -->

  <!-- Service Start -->
  <div class="container-xxl py-5">
    <div class="container service_text">
      <h1 class="text-center mb-3">Our Collection</h1>
      <p class="mb-5 text-center">
        Discover the charm and elegance of our handcrafted wooden collection.
        Each piece is meticulously created by skilled artisans, combining
        traditional techniques with contemporary design.
      </p>
      <div class="row g-4">
        <!--card 1-->
        <div class="col-lg-4 col-md-6 service-item-top wow fadeInUp" data-wow-delay="0.1s">
          <div class="overflow-hidden">
            <img class="img-fluid w-100" src="img/productimg1.jpg" alt="" style="object-fit: contain" />
          </div>
          <div class="d-flex align-items-center justify-content-between bg-light p-4">
            <h5 class="text-truncate me-3 mb-0" style="color: #3058f5 !important">
              Handmade Wooden Bowl
            </h5>
            <a class="btn btn-square btn-outline-primary border-2 border-white flex-shrink-0" href=""><i
                class="fa fa-arrow-right"></i></a>
          </div>
        </div>
        <!--card 2-->
        <div class="col-lg-4 col-md-6 service-item-top wow fadeInUp" data-wow-delay="0.3s">
          <div class="overflow-hidden">
            <img class="img-fluid w-100 h-100" src="img/productimg2.jpg" alt="" style="object-fit: cover" />
          </div>
          <div class="d-flex align-items-center justify-content-between bg-light p-4">
            <h5 class="text-truncate me-3 mb-0" style="color: #3058f5 !important">
              Handmade Wooden Jewellery Box
            </h5>
            <a class="btn btn-square btn-outline-primary border-2 border-white flex-shrink-0" href=""><i
                class="fa fa-arrow-right"></i></a>
          </div>
        </div>
        <!--card3-->
        <div class="col-lg-4 col-md-6 service-item-top wow fadeInUp" data-wow-delay="0.5s">
          <div class="overflow-hidden">
            <img class="img-fluid w-100 h-100" src="img/productimg3.jpg" style="object-fit: cover" alt="" />
          </div>
          <div class="d-flex align-items-center justify-content-between bg-light p-4">
            <h5 class="text-truncate me-3 mb-0" style="color: #3058f5 !important">
              Handmade Wooden Toy
            </h5>
            <a class="btn btn-square btn-outline-primary border-2 border-white flex-shrink-0" href=""><i
                class="fa fa-arrow-right"></i></a>
          </div>
        </div>
        <!--card4-->
        <div class="col-lg-4 col-md-6 service-item-top wow fadeInUp" data-wow-delay="0.1s">
          <div class="overflow-hidden">
            <img class="img-fluid w-100" src="img/collection1.jpg" alt="" style="object-fit: contain" />
          </div>
          <div class="d-flex align-items-center justify-content-between bg-light p-4">
            <h5 class="text-truncate me-3 mb-0" style="color: #3058f5 !important">
              Handmade Wooden Artifacts
            </h5>
            <a class="btn btn-square btn-outline-primary border-2 border-white flex-shrink-0" href=""><i
                class="fa fa-arrow-right"></i></a>
          </div>
        </div>
        <!--card5-->
        <div class="col-lg-4 col-md-6 service-item-top wow fadeInUp" data-wow-delay="0.1s">
          <div class="overflow-hidden">
            <img class="img-fluid w-100" src="img/collection2.jpg" alt="" style="object-fit: contain" />
          </div>
          <div class="d-flex align-items-center justify-content-between bg-light p-4">
            <h5 class="text-truncate me-3 mb-0" style="color: #3058f5 !important">
              Handmade Wooden Temple
            </h5>
            <a class="btn btn-square btn-outline-primary border-2 border-white flex-shrink-0" href=""><i
                class="fa fa-arrow-right"></i></a>
          </div>
        </div>
        <!--card6-->
        <div class="col-lg-4 col-md-6 service-item-top wow fadeInUp" data-wow-delay="0.1s">
          <div class="overflow-hidden">
            <img class="img-fluid w-100" src="img/collection3.jpg" alt="" style="object-fit: contain" />
          </div>
          <div class="d-flex align-items-center justify-content-between bg-light p-4">
            <h5 class="text-truncate me-3 mb-0" style="color: #3058f5 !important">
              Handmade Wooden Pen Stand
            </h5>
            <a class="btn btn-square btn-outline-primary border-2 border-white flex-shrink-0" href=""><i
                class="fa fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <div class="d-flex justify-content-center align-items-center mt-5">
        <button class="btn btn-primary text-light bg-primary px-4 py-2">
          Read More
        </button>
      </div>
    </div>
  </div>
  <!-- Service End -->

  <!-- About Start -->
  <div class="container-xxl py-5">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
          <h6 class="text-secondary text-uppercase" style="color: #3058f5 !important">
            About Us
          </h6>
          <h1 class="mb-4" style="color: #5333f2 !important">
            Rafael Exports – Trusted for Exquisite Handmade Wooden Handicrafts
          </h1>
          <p class="mb-4">
            With years of craftsmanship and dedication, Rafael Exports has
            become a trusted name in handmade wooden handicrafts. We blend
            artistry, quality, and tradition in every piece to bring timeless
            beauty and functionality to our customers.
          </p>
          <p class="fw-medium text-primary">
            <i class="fa fa-check text-success me-3" style="color: #bd0a8e !important"></i>Exquisite Craftsmanship
          </p>
          <p class="fw-medium text-primary">
            <i class="fa fa-check text-success me-3" style="color: #bd0a8e !important"></i>Premium Quality Materials
          </p>
          <p class="fw-medium text-primary">
            <i class="fa fa-check text-success me-3" style="color: #bd0a8e !important"></i>Unique & Timeless Designs
          </p>
          <div class="bg-primary d-flex align-items-center p-4 mt-5">
            <div class="d-flex flex-shrink-0 align-items-center justify-content-center bg-white"
              style="width: 60px; height: 60px">
              <i class="fa fa-phone-alt fa-2x text-primary"></i>
            </div>
            <div class="ms-3">
              <p class="fs-5 fw-medium mb-2 text-white">Customer Support</p>
              <h3 class="m-0 text-secondary">+91 8587995154</h3>
            </div>
          </div>
        </div>
        <div class="col-lg-6 pt-4" style="min-height: 500px">
          <div class="position-relative h-100 wow fadeInUp" data-wow-delay="0.5s">
            <img class="position-absolute img-fluid w-100 h-100" src="img/aboutimg2.webp"
              style="object-fit: cover; padding: 0 0 50px 100px" alt="Branded Shoes Showcase" />
            <!-- <img
                class="position-absolute start-0 bottom-0 img-fluid bg-white pt-2 pe-2 w-50 h-50"
                src="img/aboutimg1.webp"
                style="object-fit: contain"
                alt="Geniaz Shoe Detail"
              /> -->
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- About End -->

  <!-- Products Start -->
  <div class="container-xxl py-5">
    <div class="container">
      <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
        <h6 class="text-secondary text-uppercase">
          Handcrafted Wooden Masterpieces. Zero Compromise.
        </h6>
        <h1 class="mb-5">
          Authentic Handmade Wooden Creations You’ll Cherish
        </h1>
      </div>
      <div class="row g-4 justify-content-center">

        <!-- Handicraft Elephant -->
        <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
          <div class="card h-100" style=" border-radius: 15px; overflow: hidden">
            <img src="img/productimg4.jpg" class="card-img-top" alt="Handicraft Elephant"
              style="height: 200px; object-fit: cover" />
            <div class="card-body text-center">
              <h5 class="card-title">Handicraft Elephant</h5>
              <div class="d-flex justify-content-center gap-2 mt-3">
                <a href="#" data-bs-toggle="modal" data-bs-target="#enquiryModal"
                  class="btn bg-primary text-light">Enquery</a>
                <a href="Handicraft-Elephant.php" class="btn bg-primary text-light">Details</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Handmade Woodenbox -->
        <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
          <div class="card h-100" style=" border-radius: 15px; overflow: hidden">
            <img src="img/productimg5.jpg" class="card-img-top" alt="Handicraft Elephant"
              style="height: 200px;object-fit: contain;padding-top: 5px;padding-bottom: 5px;" />
            <div class="card-body text-center">
              <h5 class="card-title">Handmade Woodenbox</h5>
              <div class="d-flex justify-content-center gap-2 mt-3">
                <a href="#" class="btn bg-primary text-light" data-bs-toggle="modal"
                  data-bs-target="#enquiryModal">Enquery</a>
                <a href="Handmade-Woodenbox.php" class="btn bg-primary text-light">Details</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Handmade Jewellery box -->
        <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
          <div class="card h-100" style=" border-radius: 15px; overflow: hidden">
            <img src="img/productimg6.jpg" class="card-img-top" alt="Handicraft Elephant"
              style="height: 200px; object-fit: contain" />
            <div class="card-body text-center">
              <h5 class="card-title">Handmade Jewellery box</h5>
              <div class="d-flex justify-content-center gap-2 mt-3">
                <a href="#" class="btn bg-primary text-light" data-bs-toggle="modal"
                  data-bs-target="#enquiryModal">Enquery</a>
                <a href="Handmade-Jewellery-box.php" class="btn bg-primary text-light">Details</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Handmade Bowls -->
        <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
          <div class="card h-100" style=" border-radius: 15px; overflow: hidden">
            <img src="img/productimg7.jpg" class="card-img-top" alt="Handicraft Elephant"
              style="height: 200px; object-fit: contain" />
            <div class="card-body text-center">
              <h5 class="card-title">Handmade Bowls</h5>
              <div class="d-flex justify-content-center gap-2 mt-3">
                <a href="#" data-bs-toggle="modal" data-bs-target="#enquiryModal"
                  class="btn bg-primary text-light">Enquery</a>
                <a href="Handmade-Bowls.php" class="btn bg-primary text-light">Details</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Handmade Ganpati bappa -->
        <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
          <div class="card h-100" style=" border-radius: 15px; overflow: hidden">
            <img src="img/productimg8.jpg" class="card-img-top" alt="Handicraft Elephant"
              style="height: 200px; object-fit: contain" />
            <div class="card-body text-center">
              <h5 class="card-title">Handmade Ganpati bappa</h5>
              <div class="d-flex justify-content-center gap-2 mt-3">
                <a href="#" data-bs-toggle="modal" data-bs-target="#enquiryModal"
                  class="btn bg-primary text-light">Enquery</a>
                <a href="Handmade-Ganpati-bappa.php" class="btn bg-primary text-light">Details</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Handmade Chess Board -->
        <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
          <div class="card h-100" style=" border-radius: 15px; overflow: hidden">
            <img src="img/productimg9.jpg" class="card-img-top" alt="Handicraft Elephant"
              style="height: 200px; object-fit: contain" />
            <div class="card-body text-center">
              <h5 class="card-title">Handmade Chess Board</h5>
              <div class="d-flex justify-content-center gap-2 mt-3">
                <a href="#" data-bs-toggle="modal" data-bs-target="#enquiryModal"
                  class="btn bg-primary text-light">Enquery</a>
                <a href="Handmade-Chess-Board.php" class="btn bg-primary text-light">Details</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--   Products End -->

  <!-- Fact Start -->
  <div class="container-fluid fact bg-dark my-5 py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.1s">
          <i class="fa fa-check fa-2x text-white mb-3"></i>
          <h2 class="text-white mb-2" data-toggle="counter-up">1234</h2>
          <p class="text-white mb-0">Years Experience</p>
        </div>
        <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.3s">
          <i class="fa fa-users-cog fa-2x text-white mb-3"></i>
          <h2 class="text-white mb-2" data-toggle="counter-up">1234</h2>
          <p class="text-white mb-0">Exquisite Wooden Handicrafts</p>
        </div>
        <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.5s">
          <i class="fa fa-users fa-2x text-white mb-3"></i>
          <h2 class="text-white mb-2" data-toggle="counter-up">1234</h2>
          <p class="text-white mb-0">Satisfied Clients</p>
        </div>
        <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.7s">
          <i class="fa fa-wrench fa-2x text-white mb-3"></i>
          <h2 class="text-white mb-2" data-toggle="counter-up">1234</h2>
          <p class="text-white mb-0">Complete Projects</p>
        </div>
      </div>
    </div>
  </div>
  <!-- Fact End -->

  <!-- Service Start -->
  <div class="container-fluid py-5 px-4 px-lg-0">
    <div class="row g-0">
      <div class="col-lg-3 d-none d-lg-flex">
        <div class="d-flex align-items-center justify-content-center bg-primary w-100 h-100">
          <h1 class="display-3 text-white m-0" style="transform: rotate(-90deg)">
            10 Years Experience
          </h1>
        </div>
      </div>
      <div class="col-md-12 col-lg-9">
        <div class="ms-lg-5 ps-lg-5">
          <div class="text-center text-lg-start wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-secondary text-uppercase">Our Services</h6>
            <h1 class="mb-5">Explore Our Handmade Wooden Creations</h1>
          </div>
          <div class="owl-carousel service-carousel position-relative wow fadeInUp" data-wow-delay="0.1s">
            <!-- Service 1 -->
            <div class="bg-light p-4">
              <div class="d-flex align-items-center justify-content-center border border-5 border-white mb-4"
                style="width: 75px; height: 75px">
                <i class="fa fa-shoe-prints fa-2x text-primary"></i>
              </div>
              <h4 class="mb-3">Authentic Handmade Wooden Creations</h4>
              <p>
                100% genuine handmade wooden creations. Premium quality,
                authentic craftsmanship, and timeless designs.
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>Verified
                Authenticity
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>Global Sourcing
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>Exclusive
                Releases
              </p>
              <a href="#" class="btn bg-white text-primary w-100 mt-2">Read More<i
                  class="fa fa-arrow-right text-secondary ms-2"></i></a>
            </div>
            <!-- Service 2 -->
            <div class="bg-light p-4">
              <div class="d-flex align-items-center justify-content-center border border-5 border-white mb-4"
                style="width: 75px; height: 75px">
                <i class="fa fa-tags fa-2x text-primary"></i>
              </div>
              <h4 class="mb-3">Latest Handmade Wooden Arrivals</h4>
              <p>
                Stay ahead of trends with our exclusive limited-edition
                handcrafted wooden pieces.
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>Exclusive
                Limited-Edition Wooden Creations
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>Stay Updated with
                Timely Notifications on New Arrivals
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>Collector’s
                Favorites
              </p>
              <a href="#" class="btn bg-white text-primary w-100 mt-2">Read More<i
                  class="fa fa-arrow-right text-secondary ms-2"></i></a>
            </div>
            <!-- Service 3 -->
            <div class="bg-light p-4">
              <div class="d-flex align-items-center justify-content-center border border-5 border-white mb-4"
                style="width: 75px; height: 75px">
                <i class="fa fa-search fa-2x text-primary"></i>
              </div>
              <h4 class="mb-3">Authenticity Check</h4>
              <p>
                Each wooden creation undergoes careful inspection to guarantee
                top-quality craftsmanship.
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>Genuine
                Craftsmanship Guaranteed
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>Craftsmanship
                Guarantee
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>Return Protection
              </p>
              <a href="#" class="btn bg-white text-primary w-100 mt-2">Read More<i
                  class="fa fa-arrow-right text-secondary ms-2"></i></a>
            </div>
            <!-- Service 4 -->
            <div class="bg-light p-4">
              <div class="d-flex align-items-center justify-content-center border border-5 border-white mb-4"
                style="width: 75px; height: 75px">
                <i class="fa fa-box fa-2x text-primary"></i>
              </div>
              <h4 class="mb-3">Fast & Secure Delivery</h4>
              <p>
                We ensure your handcrafted wooden pieces are delivered safely,
                securely, and in perfect condition..
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>Trackable Orders
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>Damage-Free
                Packaging
              </p>
              <p class="text-primary fw-medium">
                <i class="fa fa-check text-success me-2"></i>COD & Online
                Payments
              </p>
              <a href="#" class="btn bg-white text-primary w-100 mt-2">Read More<i
                  class="fa fa-arrow-right text-secondary ms-2"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Service End -->

  <!-- Testimonial Start -->
  <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">
      <div class="text-center">
        <h6 class="text-secondary text-uppercase">Testimonial</h6>
        <h1 class="mb-5">What Our Customers Say</h1>
      </div>
      <div class="owl-carousel testimonial-carousel position-relative wow fadeInUp" data-wow-delay="0.1s">
        <!-- Testimonial 1 -->
        <div class="testimonial-item text-center">
          <div class="testimonial-text bg-light text-center p-4 mb-4">
            <p class="mb-0">
              "The handcrafted wooden elephant I bought is simply stunning! It
              adds such a unique charm to my living room."
            </p>
          </div>
          <img class="bg-light rounded-circle p-2 mx-auto mb-2" src="img/testimonial-1.jpg"
            style="width: 80px; height: 80px; object-fit: cover" />
          <div class="mb-2">
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
          </div>
          <h5 class="mb-1">Anjali Sharma, Delhi</h5>
          <p class="m-0">Home Decor Enthusiast</p>
        </div>

        <!-- Testimonial 2 -->
        <div class="testimonial-item text-center">
          <div class="testimonial-text bg-light text-center p-4 mb-4">
            <p class="mb-0">
              "I placed a few wooden decor pieces in my restaurant, and my
              guests keep complimenting them. Patil Masale’s craftsmanship is
              top-notch!"
            </p>
          </div>
          <img class="bg-light rounded-circle p-2 mx-auto mb-2" src="img/testimonial-2.jpg"
            style="width: 80px; height: 80px; object-fit: cover" />
          <div class="mb-2">
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
          </div>
          <h5 class="mb-1">Ramesh Kumar, Mumbai</h5>
          <p class="m-0">Restaurant Owner</p>
        </div>

        <!-- Testimonial 3 -->
        <div class="testimonial-item text-center">
          <div class="testimonial-text bg-light text-center p-4 mb-4">
            <p class="mb-0">
              "The house-shaped wooden box is not only beautiful but also
              perfect for keeping my essentials organized. Truly elegant!"
            </p>
          </div>
          <img class="bg-light rounded-circle p-2 mx-auto mb-2" src="img/testimonial-3.jpg"
            style="width: 80px; height: 80px; object-fit: cover" />
          <div class="mb-2">
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
          </div>
          <h5 class="mb-1">Priya Desai, Bangalore</h5>
          <p class="m-0">Health & Wellness Enthusiast</p>
        </div>

        <!-- Testimonial 4 -->
        <div class="testimonial-item text-center">
          <div class="testimonial-text bg-light text-center p-4 mb-4">
            <p class="mb-0">
              "These handmade wooden creations are perfect for gifting and
              decorating spaces. The quality and finish are exceptional."
            </p>
          </div>
          <img class="bg-light rounded-circle p-2 mx-auto mb-2" src="img/testimonial-4.jpg"
            style="width: 80px; height: 80px; object-fit: cover" />
          <div class="mb-2">
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
          </div>
          <h5 class="mb-1">Suresh Rao, Chennai</h5>
          <p class="m-0">Interior Designer</p>
        </div>

        <!-- Testimonial 5 -->
        <div class="testimonial-item text-center">
          <div class="testimonial-text bg-light text-center p-4 mb-4">
            <p class="mb-0">
              "I love the attention to detail in every piece. The handcrafted
              wooden chess board is both functional and a beautiful decorative
              item for my home."
            </p>
          </div>
          <img class="bg-light rounded-circle p-2 mx-auto mb-2" src="img/testimonial-5.jpg"
            style="width: 80px; height: 80px; object-fit: cover" />
          <div class="mb-2">
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
            <small class="fa fa-star text-secondary"></small>
          </div>
          <h5 class="mb-1">Neha Verma, Pune.</h5>
          <p class="m-0">Art Collector</p>
        </div>
      </div>
    </div>
  </div>
  <!--  Testimonial End -->

  <!-- Contact Start -->
  <div class="container-xxl py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
          <h6 class="text-secondary text-uppercase">Get In Touch</h6>
          <h1 class="mb-4">Contact For Any Query</h1>
          <p class="mb-4">
            Have questions about our products, your order, or anything else?
            We're here to help! Reach out to us anytime and our support team
            will get back to you as soon as possible.
          </p>
          <iframe class="position-relative w-100"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.139090519791!2d77.6121794741212!3d13.026813313667294!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae170f3d30ec87%3A0x3a0ba7057cd33aaa!2sTechPotash!5e0!3m2!1sen!2sin!4v1755151096132!5m2!1sen!2sin"
            frameborder="0" style="height: 300px; border: 0" allowfullscreen="" aria-hidden="false"
            tabindex="0"></iframe>
        </div>
        <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
          <div class="bg-light p-5 h-100 d-flex align-items-center">

            <form onsubmit="whatsappForm(event)">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="name" placeholder="Your Name" />
                    <label for="name">Your Name</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="email" class="form-control" id="email" placeholder="Your Email" />
                    <label for="email">Your Email</label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="subject" placeholder="Subject" />
                    <label for="subject">Subject</label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-floating">
                    <textarea class="form-control" placeholder="Leave a message here" id="message"
                      style="height: 150px"></textarea>
                    <label for="message">Message</label>
                  </div>
                </div>
                <div class="col-12">
                  <button class="btn btn-secondary border border-pill w-100 py-3" type="submit">
                    Send Message
                  </button>
                </div>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Contact End -->

  <!-- footer -->
  <?php include('footer.php') ?>