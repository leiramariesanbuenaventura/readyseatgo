
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Link to external CSS -->
    <link rel="stylesheet" href="<?= base_url('public/css/landingpage.css') ?>">
    <script src="<?= base_url('public/js/landing.js') ?>"></script>
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>

<body>

    <section class="vh-100" id="landingpage-section">
        <div class="container-fluid h-custom" id="landingpage-container">
            <!-- Navbar Section Start-->
            <div id="navbar">
                <ul id="list-container">
                    <li id="btn-login-shrtcut">
                        <a id="link-login" href="<?= base_url('AccountController/login') ?>">Login</a>
                    </li>
                    <li id="btn-signup-shrtcut">
                        <a id="link-signup" href="<?= base_url('AccountController/signup') ?>">Signup</a>
                    </li>
                </ul>
            </div>
            <!-- Navbar Section End-->
            <div class="parallax-section">
                <div class="sun" id="sun"></div>
                <div class="scroll-indicator" id="scrollIndicator">See More</div>
                <!-- Parallax Section End-->

                <!-- Comment Popups -->
                <div class="comment-popup" id="comment1" style="top: 10%; left: 20%;">
                    <div class="comment-header">
                        <div class="comment-author">No Lines, Just Seats</div>
                    </div>
                    <div class="comment-text">
                        Our seat reservation system gives you the freedom to book in advance, avoid the rush, and stick to your plans with ease
                    </div>
                </div>

                <div class="comment-popup" id="comment2" style="top: 60%; right: 17%;">
                    <div class="comment-header">
                        <div class="comment-author">Your Spot, Just a Tap Away</div>
                    </div>
                    <div class="comment-text">
                        Our intuitive platform lets you book your seat in seconds, so you can focus on what really matters—showing up and enjoying it.
                    </div>
                </div>

                <div class="comment-popup" id="comment3" style="top: 60%; left: 15%;">
                    <div class="comment-header">
                        <div class="comment-author">Skip the Queue. Enter in Style</div>
                    </div>
                    <div class="comment-text">
                        Simplify your experience. Our system eliminates long queues and last-minute panic
                    </div>
                </div>
                <!-- Ready, Seat, Go Logo -->
                <div id="container">
                    <div id="logo">
                        <img src="<?= base_url('public/css/images/combined-logo.svg') ?>" type="image/svg"
                            id="text-logo">
                    </div>
                    <!-- Text Content -->
                    <div id="text-body">
                        <span>
                            <img src="<?= base_url('public/css/images/text-content.svg') ?>" type="image/svg"
                                id="text-content">
                        </span>
                    </div>
                    <div id="additional-details">
                        <h5 id="lp-subheader">Don't Miss Out</h5>
                        <p id="lp-description">Discover the exciting events happening across campus, find what sparks
                            your
                            interest, and dive into the experience!</p>
                    </div>
                </div>
                <div class="comment-popup" id="comment2" style="top: 60%; right: 10%;">
                    <div class="comment-header">
                        <div class="comment-author">Explorer</div>
                    </div>
                    <div class="comment-text">
                        "This parallax effect is so smooth! Perfect with these comments appearing."
                    </div>
                </div>
    </section>
    <section id="key-facts">
        <div class="container-fluid h-custom" id="facts-container">
            <!-- Key Facts Label -->
            <div id="lbl-keyfacts-container">
                <h3 id="lbl-keyfacts">Key Facts</h3>
            </div>
            <!-- Attendees Count -->
            <div class="block" id="attendees-container">
                <h3 id="count-attendees">23</h3>
                <h3 id="lbl-attendees">Attendees</h3>
            </div>
            <!-- Events Count -->
            <div class="block" id="events-container">
                <h3 id="count-events">23</h3>
                <h3 id="lbl-events">Events</h3>
            </div>
            <!-- Venues  Count -->
            <div class="block" id="venues-container">
                <h3 id="count-venues">24</h3>
                <h3 id="lbl-venues">Venues</h3>
            </div>
        </div>
    </section>
    
</body>
</html>
