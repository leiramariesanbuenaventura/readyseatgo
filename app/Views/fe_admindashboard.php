<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('public/css/admindashboard.css') ?>">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        .carousel-container {
            margin-top: 20px;
            max-width: 500px;
            display: flex;
            flex-direction: row;
        }

        .swiper-slide {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            width: 100%;
        }

        .card-link {
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out;
            text-decoration: none;
            width: 145px;
            border-radius: 8px;
            height: auto;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .card-link:hover {
            transform: translateY(-5px);
        }

        .card {
            width: 100%;
            height: auto;
            background-color: #e9ecef;
            /* Placeholder background */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-bottom: 1px solid #eee;
        }

        .card-content h3 {
            font-size: 1rem;
            margin-bottom: 5px;
            color: aliceblue;
        }

        .card-content .date {
            font-size: 0.7rem;
            color: aliceblue;
            display: block;
            margin-bottom: 5px;
        }

        .card-content .btn {
            background-color: transparent;
            color: rgba(233, 236, 239, 0.48);
            padding: 5px 9px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
        }

        /* Swiper navigation buttons */
        .swiper-button-next,
        .swiper-button-prev {
            color: #007bff !important;
            /* Make navigation buttons blue */
        }

        .swiper-pagination-bullet-active {
            background-color: #007bff !important;
            /* Make active pagination dot blue */
        }
    </style>
</head>

<body>
    <?= $this->extend("layout/adminbase") ?>
    <?= $this->section("content") ?>

    <section id="dashboard-container">

        <div id="dashboard-upper-container">
            <div id="hello-user-container">
                <h1 id="hello-label">Hello,</h1>
                <h1 id="user-name">Admin</h1>
            </div>
            <div class="container-fluid" id="figures-container">
                <div id="facts-container">
                    <div id="lbl-keyfacts-container">
                        <h3 id="lbl-keyfacts">QUICK FIGURES</h3>
                    </div>
                    <div class="block" id="total-upcoming-container">
                        <h3 id="count-upcoming"><?= $upcomingCount ?? 0 ?></h3>
                        <h3 id="lbl-upcoming">Upcoming Events</h3>
                    </div>
                    <div class="block" id="pending-container">
                        <h3 id="count-pending"><?= $ongoingCount ?? 0 ?></h3>
                        <h3 id="lbl-pending">Ongoing Events</h3>
                    </div>
                    <div class="block" id="concluded-container">
                        <h3 id="count-concluded"><?= $concludedCount ?? 0 ?></h3>
                        <h3 id="lbl-concluded">Concluded Events</h3>
                    </div>
                </div>
            </div>
        </div>
        <div id="dashboard-inner-container">
            <section id="calendar-container-outer">
                <div class="container-fluid" id="calendar-container">
                    <h4 id="today-date">Selected Date : <span id="selected-date">March 21, 2025</span></h4>
                    <div class="calendar-header">
                        <button id="prev-month"><i class="fas fa-chevron-left"></i></button>
                        <h3 id="current-month-year">March 2025</h3>
                        <button id="next-month"><i class="fas fa-chevron-right"></i></button>
                    </div>
                    <div class="calendar-weekdays">
                        <div>Sun</div>
                        <div>Mon</div>
                        <div>Tue</div>
                        <div>Wed</div>
                        <div>Thu</div>
                        <div>Fri</div>
                        <div>Sat</div>
                    </div>
                    <div class="calendar-dates" id="calendar-dates">
                    </div>
                </div>
            </section>
            <div id="dashboard-textcontent-p2">
                <div id="dashboard-searchbar">
                    <input type="text" placeholder="Looking for an event?" id="searchbar-input">
                </div>

                <div id="dashboard-seclayer">
                    <h5 id="dashboard-events-label">Events Created</h5>
                    <div id="sort">
                        <select name="sort-type" id="dropdown-type" aria-label="Sort events by">
                            <option value="alphabetical" class="form-control form-control-lg" <?= ($sortBy === 'alphabetical' ? 'selected' : '') ?>>A - Z</option>
                            <option value="newest" class="form-control form-control-lg" <?= ($sortBy === 'newest' ? 'selected' : '') ?>>Newest - Oldest</option>
                        </select>
                    </div>
                </div>
                <div class="carousel-container">
                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper">
                            <?php if (!empty($events)): ?>
                                <?php foreach ($events as $event): ?>
                                    <?php
                                    // Check if event_poster path exists and file is readable
                                    $posterPath = 'public/' . ($event['event_poster'] ?? '');
                                    $posterExists = !empty($event['event_poster']) && file_exists(ROOTPATH . $posterPath);
                                    ?>
                                    <div class="swiper-slide">
                                        <a href="<?= base_url('AdminController/viewVenue/' . esc($event['main_event_identifier']) . '?id=' . esc($event['id'])) ?>" class="card-link"> 
                                            <div class="card"
                                                <?php if ($posterExists): ?>
                                                style="background-image: linear-gradient(rgba(5, 0, 20, 0.5), rgba(0, 0, 0, 0.5)), url('<?= base_url($posterPath) ?>'); border:none; background-size: cover;background-position: center;"
                                                <?php endif; ?>></div>
                                            <div class="card-content">
                                                <h3><?= esc($event['event_name']) ?></h3>
                                                <span class="date">
                                                    <?php
                                                    if (!empty($event['event_date'])) {
                                                        echo date('F j, Y', strtotime($event['event_date']));
                                                    } else {
                                                        echo 'N/A Date';
                                                    }
                                                    ?>
                                                </span>
                                                <button class="btn">View details</button>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-center mt-4 w-100">No created events to display.</p>
                            <?php endif; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?= $this->endSection() ?>
    <?= $this->include("partials/footer"); ?>
</body>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    // Initialize Swiper
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 3, // Display 3 slides per view
        spaceBetween: 30, // Space between slides
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 1,
                spaceBetween: 10
            },
            // when window width is >= 768px
            768: {
                slidesPerView: 2,
                spaceBetween: 20
            },
            // when window width is >= 1024px
            1024: {
                slidesPerView: 3,
                spaceBetween: 30
            }
        }
    });

    // IMPORTANT: Consolidate all DOMContentLoaded logic into ONE block
    document.addEventListener("DOMContentLoaded", function() {
        // Update quick figures with dynamic data from controller
        document.getElementById('count-upcoming').textContent = '<?= $upcomingCount ?? 0 ?>';
        document.getElementById('count-pending').textContent = '<?= $ongoingCount ?? 0 ?>';
        document.getElementById('count-concluded').textContent = '<?= $concludedCount ?? 0 ?>';

        // Placeholder for calendar and search functionality (from original HTML/JS)
        const calendarDates = document.getElementById('calendar-dates');
        const currentMonthYearElem = document.getElementById('current-month-year');
        const selectedDateElem = document.getElementById('selected-date');
        const prevMonthBtn = document.getElementById('prev-month');
        const nextMonthBtn = document.getElementById('next-month');

        let currentMonth = new Date().getMonth();
        let currentYear = new Date().getFullYear();
        let selectedDay = new Date().getDate(); // To keep track of the selected day when month changes

        function renderCalendar() {
            calendarDates.innerHTML = ''; // Clear previous dates

            const firstDayOfMonth = new Date(currentYear, currentMonth, 1);
            const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
            const startDayIndex = firstDayOfMonth.getDay(); // 0 for Sunday, 1 for Monday

            currentMonthYearElem.textContent = firstDayOfMonth.toLocaleString('en-US', {
                month: 'long',
                year: 'numeric'
            });

            // Set initial selected date display
            const today = new Date();
            if (currentMonth === today.getMonth() && currentYear === today.getFullYear()) {
                selectedDateElem.textContent = today.toLocaleString('en-US', {
                    month: 'long',
                    day: 'numeric',
                    year: 'numeric'
                });
            } else {
                // Try to keep the same day selected if possible, otherwise default to 1st
                const newSelectedDate = new Date(currentYear, currentMonth, selectedDay);
                if (newSelectedDate.getMonth() !== currentMonth) { // If the day goes beyond month's max
                    selectedDay = 1;
                    newSelectedDate.setDate(1);
                }
                selectedDateElem.textContent = newSelectedDate.toLocaleString('en-US', {
                    month: 'long',
                    day: 'numeric',
                    year: 'numeric'
                });
            }

            // Add blank days for padding
            for (let i = 0; i < startDayIndex; i++) {
                const blankDiv = document.createElement('div');
                calendarDates.appendChild(blankDiv);
            }

            // Add actual days
            for (let day = 1; day <= daysInMonth; day++) {
                const dayDiv = document.createElement('div');
                dayDiv.textContent = day;
                dayDiv.classList.add('calendar-day');

                const dateString = `${currentYear}-${(currentMonth + 1).toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`;

                const fullDate = new Date(currentYear, currentMonth, day);
                if (fullDate.toDateString() === today.toDateString()) {
                    dayDiv.classList.add('current-day');
                }

                if (day === selectedDay && currentMonth === new Date().getMonth() && currentYear === new Date().getFullYear()) {
                    dayDiv.classList.add('selected'); // Highlight selected day
                }

                dayDiv.addEventListener('click', () => {
                    // Remove 'selected' from previously selected day
                    const prevSelected = calendarDates.querySelector('.calendar-day.selected');
                    if (prevSelected) {
                        prevSelected.classList.remove('selected');
                    }
                    dayDiv.classList.add('selected');
                    selectedDay = day; // Update selected day
                    selectedDateElem.textContent = new Date(currentYear, currentMonth, day).toLocaleString('en-US', {
                        month: 'long',
                        day: 'numeric',
                        year: 'numeric'
                    });
                    // Here you would typically fetch events for the selected date
                    // console.log(`Selected date: ${dateString}`);
                });

                calendarDates.appendChild(dayDiv);
            }
        }

        prevMonthBtn.addEventListener('click', () => {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            renderCalendar();
        });

        nextMonthBtn.addEventListener('click', () => {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar();
        });

        renderCalendar(); // Initial render

        // Simple client-side search filter for cards (if needed, otherwise backend search)
        document.getElementById('searchbar-input').addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            const cards = document.querySelectorAll('.swiper-slide');
            cards.forEach(card => {
                const eventName = card.querySelector('.card-content h3').textContent.toLowerCase();
                const eventDate = card.querySelector('.card-content .date').textContent.toLowerCase();
                if (eventName.includes(searchText) || eventDate.includes(searchText)) {
                    card.style.display = ''; // Show
                } else {
                    card.style.display = 'none'; // Hide
                }
            });
        });

        // --- SORTING DROPDOWN LOGIC (now correctly placed) ---
        const dropdown = document.getElementById('dropdown-type');

        dropdown.addEventListener('change', function() {
            const selectedSort = this.value; // Get the selected value (e.g., 'alphabetical', 'newest')

            // Get current URL and its parameters
            const url = new URL(window.location.href);
            const params = url.searchParams;

            // Update or add the 'sort_by' parameter
            params.set('sort_by', selectedSort);

            // Retain the 'search' parameter if it exists from your PHP controller
            // The value of $searchQuery comes from the controller's index method
            const currentSearchQuery = "<?= esc($searchQuery) ?>";
            if (currentSearchQuery) {
                params.set('search', currentSearchQuery);
            } else {
                params.delete('search'); // Remove if it was empty from previous load
            }

            // Navigate to the new URL
            window.location.href = url.toString();
        });
        // --- END SORTING DROPDOWN LOGIC ---
    });
</script>

</html>