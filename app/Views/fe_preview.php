<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle ?? 'My Website') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('public/css/preview.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>

<body>
    <button id="btn-prev" type="button">
        <i class="fas fa-arrow-left me-2"></i>
    </button>

    <section id="preview-container">
        <div id="preview-upper-container">
            <div class="title-highlight-container">
                <h2 class="preview-title">Details</h2>
                <span class="preview-highlight">Preview</span>
            </div>
            <p class="preview-subtitle">Please check if all details are correct. Once published, event will be available to the users.</p>
        </div>

        <div id="preview-lower-container">
            <div class="preview-details-box">
                <h3 id="eventname-label"><?= esc($event['event_name'] ?? 'N/A') ?></h3>
                <p class="detail-description"><?= esc($event['event_desc'] ?? 'N/A') ?></p>

                <div class="facilitator-event-type-wrapper mb-4">
                    <div class="facilitator-label"><?= esc($event['event_facilitator'] ?? 'N/A') ?></div>
                    <div class="event-type-label"><?= esc($event['event_type'] ?? 'N/A') ?></div>
                </div>

                <div class="container-fluid event-info-grid">
                    <div id="firstlayer-container">
                        <div id="venue-container">
                            <h5 id="venue-label">Venue:
                                <span id="venue-label"><?= esc($event['venue_type'] ?? 'N/A') ?></span>
                            </h5>
                        </div>
                        <div id="seats-container">
                            <h5 id="seats-label">Seats:
                                <span id="seats-value"><?= esc($event['seats'] ?? 'N/A') ?> Seats</span>
                            </h5>
                        </div>
                    </div>

                    <div id="text-container">
                        <div id="date-container">
                            <h5 id="date-label">Date
                                <span id="date-label"><?= esc($event['start_date'] ?? 'N/A') ?> to <?= esc($event['end_date'] ?? 'N/A') ?></span>
                            </h5>
                        </div>

                        <?php if (($event['time_option'] ?? 'same') === 'same'): ?>
                            <div id="start-container">
                                <h5 id="starttime-label">Start Time
                                    <span id="start-label"><?= esc($event['start_time'] ?? 'N/A') ?></span>
                                </h5>
                            </div>
                            <div id="end-container">
                                <h5 id="endtime-label">End Time
                                    <span id="end-label"><?= esc($event['end_time'] ?? 'N/A') ?></span>
                                </h5>
                            </div>
                        <?php else: ?>
                            <div id="see-schedule-container">
                                (See daily schedule below)
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (($event['time_option'] ?? 'same') === 'custom'): ?>
                        <hr class="my-4">
                        <div class="row mb-3">
                            <div id="daily-schedule-container">
                                <h4 id="daily-schedule-header">Daily Schedule</h4>
                            </div>
                        </div>
                        <?php for ($i = 1; $i <= 3; $i++): ?>
                            <?php
                            $day_date = $event['event_date_day' . $i] ?? null;
                            $start_time_day = $event['start_time_day' . $i] ?? null;
                            $end_time_day = $event['end_time_day' . $i] ?? null;
                            ?>
                            <?php if ($day_date && $start_time_day && $end_time_day): ?>
                                <div id="content-container">
                                    <div id="sched-containers">
                                        <h5 id="sched-label">Day <?= $i ?> Date:
                                            <span><?= esc($day_date) ?></span>
                                        </h5>
                                    </div>
                                    <div id="sched-containers">
                                        <h5 id="sched-label">Start Time:
                                            <span><?= esc($start_time_day) ?></span>
                                        </h5>
                                    </div>
                                    <div id="sched-containers">
                                        <h5 id="sched-label">End Time:
                                            <span><?= esc($end_time_day) ?></span>
                                        </h5>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endfor; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <form action="<?= base_url('AdminController/confirmEvent') ?>" method="POST">
            <?php foreach ($event as $key => $value): ?>
                <?php if (!is_array($value) && !is_object($value)): ?>
                    <input type="hidden" name="<?= esc($key) ?>" value="<?= esc($value) ?>">
                <?php endif; ?>
            <?php endforeach; ?>
            <button type="submit" class="confirm-button">Confirm Details</button>
        </form>

    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('btn-prev').addEventListener('click', function() {
                window.location.href = '<?= base_url('AdminController/viewCreate') ?>';
            });
        });
    </script>
</body>

</html>