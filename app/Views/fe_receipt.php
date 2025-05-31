<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($PageTitle ?? 'Reservation Receipt') ?></title>

    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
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

        /* --- Existing Styles for Screen --- */
        html,
        body {
            height: 100%;
            /* Ensure html and body take full height for screen view */
            margin: 0;
            padding: 0;
        }

        #success-section {
            background-image: url(<?= base_url('public/css/images/ticket-bg.svg') ?>);
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            /* Use min-height for screen to allow content to expand */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        #success-container {
            background:
                linear-gradient(#02003cc0, rgba(4, 0, 27, 0.9)),
                url(<?= base_url('public/css/images/ticket-content-bg.svg') ?>) no-repeat center center / cover;
            padding: 2rem;
            max-width: 800px;
            text-align: center;
            margin: 2rem auto;
            min-height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
            border-radius: 9em;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        #success-container.animate-in {
            opacity: 1;
            transform: translateY(0);
        }

        #ticket-content {
            display: flex;
            flex-direction: row;
            align-items: center;
            text-align: justify;
            justify-content: center;
            padding: 3em 4em 2em;
        }

        #ticket-textcontent {
            flex: 1;
            font-family: metropolis-light;
            color: aliceblue;
            margin-left: 5em;
        }

        #qr-content {
            flex: 1;
            width: 100%;
            margin-left: 1.5em;
        }

        #lbl-reserve {
            font-size: 0.8rem;
            color: aliceblue;
        }

        #seat-no-desc {
            font-size: 6rem;
            font-family: metropolis-extrabold;
        }

        #event-name-desc {
            font-size: 0.9rem;
            font-family: metropolis-bold;
        }

        #event-venue-desc {
            font-size: 0.9rem;
            font-family: metropolis-reg;
            margin-bottom: 2em;
        }

        #event-date-desc {
            font-size: 0.9rem;
        }

        #event-time-desc {
            font-size: 0.9rem;
            margin-bottom: 2em;
            font-family: metropolis-bold;
        }

        #event-reserved-desc {
            font-size: 0.9rem;
            font-family: metropolis-regitalic;
        }

        #seat-no-val {
            font-family: metropolis-bold;
        }

        #event-price-desc {
            font-size: 0.9rem;
        }

        #start-time {
            margin-right: 0.8rem;
        }

        #end-time {
            margin-left: 0.8rem;
        }

        #qr-img {
            height: 17em;
            width: 17em;
            /* Added width for consistency */
        }

        #ticket-note {
            font-size: 0.8rem;
            color: rgba(240, 248, 255, 0.13);
            font-family: metropolis-regitalic;
        }

        .btn-download {
            align-items: center;
            justify-content: center;
            background-color: #F2EC26;
            color: #020047;
            width: 100%;
            padding: 15px 80px;
            border-radius: 30px;
            font-family: metropolis-reg;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }

        .btn-download:hover {
            background-color: #F2EC26;
            font-family: metropolis-bold;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px #f2eb2663;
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
            color: #777;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            #success-container {
                padding: 2rem 1.5rem;
            }

            .success-icon {
                font-size: 3.5rem;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            #ticket-content {
                flex-direction: column;
                padding: 2em;
            }

            #ticket-textcontent {
                margin-left: 0;
                margin-top: 1em;
            }

            #qr-content {
                max-width: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                flex: 0;
                padding: 0;
            }

            #seat-no-desc {
                font-size: 4rem;
            }

            #event-name-desc,
            #event-venue-desc,
            #event-date-desc,
            #event-time-desc,
            #event-reserved-desc,
            #event-price-desc {
                font-size: 0.8rem;
            }

            .btn-download {
                padding: 10px 40px;
            }
        }

        @media (max-width: 576px) {
            #success-container {
                padding: 1.5rem;
                border-radius: 2em;
            }

            #ticket-content {
                padding: 1em;
            }

            #seat-no-desc {
                font-size: 3rem;
            }

            #lbl-reserve {
                font-size: 0.7rem;
            }

            #event-name-desc,
            #event-venue-desc,
            #event-date-desc,
            #event-time-desc,
            #event-reserved-desc,
            #event-price-desc {
                font-size: 0.7rem;
            }

            #ticket-note {
                font-size: 0.6rem;
            }

            .btn-download {
                font-size: 0.7rem;
            }
        }

        /* --- Print Specific Styles --- */
        @media print {

            /* Reset html and body for print */
            html,
            body {
                height: auto !important;
                /* Allow content to dictate height */
                overflow: hidden !important;
                /* Hide scrollbars if any */
                margin: 0 !important;
                padding: 0 !important;
            }

            @page {
                size: A4 portrait;
                /* Specify A4 portrait or Letter portrait */
                margin: 0;
                /* Remove all browser default page margins */
            }

            body {
                -webkit-print-color-adjust: exact !important;
                /* Crucial for backgrounds */
                print-color-adjust: exact !important;
                /* Standard property */
                font-size: 9pt;
                /* Overall smaller base font for fitting */
                display: flex !important;
                /* Use flexbox to center content */
                justify-content: center !important;
                /* Center horizontally */
                align-items: center !important;
                /* Center vertically */
                width: 100vw !important;
                /* Ensure body takes full viewport width */
                height: 100vh !important;
                /* Ensure body takes full viewport height */
            }

            #success-section {
                background-color: #020047;
                /* Use background-color as a fallback/primary for print */
                background-image: url(<?= base_url('public/css/images/ticket-bg.svg') ?>) !important;
                background-size: cover !important;
                background-position: center !important;
                min-height: 100% !important;
                /* Take full height of its flex container (body) */
                height: 100% !important;
                /* Take full height of its flex container (body) */
                width: 100% !important;
                /* Take full width of its flex container (body) */
                max-width: none !important;
                /* Remove max-width constraint */
                padding: 0 !important;
                /* Remove padding here, controlled by container */
                margin: 0 !important;
                /* Remove margins */
                display: flex !important;
                /* Keep flex for centering */
                flex-direction: column !important;
                align-items: center !important;
                justify-content: center !important;
                box-sizing: border-box !important;
                /* Include padding in element's total width and height */
            }

            #success-container {
                background:
                    linear-gradient(#02003cc0, rgba(4, 0, 27, 0.9)) !important;
                url('<?= base_url('public/css/images/ticket-content-bg.svg') ?>') no-repeat center center / cover !important;
                /* FIXED THIS LINE */
                box-shadow: none !important;
                border-radius: 9em !important;
                /* Retain the rounded border */
                width: 18cm !important;
                /* Fixed width for ticket-like size, adjust as needed */
                height: 25cm !important;
                /* Fixed height for ticket-like size, adjust as needed */
                max-width: none !important;
                /* Remove max-width */
                max-height: none !important;
                /* Remove max-height */
                margin: 0 !important;
                /* Remove margins */
                padding: 1.5cm !important;
                /* Internal padding for content */
                opacity: 1 !important;
                transform: none !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-around !important;
                /* Distribute space evenly */
                page-break-inside: avoid;
                /* Avoid breaking this container across pages */
                box-sizing: border-box !important;
                text-align: center !important;
                /* Center all text within this container */
            }

            #ticket-content {
                flex-direction: column !important;
                /* Stack QR and text vertically for ticket look */
                padding: 0 !important;
                align-items: center !important;
                /* Center items within the column */
                justify-content: center !important;
                flex-grow: 1;
                /* Allow to grow */
                margin-bottom: 0.5cm !important;
                text-align: center !important;
                /* Ensure text alignment for overall block */
            }

            #ticket-textcontent {
                margin-left: 0 !important;
                margin-top: 1cm !important;
                /* Space between QR and text */
                text-align: center !important;
                /* Center text within content block */
                flex: none !important;
                /* Do not flex-grow */
                font-size: 1.1em !important;
                /* Adjusted font size for readability */
                color: aliceblue !important;
                /* Retain original color */
                width: 100% !important;
                /* Take full width of parent */
            }

            #qr-content {
                display: flex !important;
                /* Make #qr-content a flex container */
                justify-content: center !important;
                /* Center children horizontally */
                align-items: center !important;
                /* Center children vertically */
                margin: 0 auto !important;
                /* Center qr-content itself */
                flex: none !important;
                max-width: 150px !important;
                min-width: auto !important;
                height: auto !important;
                /* IMPORTANT: Remove style attribute from inline in HTML to allow this CSS to apply */
            }

            #lbl-reserve {
                font-size: 0.8em !important;
                color: aliceblue !important;
                margin-bottom: 0.5em !important;
            }

            #seat-no-desc {
                font-size: 3em !important;
                line-height: 1.2 !important;
                color: aliceblue !important;
                margin-bottom: 0.5em !important;
            }

            #event-name-desc,
            #event-venue-desc,
            #event-date-desc,
            #event-time-desc,
            #event-reserved-desc,
            #event-price-desc {
                font-size: 1em !important;
                margin-bottom: 0.3em !important;
                color: aliceblue !important;
            }

            #ticket-note {
                font-size: 0.8em !important;
                color: rgba(240, 248, 255, 0.4) !important;
                margin-top: 1em !important;
                text-align: center !important;
            }

            /* Hide elements not needed for print */
            .d-flex.flex-wrap.justify-content-center {
                display: none !important;
            }

            /* Ensure QR code prints clearly */
            #qrCodeImage {
                display: block !important;
                /* Essential for QRious canvas */
                margin: 0 auto !important;
                /* Centers the canvas within its flex parent (#qr-content) */
                width: 150px !important;
                height: 150px !important;
                background-color: white !important;
                border: 1px solid #000 !important;
            }

            /* Force fonts to load even if they are external for print */
            @font-face {
                font-family: metropolis-blackitalic;
                src: url(<?= base_url('public/css/fonts/metropolis.black-italic.otf') ?>) format('opentype');
                font-display: swap;
            }

            @font-face {
                font-family: metropolis-black;
                src: url(<?= base_url('public/css/fonts/metropolis.black.otf') ?>) format('opentype');
                font-display: swap;
            }

            @font-face {
                font-family: metropolis-bold;
                src: url(<?= base_url('public/css/fonts/metropolis.bold.otf') ?>) format('opentype');
                font-display: swap;
            }

            @font-face {
                font-family: metropolis-light;
                src: url(<?= base_url('public/css/fonts/metropolis.light.otf') ?>) format('opentype');
                font-display: swap;
            }

            @font-face {
                font-family: metropolis-extrabold;
                src: url(<?= base_url('public/css/fonts/metropolis.extra-bold.otf') ?>) format('opentype');
                font-display: swap;
            }

            @font-face {
                font-family: metropolis-reg;
                src: url(<?= base_url('public/css/fonts/metropolis.regular.otf') ?>) format('opentype');
                font-display: swap;
            }

            @font-face {
                font-family: metropolis-semi;
                src: url(<?= base_url('public/css/fonts/metropolis.semi-bold.otf') ?>) format('opentype');
                font-display: swap;
            }

            @font-face {
                font-family: metropolis-semiitalic;
                src: url(<?= base_url('public/css/fonts/metropolis.semi-bold-italic.otf') ?>) format('opentype');
                font-display: swap;
            }

            @font-face {
                font-family: metropolis-regitalic;
                src: url(<?= base_url('public/css/fonts/metropolis.regular-italic.otf') ?>) format('opentype');
                font-display: swap;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/qrious@4.0.2/dist/qrious.min.js"></script>
</head>

<body>
    <section id="success-section">
        <div class="container-fluid h-custom" id="success-container">
            <div id="ticket-content">
                <div id="qr-content">
                    <canvas id="qrCodeImage"></canvas>
                </div>
                <div id="ticket-textcontent">
                    <h5 id="lbl-reserve">Reservation Details</h5>
                    <h5 id="seat-no-desc"><?= esc($selected_seat_id ?? 'N/A') ?></h5>

                    <h5 id="event-name-desc"><?= esc($event_name ?? 'N/A') ?></h5>
                    <h5 id="event-venue-desc"><?= esc($venue_type ?? 'N/A') ?></h5>

                    <h5 id="event-date-desc"><?= esc($event_date ?? 'N/A') ?></h5>
                    <h5 id="event-time-desc">
                        <span id="start-time"><?= esc($start_time ?? 'N/A') ?></span> to
                        <span id="end-time"><?= esc($end_time ?? 'N/A') ?></span>
                    </h5>

                    <h5 id="event-reserved-desc">Reservation Code: <span id="reservationCodeDisplay"><?= esc($reservation_code ?? 'N/A') ?></span></h5>
                    <h5 id="event-price-desc">PRICE: FREE</h5>
                </div>
            </div>
            <h5 id="ticket-note">This ticket is for one person only</h5>
        </div>
        <div class="d-flex flex-wrap justify-content-center">
            <button type="button" class="btn btn-download" id="downloadReceiptBtn">Download Receipt</button>
        </div>
    </section>

    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('success-container');
            // Animate in the container
            setTimeout(() => {
                container.classList.add('animate-in');
            }, 100);

            // QR Code Generation
            const qrCodeCanvas = document.getElementById('qrCodeImage');
            const reservationCodeDisplay = document.getElementById('reservationCodeDisplay');

            if (qrCodeCanvas && reservationCodeDisplay) {
                const reservationCode = reservationCodeDisplay.textContent.trim();
                // Parse the JSON string passed from the controller
                const qrDataString = '<?= $qrData ?? 'null' ?>';
                let eventDetails = null;
                try {
                    eventDetails = JSON.parse(qrDataString);
                } catch (e) {
                    console.error("Error parsing qrData: ", e);
                }

                if (reservationCode && eventDetails) {
                    new QRious({
                        element: qrCodeCanvas,
                        value: reservationCode, // Use the reservation code as the QR content
                        size: 200,
                        padding: 10,
                        background: 'white' // Ensure QR code has a white background
                    });
                } else {
                    const ctx = qrCodeCanvas.getContext('2d');
                    ctx.font = '12px Arial';
                    ctx.fillText('QR Data Missing', 10, 50);
                    console.error("Required data for QR code generation not found.");
                }
            } else {
                console.error("QR code canvas or reservation code display element not found.");
            }

            // Image Download Logic
            const downloadBtn = document.getElementById('downloadReceiptBtn');
            if (downloadBtn) {
                // Remove the old onclick handler
                downloadBtn.removeAttribute('onclick');

                downloadBtn.addEventListener('click', () => {
                    // Temporarily hide the button before capturing to exclude it from the image
                    downloadBtn.style.display = 'none';

                    // Target the main content container to capture the whole receipt
                    // '#success-section' will capture the whole background
                    html2canvas(document.getElementById('success-section'), {
                        useCORS: true, // Important for loading images from base_url correctly
                        scale: 2, // Increase scale for higher resolution image (e.g., 2 for 2x resolution)
                        logging: true, // Enable logging for debugging
                        backgroundColor: '#020047', // Fallback background if CSS background isn't fully captured
                        // Add foreignObjectRendering: true if you have complex SVG or foreign content
                        // foreignObjectRendering: true,
                        // ignoreElements: (element) => {
                        //     // Example: if you had other elements to ignore, like a floating chat button
                        //     return element.classList.contains('do-not-capture');
                        // }
                    }).then(canvas => {
                        // Re-show the button after capture
                        downloadBtn.style.display = '';

                        // Create a temporary link element to trigger the download
                        const image = canvas.toDataURL('image/png'); // Can be 'image/jpeg'
                        const link = document.createElement('a');
                        link.download = 'reservation_receipt_<?= esc($reservation_code ?? 'N_A') ?>.png';
                        link.href = image;
                        document.body.appendChild(link); // Append to body to make it clickable
                        link.click(); // Programmatically click the link
                        document.body.removeChild(link); // Clean up the temporary link

                        // Redirect to a success page after the download is initiated
                        // A small delay ensures the download typically starts before navigation
                        setTimeout(() => {
                            window.location.href = '<?= base_url('DashboardController/downloadReceiptSuccess/') . esc($reservation_code ?? '') ?>';
                        }, 500); // Adjust delay if needed
                    }).catch(error => {
                        console.error('Error capturing image:', error);
                        // Re-show the button even if there's an error
                        downloadBtn.style.display = '';
                        alert('Failed to download receipt image. Please try again.');
                    });
                });
            }

            // Auto-trigger download if the 'auto_download_image' flag is set from the controller
            // This flag should be set in DashboardController::downloadReservation() method
            <?php if (isset($auto_download_image) && $auto_download_image === true): ?>
                window.addEventListener('load', () => {
                    // Give a slightly longer delay on load to ensure all resources (fonts, images) are rendered
                    setTimeout(() => {
                        const autoDownloadBtn = document.getElementById('downloadReceiptBtn');
                        if (autoDownloadBtn) {
                            autoDownloadBtn.click(); // Programmatically click the button
                        } else {
                            console.error('Download button not found for auto-download.');
                        }
                    }, 1000); // Increased delay
                });
            <?php endif; ?>
        });
    </script>
</body>

</html>