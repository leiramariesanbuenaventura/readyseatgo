<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle ?? 'Download Successful') ?></title> <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('public/css/account.css') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* All font paths now use base_url() for consistency and reliability */
        @font-face {
            font-family: metropolis-blackitalic;
            src: url(<?= base_url('public/css/fonts/metropolis.black-italic.otf') ?>);
        }

        @font-face {
            font-family: metropolis-black;
            src: url(<?= base_url('public/css/fonts/metropolis.black.otf') ?>);
        }

        @font-face {
            font-family: metropolis-bold;
            src: url(<?= base_url('public/css/fonts/metropolis.bold.otf') ?>);
        }

        @font-face {
            font-family: metropolis-light;
            src: url(<?= base_url('public/css/fonts/metropolis.light.otf') ?>);
        }

        @font-face {
            font-family: metropolis-extrabold;
            src: url(<?= base_url('public/css/fonts/metropolis.extra-bold.otf') ?>);
        }

        @font-face {
            font-family: metropolis-reg;
            src: url(<?= base_url('public/css/fonts/metropolis.regular.otf') ?>);
        }

        @font-face {
            font-family: metropolis-semi;
            src: url(<?= base_url('public/css/fonts/metropolis.semi-bold.otf') ?>);
        }

        @font-face {
            font-family: metropolis-semiitalic;
            src: url(<?= base_url('public/css/fonts/metropolis.semi-bold-italic.otf') ?>);
        }

        @font-face {
            font-family: metropolis-regitalic;
            src: url(<?= base_url('public/css/fonts/metropolis.regular-italic.otf') ?>);
        }

        /* CORRECTED background-image path */
        #success-section {
            background-image: url('<?= base_url('public/css/images/success-bg.svg') ?>');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        #success-container {
            padding: 3rem;
            max-width: 800px;
            text-align: center;
            background-color: rgba(0, 0, 0, 0.16);
            /* Added a semi-transparent background to the container for better readability over the image */
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        .success-icon {
            font-size: 4rem;
            color: #F2EC26;
            margin-bottom: 1.5rem;
            animation: bounce 1s ease infinite alternate;
        }

        #p1,
        #p2 {
            color: #23ABE6;
        }

        #p2-download {
            color: #23ABE6;
            font-family: metropolis-extrabold;
            font-size: 3.4rem;
        }

        h1,
        #p1 {
            color: aliceblue;
            font-family: metropolis-extrabold;
            font-size: 3.4rem;
            margin-bottom: 1rem;
            line-height: 0.9;
        }

        p {
            width: 100%;
            padding: 0 4em 0;
            color: aliceblue;
            /* Ensure text color is visible */
        }

        #lead {
            font-size: 0.9rem;
            margin: 2em 0 2em;
            color: rgba(240, 248, 255, 0.6);
            /* Adjusted opacity for better contrast */
        }

        .btn-download {
            background-color: #F2EC26;
            color: #020047;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            margin: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
            /* Remove underline from link */
        }

        .btn-download:hover {
            background-color: #F2EC26;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px #f2eb2663;
        }

        .btn-outline {
            background-color: transparent;
            border: 2px solid #23ABE6;
            color: #23ABE6;
            text-decoration: none;
            /* Remove underline from link */
        }

        .btn-outline:hover {
            background-color: #23ABE6;
            color: #020047;
            box-shadow: 0 5px 15px #0066ff67;
        }

        #download-details,
        #download-details i {
            color: aliceblue;
        }

        @keyframes bounce {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-15px);
            }
        }

        .download-meta {
            margin-top: 2rem;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            #success-container {
                padding: 2rem 1.5rem;
            }

            .success-icon {
                font-size: 3.5rem;
            }

            h1 {
                font-size: 1.8rem;
            }

            p {
                padding: 0 2em 0;
                /* Adjust padding for smaller screens */
            }
        }
    </style>
</head>

<body>
    <?= $this->extend("layout/base") ?>
    <?= $this->section("content") ?>

    <section id="success-section">
        <div class="container-fluid h-custom" id="success-container">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Successfu<span id="p1">lly</span><br>
                <span id="p2-download">Downloaded</span>
            </h1>
            <p id="lead">Your file has been downloaded successfully. Check your downloads. Make sure you’ve downloaded
                the receipt before closing this tab.</p>
            <div class="d-flex flex-wrap justify-content-center">
                <button type="button" class="btn btn-download" onclick="reDownloadAndRedirect('<?= esc($last_reservation_id ?? '') ?>')">
                    Download Again
                </button>
                 <a href="<?= base_url('DashboardController/index') ?>" class="btn btn-download btn-outline">
                    Return Home
                </a>
            </div>
            <div class="download-meta">
                <p id="download-details"><i class="fas fa-clock me-2"></i> Downloaded on
                    <?= date('F j, Y \a\t g:i A') ?></p>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        </script>
    <script>
        // Function to handle re-download and then redirect back to this success page
        function reDownloadAndRedirect(reservationCode) {
            if (!reservationCode) {
                alert('Reservation code is missing for re-download.');
                return;
            }
            // Trigger the download in a new tab/window
            window.open('<?= base_url('DashboardController/downloadReservation/') ?>' + reservationCode, '_blank');

            // Set a timeout to redirect back to the current success page
            // This prevents the original page from changing immediately.
            setTimeout(() => {
                // Redirect back to the success page, keeping the reservation code in the URL if needed
                window.location.href = '<?= base_url('DashboardController/downloadReceiptSuccess/') ?>' + reservationCode;
            }, 1500); // 1.5 seconds delay
        }
    </script>
</body>

</html>
