<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ready, Seat, Go</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('public/css/createevent4-1.css') ?>">
</head>
<body>

<section class="vh-100" id="useraccount-section">
    <div id="container1">
        <div id="first-layer">
            <div id="first-layer-container">
                <h2 id="preview-title"><i>Preview</i></h2>
                <h4 id="preview-subtitle">Please check if all details are correct.</h4>
            </div>
        </div>

        <div id="second-layer">
            <div id="second-layer-container">
                <p><strong>Event Name:</strong> <?= htmlspecialchars($event_name ?? '') ?></p>
                <p><strong>Event Description:</strong> <?= nl2br(htmlspecialchars($event_description ?? '')) ?></p>
                <p><strong>Reservable Seats:</strong> <?= htmlspecialchars($event_seat ?? '') ?></p>
                <p><strong>Venue:</strong> <?= htmlspecialchars($event_venue ?? '') ?></p>
            </div>
        </div>

        <div id="third-layer">
            <div id="third-layer-container">
                <button class="confirm-button">Confirm Details</button>
                <button class="back-button">Back</button>
            </div>
        </div>
    </div>

    <div id="container2">
        <div id="first-layer2">
            <div id="first-layer2-container">
                <?php if (isset($event_image) && !empty($event_image)): ?>
                    <img src="<?= htmlspecialchars($event_image) ?>" alt="Event Image" style="max-width: 100%; height: auto;">
                <?php else: ?>
                    <p><strong>Event Image:</strong> No image uploaded.</p>
                <?php endif; ?>
            </div>
        </div>

        <div id="second-layer2">
            <div id="second-layer2-container">
                <p><strong>Date of the Event:</strong> <?= htmlspecialchars($event_date ?? '') ?></p>
                <p><strong>Start Time:</strong> <?= nl2br(htmlspecialchars($event_start_time ?? '')) ?></p>
                <p><strong>End Time:</strong> <?= htmlspecialchars($event_end_time ?? '') ?></p>
            </div>
        </div>

    </div>
</section>

</body>
</html>