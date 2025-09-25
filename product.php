<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Service</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- header -->
    <?php include('header.php') ?>

    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5 py-5">
        <div class="container">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Products</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb text-uppercase">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Products</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- products Start -->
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
    <!-- products End -->

    <!-- footer -->
    <?php include('footer.php') ?>