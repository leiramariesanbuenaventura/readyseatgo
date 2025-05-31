<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="<?= base_url('public/images/web-logo.svg') ?>" type="image/svg">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <!-- <link rel="stylesheet" href="navbar.css" /> -->

  <style>
/* Fonts Start */
@font-face {
    font-family: metropolis-blackitalic;
    src: url(fonts/metropolis.black-italic.otf) format('opentype');
}
@font-face {
    font-family: metropolis-black;
    src: url(fonts/metropolis.black.otf) format('opentype');
}
@font-face {
    font-family: metropolis-bold;
    src: url(fonts/metropolis.bold.otf) format('opentype');
}
@font-face {
    font-family: metropolis-light;
    src: url(fonts/metropolis.light.otf) format('opentype');
}
@font-face {
    font-family: metropolis-extrabold;
    src: url(fonts/metropolis.extra-bold.otf) format('opentype');
}
@font-face {
    font-family: metropolis-reg;
    src: url(fonts/metropolis.regular.otf) format('opentype');
}
@font-face {
    font-family: metropolis-semi;
    src: url(fonts/metropolis.semi-bold.otf) format('opentype');
}
@font-face {
    font-family: metropolis-semiitalic;
    src: url(fonts/metropolis.semi-bold-italic.otf) format('opentype');
}
@font-face {
    font-family: metropolis-regitalic;
    src: url(fonts/metropolis.regular-italic.otf) format('opentype');
}
/* Base Reset */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family:metropolis-reg;
  font-size:0.9rem;
}
/* .content-container{
  margin-top:4em;
  width:100%;
} */
.custom-navbar {
  position: fixed;
  top: 30px;
  left: 50%;
  transform: translateX(-50%);
  width: 100%;
  max-width: 1300px;

  background: rgba(0, 2, 74, 0.67); /* glass background */
  border-radius: 20px;
  padding: 1.5rem 2rem;

  display: flex;
  align-items: center;
  justify-content: space-between;

  z-index: 1000;
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(9px);
  box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
  border: transparent;
  transition: box-shadow 0.3s ease;
}
.custom-navbar::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  height: 3px;
  width: 0;
  box-shadow: 0 8px 20px rgba(0, 63, 190, 0.42);
  transition: width 0.4s ease;
  z-index: -1;
  border-radius: 0 0 20px 20px;
}

/* Add this for bottom glow effect */
.custom-navbar::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    width: 0;
    box-shadow: 0 8px 20px rgba(0, 85, 255, 0.42); 
    transition: width 0.4s ease;
    z-index: -1;
}

/* On hover, expand bottom glow */
.custom-navbar:hover::after {
  width: 100%;
}
/* Logo */
#logo {
  display: flex;
  align-items: center;
}
#logo img {
  height: 40px;
  width: auto;
}
/* Hamburger Button */
.menu-toggle {
  display: none;
  background: none;
  border: none;
  font-size: 1.5rem;
  color: white;
  cursor: pointer;
}

/* Navbar Links (center) */
.navbar-links {
  list-style: none;
  display: flex;
  justify-content: center;
  background-color: transparent;
  flex: 1;
  gap: 1.5rem;
}

.navbar-links li a {
  color: rgba(240, 248, 255, 0.85);
  text-decoration: none;
  padding: 0.5rem 1rem;
  padding-bottom:1em;
  border-radius: 999px;
  transition: all 0.3s ease; /* Smooth transition for color and background */
  position: relative;
    border-radius: 999px;
}

/* Hover effect on navbar items */
.navbar-links li a:hover {
  color: #F2EC26;
  font-family: metropolis-bold;
}

/* Bottom border glow effect */
.navbar-links li a::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 0; /* Initially no width */
  height: 2px;
  background-color:transparent; /* Lighter color for bottom border glow */
  transition: width 0.3s ease; /* Smooth transition for the bottom border */
  transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.35s ease;
  
}

.navbar-links li a:hover::after {
  width: 100%; /* Expands the bottom border on hover */
  box-shadow: 0 8px 15px rgba(255, 255, 0, 0.81); /* Glow effect on navbar */
}

/* Account Section */
.navbar-section.account {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

#account-profile {
  background: none;
  border: none;
  color: aliceblue !important;
  font-size: 1.4rem;
  cursor: pointer;
  height:auto;
  width:10px;
}
#account-profile i{
  color: aliceblue !important;
}


#account-name {
  font-family: metropolis-extrabold;
  font-size: 1rem;
  color: aliceblue;
}

/* Responsive Styles */

/* Small screens */
@media (max-width: 575px) {

.page-content.nav-open {
  margin-top: 200px; /* Adjust height depending on how tall the menu gets */
}
   .navbar-links {
    display: none;
  }

  .navbar-links.active {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    background-color: transparent;
    padding: 1rem 0;
    margin-top: 0.5rem;
  }

  .menu-toggle {
    display: block;
  }

  .navbar-section.account {
    display: none;
  }
}

/* Medium screens */
@media (min-width: 576px) and (max-width: 767px) {
  .page-content.nav-open {
  margin-top: 200px; /* Adjust height depending on how tall the menu gets */
}

  .navbar-links {
    display: none;
  }

  .navbar-links.active {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    background-color: transparent;
    padding: 1rem 0;
    margin-top: 0.5rem;
  }

  .menu-toggle {
    display: block;
  }

  .navbar-section.account {
    display: flex;
  }
}

/* Large screens */
@media (min-width: 768px) {
  .page-content.nav-open {
  margin-top: 200px; /* Adjust height depending on how tall the menu gets */
}

  .menu-toggle {
    display: none;
  }

  .navbar-links {
    display: flex;
  }

  .navbar-section.account {
    display: flex;
  }
}

  </style>
</head>

<body>
<nav class="custom-navbar">
  <!-- Logo -->
  <a href="<?= base_url('DashboardController') ?>" id="logo">
    <img src="<?= base_url('public/css/images/combined-logo.svg') ?>" alt="Logo" />
  </a>

  <!-- Mobile Menu Toggle -->
  <button class="menu-toggle" id="mobile-menu">
    <i class="fas fa-bars"></i>
  </button>

  <!-- Navigation Links -->
  <ul class="navbar-links" id="navbar-links">
    <li><a href="<?= base_url('DashboardController/about') ?>">About</a></li>
    <li><a href="<?= base_url('DashboardController') ?>">Dashboard</a></li>
    <li><a href="<?= base_url('DashboardController/reservation') ?>">Seat Reservation</a></li>
    <li><a href="<?= base_url('DashboardController/faqs') ?>">FAQs</a></li>
  </ul>

  <!-- Account -->
  <div class="navbar-section account">
    <button id="account-profile"><i class="fa-regular fa-circle-user"></i></button>
    <h5 id="account-name" class="mb-0">
        <?= session()->get('username') ?? 'Guest' ?>
    </h5>
  </div>
</nav>

  <script>
    document.getElementById("account-profile").addEventListener("click", function () {
      window.location.href = "<?= base_url('DashboardController/account') ?>";
    });

    document.getElementById("mobile-menu").addEventListener("click", function () {
      document.getElementById("navbar-links").classList.toggle("active");
    });
  </script>

    <?= $this->renderSection('content') ?>
</body>
</html>
