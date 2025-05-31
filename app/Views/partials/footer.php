<!DOCTYPE html>
<html lang="en">
<head>
  <style>
    /* Fonts Start */
        @font-face {
            font-family: metropolis-blackitalic;
            src: url('<?= base_url('public/fonts/metropolis.black-italic.otf') ?>') format('opentype');
        }
        @font-face {
            font-family: metropolis-black;
            src: url('<?= base_url('public/fonts/metropolis.black.otf') ?>') format('opentype');
        }
        @font-face {
            font-family: metropolis-bold;
            src: url('<?= base_url('public/fonts/metropolis.bold.otf') ?>') format('opentype');
        }
        @font-face {
            font-family: metropolis-light;
            src: url('<?= base_url('public/fonts/metropolis.light.otf') ?>') format('opentype');
        }
        @font-face {
            font-family: metropolis-extrabold;
            src: url('<?= base_url('public/fonts/metropolis.extra-bold.otf') ?>') format('opentype');
        }
        @font-face {
            font-family: metropolis-reg;
            src: url('<?= base_url('public/fonts/metropolis.regular.otf') ?>') format('opentype');
        }
        @font-face {
            font-family: metropolis-semi;
            src: url('<?= base_url('public/fonts/metropolis.semi-bold.otf') ?>') format('opentype');
        }
        @font-face {
            font-family: metropolis-semiitalic;
            src: url('<?= base_url('public/fonts/metropolis.semi-bold-italic.otf') ?>') format('opentype');
        }

        @font-face {
            font-family: metropolis-regitalic;
            src: url('<?= base_url('public/fonts/metropolis.regular-italic.otf') ?>') format('opentype');
        }

    /* Fonts End */
  /* Footer Styling */
    .copyright-container {
        color: aliceblue;
        font-size: 0.8rem;
        font-family: metropolis-reg;
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: #020047;
        padding: 0.5rem 0;
        box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.2);
        z-index: 1000;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .copyright-content {
        text-align: center;
        width: 100%;
    }
  </style>
</head>
<body>
    <!-- Footer -->
      <div class="copyright-container">
        <!-- Copyright -->
        Copyright © 2025. All rights reserved.</div>
      </div>
</body>
</html>
