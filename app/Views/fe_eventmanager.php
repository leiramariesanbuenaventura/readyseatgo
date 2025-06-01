<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?= base_url('public/css/eventmanager.css') ?>">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Basic styling for status text colors */
        body {
            overflow: hidden;
        }

        .status-upcoming {
            color: #0d6efd;
            /* Bootstrap primary blue */
            font-weight: bold;
        }

        .status-ongoing {
            color: #198754;
            /* Bootstrap success green */
            font-weight: bold;
        }

        .status-concluded {
            color: #dc3545;
            /* Bootstrap danger red */
            font-weight: bold;
        }

        /* Styles for individual event items */
        .event-item {
            font-family: metropolis-reg;
            display: flex;
            justify-content: space-between;
            align-items: justify;
            width: 100%;
            padding: 1.5em 1.5em 1em;
            margin-bottom: 0.65rem;
            border: none;
            border-radius: 1em;
            background-color: #b4bfe532;
            color: aliceblue;
        }

        .event-item #reservation-list-content-p1,
        .event-item #reservation-list-content-p2 {
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        .event-item #reservation-list-content-p1 h5,
        .event-item #reservation-list-content-p2 h5 {
            margin-bottom: 5px;
            font-size: 1rem;
        }

        .event-item #res-date-desc {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: space-between;
            width: 100%;
        }

        .event-item #res-date-desc #start-time-desc,
        .event-item #res-date-desc #end-time-desc {
            margin-left: 5px;
        }

        .event-item #res-date-desc #res-status-desc {
            margin-left: auto;
            padding-left: 15px;
        }

        @media (min-width: 768px) {
            .event-item {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }

            .event-item #reservation-list-content-p1,
            .event-item #reservation-list-content-p2 {
                flex-direction: row;
                align-items: center;
            }

            .event-item #res-date-desc {
                justify-content: flex-start;
                flex-wrap: nowrap;
            }

            .event-item #res-date-desc #res-status-desc {
                margin-left: auto;
            }

            .event-item #reservation-list-content-p2 {
                margin-left: auto;
            }
        }

        #figures-container {
            display: flex;
            flex-direction: column;
            height: fit-content;
            width: 100%;
            padding-top: 3em;
            padding-bottom: 3em;
        }
    </style>
</head>

<body>
    <?= $this->extend("layout/adminbase") ?>
    <?= $this->section("content") ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <section class="container-fluid" id="eventmanager-section">
        <section id="eventmanager-section1">
            <div id="text-content-s1">
                <h3 id="header-s1-p1">Events Overview</h3>
            </div>

            <div id="search-bar">
                <form action="" method="GET">
                    <input type="text" name="query" id="search-input" placeholder="Looking for an event?">
                </form>
            </div>

            <div class="container-fluid" id="figures-container">
                <h3 id="lbl-keyfacts">Quick Figures</h3>
                <div class="container-fluid h-custom" id="facts-container">
                    <div class="block" id="upcoming-container">
                        <h3 id="count-upcoming-events"><?= $upcomingCount ?? 0 ?></h3>
                        <h3 id="lbl-upcoming-events">Upcoming Events</h3>
                    </div>
                    <div class="block" id="ongoing-container">
                        <h3 id="count-ongoing-events"><?= $ongoingCount ?? 0 ?></h3>
                        <h3 id="lbl-ongoing-events">Ongoing Events</h3>
                    </div>
                    <div class="block" id="concluded-container">
                        <h3 id="count-concluded-events"><?= $concludedCount ?? 0 ?></h3>
                        <h3 id="lbl-concluded-events">Concluded Events</h3>
                    </div>
                </div>
            </div>
            <button id="btn-create-event">Create an Event</button>
        </section>
        <section id="eventmanager-section2">
            <div class="reserve-status-slider">
                <div class="reserve-status">
                    <div class="slider-indicator"></div>
                    <div class="status-btn all selected">All</div>
                    <div class="status-btn ongoing">Ongoing</div>
                    <div class="status-btn upcoming">Upcoming</div>
                    <div class="status-btn concluded">Concluded</div>
                </div>
            </div>

            <div id="calendar-reservations-container">
                <div class="list-group" id="reservation-list-group">
                    <?php if (!empty($events)): ?>
                        <?php foreach ($events as $event): ?>
                            <?php if ($event['type'] === 'event_slot'): // Only display individual event slots 
                            ?>
                                <a href="<?= base_url('AdminController/viewVenue/' . ($event['main_event_identifier'] ?? '') . '?id=' . ($event['id'] ?? '')) ?>"
                                    class="list-group-item list-group-item-action event-item"
                                    data-status="<?= esc(strtolower($event['status'])) ?>"
                                    data-event-id="<?= esc($event['event_id']) ?>">
                                    <div id="reservation-list-content-p1">
                                        <h5 id="res-date-desc">
                                            <?= esc($event['date_display']) ?>
                                            <span id="start-time-desc"><?= esc($event['start_time_display']) ?></span> to <span
                                                id="end-time-desc"><?= esc($event['end_time_display']) ?></span>
                                            <span id="res-status-desc"
                                                class="status-<?= esc(strtolower($event['status'])) ?>">
                                                <?= esc(strtoupper($event['status'])) ?>
                                            </span>
                                        </h5>
                                        <h5 id="res-event-desc">Event: <?= esc($event['event_name']) ?></h5>
                                    </div>
                                    <div id="reservation-list-content-p2">
                                        <h5 id="res-venue-lbl">Venue at</h5>
                                        <h5 id="res-venue-desc"><?= esc($event['venue_type']) ?></h5>
                                    </div>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center mt-4">No events found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </section>
    <?= $this->endSection() ?>
    <?= $this->include("partials/footer"); ?>
</body>

<script>
    function initializeEventManager() {
        const statusBtns = document.querySelectorAll('.status-btn');
        const slider = document.querySelector('.slider-indicator');
        const eventItems = document.querySelectorAll('.event-item'); // All individual event list items

        // Function to update slider position
        function updateSliderPosition(selectedButton) {
            const container = selectedButton.closest('.reserve-status');
            if (!container) return;

            const containerRect = container.getBoundingClientRect();
            const btnRect = selectedButton.getBoundingClientRect();

            slider.style.width = `${btnRect.width}px`;
            slider.style.transform = `translateX(${btnRect.left - containerRect.left}px)`;
        }

        // Function to filter events based on status
        function filterEvents(filterStatus) {
            eventItems.forEach(item => {
                const itemStatus = item.getAttribute('data-status');
                // Check if the item matches the current search query AND the filter status
                const isMatchingSearch = item.style.display !== 'none'; // Assumes search filter runs first
                if ((filterStatus === 'all' || itemStatus === filterStatus) && isMatchingSearch) {
                    item.style.display = 'flex'; // Show item
                } else {
                    item.style.display = 'none'; // Hide item
                }
            });
        }

        // Set initial slider position to 'All' and apply 'All' filter
        const initialSelectedBtn = document.querySelector('.status-btn.all');
        if (initialSelectedBtn) {
            statusBtns.forEach(b => b.classList.remove('selected'));
            initialSelectedBtn.classList.add('selected');
            updateSliderPosition(initialSelectedBtn);
            // No need to call filterEvents('all') here, as search will handle initial display
        }

        document.getElementById('btn-create-event').addEventListener('click', function() {
            window.location.href = '<?= base_url('AdminController/viewCreate') ?>';
        });

        statusBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                statusBtns.forEach(b => b.classList.remove('selected'));
                btn.classList.add('selected');

                updateSliderPosition(btn);

                const filterStatus = btn.classList.contains('all') ? 'all' : btn.classList[1];
                applyFilters(); // Call unified filter function
            });
        });

        // Unified function to apply both search and status filters
        function applyFilters() {
            const searchText = document.getElementById('search-input').value.toLowerCase();
            const currentSelectedStatusBtn = document.querySelector('.status-btn.selected');
            const filterStatus = currentSelectedStatusBtn.classList.contains('all') ? 'all' : currentSelectedStatusBtn.classList[1];

            eventItems.forEach(item => {
                const eventName = item.querySelector('#res-event-desc').textContent.toLowerCase();
                const eventId = item.getAttribute('data-event-id').toLowerCase();
                const itemStatus = item.getAttribute('data-status');

                const matchesSearch = eventName.includes(searchText) || eventId.includes(searchText);
                const matchesStatus = (filterStatus === 'all' || itemStatus === filterStatus);

                if (matchesSearch && matchesStatus) {
                    item.style.display = 'flex'; // Show item
                } else {
                    item.style.display = 'none'; // Hide item
                }
            });
        }

        // Search functionality (client-side filter)
        document.getElementById('search-input').addEventListener('keyup', applyFilters);

        // Initial filter application when the page loads
        applyFilters();
    }

    document.addEventListener("DOMContentLoaded", initializeEventManager);

    // Polyfills for older browsers if needed
    if (!Element.prototype.matches) {
        Element.prototype.matches = Element.prototype.msMatchesSelector || Element.prototype.webkitMatchesSelector;
    }
    if (!Element.prototype.closest) {
        Element.prototype.closest = function(s) {
            var el = this;
            do {
                if (el.matches(s)) return el;
                el = el.parentElement || el.parentNode;
            } while (el !== null && el.nodeType === 1);
            return null;
        };
    }
    function initializeEventManager() {
        const statusBtns = document.querySelectorAll('.status-btn');
        const slider = document.querySelector('.slider-indicator');
        const eventItems = document.querySelectorAll('.event-item'); // All individual event list items

        // Function to update slider position
        function updateSliderPosition(selectedButton) {
            const container = selectedButton.closest('.reserve-status');
            if (!container) return;

            const containerRect = container.getBoundingClientRect();
            const btnRect = selectedButton.getBoundingClientRect();

            slider.style.width = `${btnRect.width}px`;
            slider.style.transform = `translateX(${btnRect.left - containerRect.left}px)`;
        }

        // Function to filter events based on status
        function filterEvents(filterStatus) {
            eventItems.forEach(item => {
                const itemStatus = item.getAttribute('data-status');
                if (filterStatus === 'all' || itemStatus === filterStatus) {
                    item.style.display = 'flex'; // Show item
                } else {
                    item.style.display = 'none'; // Hide item
                }
            });
        }

        // Set initial slider position to 'All' and apply 'All' filter
        const initialSelectedBtn = document.querySelector('.status-btn.all');
        if (initialSelectedBtn) {
            statusBtns.forEach(b => b.classList.remove('selected'));
            initialSelectedBtn.classList.add('selected');
            updateSliderPosition(initialSelectedBtn);
            filterEvents('all'); // Filter for 'all' events on load
        }

        document.getElementById('btn-create-event').addEventListener('click', function() {
            window.location.href = '<?= base_url('AdminController/viewCreate') ?>';
        });

        statusBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                statusBtns.forEach(b => b.classList.remove('selected'));
                btn.classList.add('selected');

                updateSliderPosition(btn);

                const filterStatus = btn.classList.contains('all') ? 'all' : btn.classList[1];
                filterEvents(filterStatus);
            });
        });

        // Search functionality (client-side filter)
        document.getElementById('search-input').addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            eventItems.forEach(item => {
                // Search in event name and event ID (slot ID)
                const eventName = item.querySelector('#res-event-desc').textContent.toLowerCase();
                const eventId = item.getAttribute('data-event-id').toLowerCase();

                if (eventName.includes(searchText) || eventId.includes(searchText)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }

    document.addEventListener("DOMContentLoaded", initializeEventManager);

    // Polyfills for older browsers if needed
    if (!Element.prototype.matches) {
        Element.prototype.matches = Element.prototype.msMatchesSelector || Element.prototype.webkitMatchesSelector;
    }
    if (!Element.prototype.closest) {
        Element.prototype.closest = function(s) {
            var el = this;
            do {
                if (el.matches(s)) return el;
                el = el.parentElement || el.parentNode;
            } while (el !== null && el.nodeType === 1);
            return null;
        };
    }
</script>

</html>