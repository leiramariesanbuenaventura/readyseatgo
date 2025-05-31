<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Link to external CSS -->
    <link rel="stylesheet" href="<?= base_url('public/css/userhome.css') ?>">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
    crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">    

    <!-- Bootstrap JavaScript (includes Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>

<body>
    <?= $this->extend("layout/base")?>
    <?= $this->section("content")?>

        <section id="user-home-container">
            <div id="user-text-content">
                <span id="user-text-content">
                    <div id="first-text-layer">
                        <h5 id="your-text">Your</h5>
                        <h5 id="short-text">shortcut</h5>
                    </div>
                    <div id="sec-text-layer">
                        <h5 id="to-text">to</h5>
                        <h5 id="hassle-text">hassle-free</h5>
                    </div>
                    <h5 id="seat-text">seating</h5>
                </span>
            </div>
        </section>
    
        <section id="user-carousel-container-p1" class="container-fluid px-0">
            <div id="carouselExampleDark" class="carousel carousel-dark slide">
                <!-- Carousel Content -->
                <div id="carouselExampleDark" class="carousel carousel-dark slide">
                    <div class="carousel-indicators">
                      <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true"></button>
                      <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1"></button>
                      <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2"></button>
                    </div>
                    <div class="carousel-inner">
                      <div class="carousel-item active" data-bs-interval="10000" id="carousel-p1">
                        <img src="<?= base_url('public/css/images/carousel-home-p1.svg')?>" type="image/svg" class="d-block w-100" alt="..." id="miss-spot">
                        <div class="carousel-caption d-none d-md-block" id="carousel-home-textcontent">
                          <h5 id="carousel-home-p1-header">Secure <br> your spot today</h5>
                          <h6 id="carousel-home-p1-subheader">Don't miss out</h6>
                          <p id="carousel-home-p1-desc">Discover the exciting events happening across campus, find what sparks your interest, and dive into the experience!</p>
                          <button type="button" id="btn-seat-reservation-shortcut">Reserve Now</button>
                        </div>
                      </div>
                      <div class="carousel-item" data-bs-interval="2000">
                        <img src="<?= base_url('public/css/images/carousel-home-p2.svg')?>" type="image/svg" class="d-block w-100" alt="..." id="few-clicks">
                        <div class="carousel-caption d-none d-md-block" id="carousel-home-textcontent">
                            <h5 id="carousel-home-p1-header">Only <br> a few clicks away</h5>
                            <h6 id="carousel-home-p1-subheader">Ready, Seat, Go - Quick and hassle-free!</h6>
                            <p id="carousel-home-p1-desc">A system designed to simplify seat reservations, reduce errors, and enhance the overall event experience for you. Know more about what Ready, Seat, Go offers. </p>
                            <button type="button" id="btn-about-shortcut">Know More</button>
                        </div>
                      </div>
                      <div class="carousel-item">
                        <img src="<?= base_url('public/css/images/carousel-home-p3.svg')?>" type="image/svg" class="d-block w-100" id="event-journey">
                        <div class="carousel-caption d-none d-md-block" id="carousel-home-textcontent">
                            <h5 id="carousel-home-p1-header">Track your <br> event journey</h5>
                            <h6 id="carousel-home-p1-subheader">View your event participation history</h6>
                            <p id="carousel-home-p1-desc">Look back at your event experiences—review your attendance history from past events where you secured a seat! </p>
                            <button type="button" id="btn-about-shortcut">View Activities</button>
                        </div>
                      </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Next</span>
                    </button>
                  </div>            
            </div>
        </section>

        <section id="user-carousel-container-p2">
            <div id="carouselExampleDark2" class="carousel carousel-dark slide" data-bs-ride="carousel" data-bs-wrap="true">
                <!-- Carousel Indicators -->
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleDark2" data-bs-slide-to="0" class="active" aria-current="true"></button>
                    <button type="button" data-bs-target="#carouselExampleDark2" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#carouselExampleDark2" data-bs-slide-to="2"></button>
                    <button type="button" data-bs-target="#carouselExampleDark2" data-bs-slide-to="3"></button>
                </div>
        
                <!-- Carousel Inner Content -->
                <div class="carousel-inner">
                    <div class="carousel-item active" data-bs-interval="10000">
                        <img src="<?= base_url('public/css/images/venuehome-bg.svg')?>" type="image/svg" class="d-block w-100" alt="..." id="umak-venue">
                        <div class="carousel-caption d-none d-md-block" id="carousel-homevenue-textcontent">
                            <h5 id="carousel-home-p2-header">Our <br> Venues</h5>
                            <h6 id="carousel-home-p2-subheader">Enjoy seamless events</h6>
                            <p id="carousel-home-p2-desc">Immerse yourself in seamless event experiences!</p>
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="2000">
                        <img src="<?= base_url('public/css/images/venuehome-minitheater.svg')?>" type="image/svg" class="d-block w-100" alt="..." id="umak-audi">
                        <div class="carousel-caption d-none d-md-block" id="carousel-homevenue1-textcontent">
                            <h5 id="carousel-homevenue-p2-header">UMak Auditorium</h5>
                            <h6 id="carousel-homevenue-p2-subheader">University of Makati - Admin Building</h6>
                            <p id="carousel-homevenue-p2-desc">Mezzanine Level</p>
                        </div>
                    </div>
                    <div class="carousel-item" >
                        <img src="<?= base_url('public/css/images/venuehome-upat.svg')?>" type="image/svg" alt="..." id="umak-upat">
                        <div class="carousel-caption d-none d-md-block" id="carousel-homevenue1-textcontent">
                            <h5 id="carousel-homevenue-p2-header">UMak Performance <br> Arts Theater</h5>
                            <h6 id="carousel-homevenue-p2-subheader">University of Makati - Admin Building</h6>
                            <p id="carousel-homevenue-p2-desc">Fifth Floor</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="<?= base_url('public/css/images/venuehome-multimedia.svg')?>" type="image/svg" class="d-block w-100" alt="..." id="umak-multi">
                        <div class="carousel-caption d-none d-md-block" id="carousel-homevenue1-textcontent">
                            <h5 id="carousel-homevenue-p2-header">HPSB Multimedia Rooms</h5>
                            <h6 id="carousel-homevenue-p2-subheader">University of Makati - HPSB Building</h6>
                            <p id="carousel-homevenue-p2-desc">Tenth Floor</p>
                        </div>
                    </div>
                </div>
        
                <!-- Carousel Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark2" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark2" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </section>
        
        <?= $this->endSection()?>
        <?= $this->include("partials/footer");?>

    </body>    
</html>