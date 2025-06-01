<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('public/css/userdashboard.css') ?>">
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
        .event-status-badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            font-weight: bold;
            text-transform: uppercase;
            margin-left: 10px;
            white-space: nowrap;
        }

        .status-upcoming {
            background-color: #e0f2f7;
            color: #0288d1;
        }

        .status-ongoing {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .status-concluded {
            background-color: #f1f1f1;
            color: #757575;
        }

        .status-n_a {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .calendar-dates div.has-event {
            background-color: #d4edda;
            font-weight: bold;
            border: 1px solid #28a745;
            color: #28a745;
        }

        .calendar-dates div.selected {
            background-color: #007bff !important;
            color: white !important;
            border: 1px solid #007bff !important;
        }

        .calendar-dates div.today {
            border: 2px solid #ffc107;
        }

        .swiper-slide .card {
            background-size: cover;
            background-position: center;
            min-height: 180px;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }

        .swiper-slide .card-link {
            display: block;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
        }

        .swiper-slide .card-content .btn {
            display: none;
        }

        /* New styles for "No Event Yet" message */
        .no-event-message {
            text-align: center;
            padding: 40px;
            font-size: 1.2em;
            color: #6c757d;
        }

        .no-event-message h3 {
            margin-bottom: 15px;
        }

        .no-event-message p {
            font-size: 0.9em;
        }
        #res-date-desc,
#res-time-desc,
#res-venue-lbl,
#res-status-desc,
#res-venue-desc{
    font-family:metropolis-light;
    font-size: 1rem;
    padding:0;

}
#res-status-desc{
    font-family:metropolis-bold;
    font-size: 1rem;
}
#start-time-desc{
    font-family: metropolis-bold;
    font-size: 1rem;
    margin-left:2em;
    margin-right:0.3em;
}
#end-time-desc{
    font-family: metropolis-bold;
    font-size: 1rem;
    margin-right:1em;
    margin-left:0.2em;
}
#res-event-desc{
    font-family:metropolis-extrabold;
    letter-spacing: -0.5px;
    font-size: 1rem;
    margin:0.1em;
    padding:0;
}
#reservation-list-content-p2{
    text-align: end;
    margin:auto 0;
}

#res-venue-desc{
    font-family:metropolis-bold;
    letter-spacing: -0.5px;
    font-size: 1rem;
}
    </style>
</head>

<body>
    <?= $this->extend("layout/base") ?>
    <?= $this->section("content") ?>

    <section id="dashboard-container">
        <div class="container-fluid" id="dashboard-textcontent-container">
            <div id="dashboard-textcontent">
                <?php if (!empty($events)): // Check if there are any events after filtering ?>
                    <div id="dashboard-primedetails">
                        <div id="facilitator-container">
                            <h5 id="facilitator-desc">Event By</h5>
                            <h5 id="facilitator-value">CCIS</h5>
                        </div>
                        <h5 id="event-title-desc">Hackathon 2024</h5>
                        <h5 id="event-venue-desc">UMak Performance Arts Theater</h5>
                    </div>

                    <div id="dashboard-secdetails">
                        <div id="date-container">
                            <h5 id="date-label">DATE</h5>
                            <h5 id="date-desc">MARCH 21, 2025</h5>
                        </div>
                        <div id="time-container">
                            <h5 id="time-label">TIME</h5>
                            <h5 id="time-start-desc">3:00 PM</h5>
                            <h5 id="time-end-desc">3:00 PM</h5>
                        </div>
                        <div id="price-container">
                            <h5 id="price-label">PRICE</h5>
                            <h5 id="price-desc">FREE</h5>
                        </div>
                    </div>

                    <div id="dashboard-terdetails">
                        <p id="event-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                            incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation
                             ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>

                        <div id="seats-desc-outer">
                            <div id="seats-desc-inner">
                                <h5 id="seats-label">AVAILABLE SEATS</h5>
                                <h5 id="seats-value">23</h5>
                            </div>
                            <button id="btn-reserve-seat">Reserve a seat</button>
                        </div>
                    </div>
                <?php else: // No events available after filtering ?>
                    <div class="no-event-message">
                        <h3>No events available for reservation yet!</h3>
                        <p>Please check back later for exciting upcoming events.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div id="dashboard-textcontent-p2">
                <div id="dashboard-searchbar">
                    <input type="text" placeholder="Looking for an event?" id="searchbar-input">
                </div>

                <div id="dashboard-seclayer">
                    <h5 id="dashboard-events-label">Ongoing Events</h5>
                    <div id="sort">
                        <select name="sort-type" id="dropdown-type" aria-label="Sort events by">
                            <option value="alphabetical" class="form-control form-control-lg" id="dropdown-item">A - Z
                            </option>
                            <option value="newest" class="form-control form-control-lg" id="dropdown-item">Newest -
                                Oldest</option>
                        </select>
                    </div>
                </div>
                <div class="carousel-container">
                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper" id="swiper-dynamic-events">
                            </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="container-fluid" id="figures-container">
        <div class="container-fluid h-custom" id="facts-container">
            <div id="lbl-keyfacts-container">
                <h3 id="lbl-keyfacts">QUICK FIGURES</h3>
                <h3 id="lbl-keyfacts2">Your Reservations</h3>
            </div>
            <div class="block" id="attendees-container">
                <h3 id="count-attendees">0</h3>
                <h3 id="lbl-attendees">Attendees</h3>
            </div>
            <div class="block" id="events-container">
                <h3 id="count-events">0</h3>
                <h3 id="lbl-events">Events</h3>
            </div>
            <div class="block" id="venues-container">
                <h3 id="count-venues">0</h3>
                <h3 id="lbl-venues">Venues</h3>
            </div>
        </div>
    </section>
    <section id="calendar-container-outer">
        <div class="container-fluid" id="calendar-container">
            <h4 id="today-date">Selected Date : <span id="selected-date"></span></h4>
            <div class="calendar-header">
                <button id="prev-month"><i class="fas fa-chevron-left"></i></button>
                <h3 id="current-month-year"></h3>
                <button id="next-month"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="calendar-weekdays">
                <div>Sun</div>
                <div>Mon</div>
                <div>Tue</div>
                <div>Wed</div>
                <div>Thu</div>
                <div>Wed</div>
                <div>Fri</div>
                <div>Sat</div>
            </div>
            <div class="calendar-dates" id="calendar-dates">
            </div>
        </div>

        <div id="calendar-reservations-container">
            <div id="accordion-label">
                <h5 id="ongoing-res-label">Events on Selected Date</h5>
                <div id="sort">
                    <select name="sort-type" id="dropdown-reservation-type" aria-label="Sort events by">
                        <option value="alphabetical" class="form-control form-control-lg" id="dropdown-res-item">A - Z
                        </option>
                        <option value="newest" class="form-control form-control-lg" id="dropdown-res-item">Newest -
                            Oldest</option>
                    </select>
                </div>
            </div>
            <div class="list-group" id="reservation-list-group">
                <p id="no-events-selected-date"
                    style="text-align: center; color: #777; margin-top: 20px; display: none;">No events scheduled for
                    this date.</p>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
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
        document.addEventListener("DOMContentLoaded", function() {
            const dynamicEvents = <?= json_encode($events) ?>; // These are already filtered by registration_status === 'Open'
            const allEventSlotsForCalendar = <?= json_encode($allEventSlotsForCalendar) ?>;

            // Update the total event count based on available events
            document.getElementById('count-events').textContent = dynamicEvents.length;

            const facilitatorValue = document.getElementById('facilitator-value');
            const eventTitleDesc = document.getElementById('event-title-desc');
            const eventVenueDesc = document.getElementById('event-venue-desc');
            const dateDesc = document.getElementById('date-desc');
            const timeStartDesc = document.getElementById('time-start-desc');
            const timeEndDesc = document.getElementById('time-end-desc');
            const eventDesc = document.getElementById('event-desc');
            const seatsValue = document.getElementById('seats-value');
            const btnReserveSeat = document.getElementById('btn-reserve-seat');
            const priceDesc = document.getElementById('price-desc');

            let currentDisplayedMainEvent = null;

            function updateMainEventDetails(mainEvent) {
                currentDisplayedMainEvent = mainEvent;
                if (mainEvent) {
                    // Update details with actual event data
                    facilitatorValue.textContent = mainEvent.event_facilitator || 'N/A';
                    eventTitleDesc.textContent = mainEvent.event_name || 'N/A';
                    eventVenueDesc.textContent = mainEvent.venue_type || 'N/A';
                    dateDesc.textContent = mainEvent.date_display || 'N/A';

                    if (mainEvent.start_time_displays && Array.isArray(mainEvent.start_time_displays) && mainEvent.start_time_displays.length > 0) {
                        timeStartDesc.textContent = mainEvent.start_time_displays.join(', ');
                    } else {
                        timeStartDesc.textContent = mainEvent.start_time_display || 'N/A';
                    }

                    if (mainEvent.end_time_displays && Array.isArray(mainEvent.end_time_displays) && mainEvent.end_time_displays.length > 0) {
                        timeEndDesc.textContent = mainEvent.end_time_displays.join(', ');
                    } else {
                        timeEndDesc.textContent = mainEvent.end_time_display || 'N/A';
                    }

                    eventDesc.textContent = mainEvent.event_desc || 'No description available for this event.';
                    seatsValue.textContent = mainEvent.seats || 'N/A';
                    btnReserveSeat.disabled = false; // Enable button if event exists

                    let price = mainEvent.event_price || 'FREE';
                    if (price === '0' || price.toLowerCase() === 'free') {
                        priceDesc.textContent = 'FREE';
                    } else {
                        priceDesc.textContent = `₱ ${parseFloat(price).toFixed(2)}`;
                    }

                }
                // The PHP conditional now handles the "No events" state for the initial load
                // So, we only need to update the placeholders if there are events to display.
                // The JS `updateMainEventDetails` is only called if `dynamicEvents.length > 0`.
            }

            // Initialize main event details display: show the first event if available, otherwise hide the block.
            // This is handled by the PHP `if (!empty($events))` block directly in the HTML.
            // The JavaScript will now only update *within* that block.
            if (dynamicEvents.length > 0) {
                 updateMainEventDetails(dynamicEvents[0]);
            } else {
                // If there are no events, ensure the reserve button is disabled
                const btnReserveSeatElement = document.getElementById('btn-reserve-seat');
                if (btnReserveSeatElement) {
                    btnReserveSeatElement.disabled = true;
                }
            }


            const swiperWrapper = document.getElementById('swiper-dynamic-events');
            swiperWrapper.innerHTML = ''; // Clear any existing content

            if (dynamicEvents.length > 0) {
                dynamicEvents.forEach(mainEvent => {
                    const slide = document.createElement('div');
                    slide.classList.add('swiper-slide');

                    const cardLink = document.createElement('a');
                    cardLink.href = `#event-details`;
                    cardLink.classList.add('card-link');

                    cardLink.addEventListener('click', function(e) {
                        e.preventDefault();
                        updateMainEventDetails(mainEvent);
                    });

                    const cardDiv = document.createElement('div');
                    cardDiv.classList.add('card');
                    const posterUrl = mainEvent.event_poster ? `<?= base_url() ?>${mainEvent.event_poster}` : `<?= base_url('public/uploads/posters/rsg-logo-ondark.png') ?>`;

                    cardDiv.style.backgroundImage = `url('${posterUrl}')`;
                    cardDiv.id = `card-${mainEvent.main_event_identifier}`;

                    const cardContent = document.createElement('div');
                    cardContent.classList.add('card-content');

                    const h3 = document.createElement('h3');
                    h3.textContent = mainEvent.event_name;

                    const dateSpan = document.createElement('span');
                    dateSpan.classList.add('date');
                    dateSpan.textContent = mainEvent.date_display;

                    const statusSpan = document.createElement('span');
                    statusSpan.classList.add('event-status-badge', `status-${mainEvent.status.toLowerCase().replace(' ', '_')}`);
                    statusSpan.textContent = mainEvent.status.toUpperCase();

                    cardContent.appendChild(h3);
                    cardContent.appendChild(dateSpan);
                    cardContent.appendChild(statusSpan);

                    cardLink.appendChild(cardDiv);
                    cardLink.appendChild(cardContent);
                    slide.appendChild(cardLink);
                    swiperWrapper.appendChild(slide);
                });
            } else {
                // Display "No events found" message directly in the swiper
                const noEventsSlide = document.createElement('div');
                noEventsSlide.classList.add('swiper-slide');
                noEventsSlide.innerHTML = `
                    <div class="card-content no-event-message">
                        <h3>No events found.</h3>
                        <p>There are no events available for reservation at the moment.</p>
                    </div>
                `;
                swiperWrapper.appendChild(noEventsSlide);

                // Disable Swiper navigation if no events
                const swiperNavNext = document.querySelector('.swiper-button-next');
                const swiperNavPrev = document.querySelector('.swiper-button-prev');
                if (swiperNavNext) swiperNavNext.style.display = 'none';
                if (swiperNavPrev) swiperNavPrev.style.display = 'none';
            }

            const swiper = new Swiper(".mySwiper", {
                slidesPerView: 'auto',
                spaceBetween: 20,
                centeredSlides: false,
                loop: false,
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                breakpoints: {
                    992: {
                        slidesPerView: 'auto',
                        spaceBetween: 15
                    },
                    768: {
                        slidesPerView: 1,
                        spaceBetween: 10
                    }
                }
            });

            btnReserveSeat.addEventListener('click', function() {
                if (currentDisplayedMainEvent && currentDisplayedMainEvent.main_event_identifier) {
                    const mainEventIdentifier = currentDisplayedMainEvent.main_event_identifier;
                    window.location.href = `<?= base_url('DashboardController/reservation') ?>?main_event_identifier=${mainEventIdentifier}`;
                } else {
                    alert('No event selected or available for reservation.');
                }
            });

            let currentDate = new Date();
            const calendarDatesContainer = document.getElementById('calendar-dates');
            const monthYearDisplay = document.getElementById('current-month-year');
            const selectedDateDisplay = document.getElementById('selected-date');
            const reservationListGroup = document.getElementById('reservation-list-group');
            const noEventsSelectedDateMsg = document.getElementById('no-events-selected-date');

            const eventsByDate = {};
            allEventSlotsForCalendar.forEach(event => {
                const eventDate = new Date(event.event_date);
                const year = eventDate.getFullYear();
                const month = eventDate.getMonth() + 1;
                const day = eventDate.getDate();
                const dateKey = `${year}-${month}-${day}`;

                if (!eventsByDate[dateKey]) {
                    eventsByDate[dateKey] = [];
                }
                eventsByDate[dateKey].push(event);
            });

            function renderCalendar() {
                monthYearDisplay.textContent = new Intl.DateTimeFormat('en-US', {
                    month: 'long',
                    year: 'numeric'
                }).format(currentDate);

                calendarDatesContainer.innerHTML = '';

                const firstDayOfMonth = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
                const lastDayOfMonth = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0);
                const daysInMonth = lastDayOfMonth.getDate();
                const startingDayOfWeek = firstDayOfMonth.getDay();

                for (let i = 0; i < startingDayOfWeek; i++) {
                    const dateElement = document.createElement('div');
                    dateElement.classList.add('empty-date');
                    calendarDatesContainer.appendChild(dateElement);
                }

                const today = new Date();
                for (let i = 1; i <= daysInMonth; i++) {
                    const dateElement = document.createElement('div');
                    dateElement.textContent = i;
                    dateElement.dataset.day = i;

                    const currentLoopDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), i);
                    const dateKey = `${currentLoopDate.getFullYear()}-${currentLoopDate.getMonth() + 1}-${i}`;

                    if (currentLoopDate.getFullYear() === today.getFullYear() &&
                        currentLoopDate.getMonth() === today.getMonth() &&
                        i === today.getDate()) {
                        dateElement.classList.add('today');
                    }

                    if (eventsByDate[dateKey]) {
                        dateElement.classList.add('has-event');
                    }

                    dateElement.addEventListener('click', function() {
                        document.querySelectorAll('.calendar-dates div.selected').forEach(el => {
                            el.classList.remove('selected');
                        });
                        this.classList.add('selected');

                        const selectedDay = parseInt(this.dataset.day);
                        const selectedFullDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), selectedDay);

                        selectedDateDisplay.textContent = new Intl.DateTimeFormat('en-US', {
                            month: 'long',
                            day: 'numeric',
                            year: 'numeric'
                        }).format(selectedFullDate);

                        displayEventsForDate(selectedFullDate);
                    });

                    calendarDatesContainer.appendChild(dateElement);
                }

                const totalCells = startingDayOfWeek + daysInMonth;
                const remainingCells = 42 - totalCells;
                for (let i = 0; i < remainingCells; i++) {
                    const dateElement = document.createElement('div');
                    dateElement.classList.add('empty-date');
                    calendarDatesContainer.appendChild(dateElement);
                }

                if (currentDate.getMonth() === today.getMonth() && currentDate.getFullYear() === today.getFullYear()) {
                    const todayElement = document.querySelector('.calendar-dates .today');
                    if (todayElement) {
                        todayElement.click();
                    }
                } else {
                    selectedDateDisplay.textContent = new Intl.DateTimeFormat('en-US', {
                        month: 'long',
                        day: 'numeric',
                        year: 'numeric'
                    }).format(new Date(currentDate.getFullYear(), currentDate.getMonth(), 1));
                    displayEventsForDate(new Date(currentDate.getFullYear(), currentDate.getMonth(), 1));
                }
            }

            function displayEventsForDate(date) {
                reservationListGroup.innerHTML = '';
                const year = date.getFullYear();
                const month = date.getMonth() + 1;
                const day = date.getDate();
                const dateKey = `${year}-${month}-${day}`;

                const eventsOnThisDate = eventsByDate[dateKey];

                if (eventsOnThisDate && eventsOnThisDate.length > 0) {
                    noEventsSelectedDateMsg.style.display = 'none';
                    eventsOnThisDate.forEach(event => {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.classList.add('list-group-item', 'list-group-item-action');
                        button.id = 'list-group-item';

                        const eventStatus = event.status || 'N/A';
                        const formattedStatusClass = eventStatus.toLowerCase().replace(' ', '_');
                        const formattedStatusText = eventStatus.toUpperCase();

                        button.innerHTML = `
                            <div id="reservation-list-content-p1">
                                <h5 id="res-date-desc">${event.date_display}
                                    <span id="start-time-desc">${event.start_time_display}</span> to <span id="end-time-desc">${event.end_time_display}</span>
                                    <span id="res-status-desc" class="event-status-badge status-${formattedStatusClass}">${formattedStatusText}</span></h5>
                                <h5 id="res-event-desc">${event.event_name}</h5>
                            </div>
                            <div id="reservation-list-content-p2">
                                <h5 id="res-venue-lbl">Venue at</h5>
                                <h5 id="res-venue-desc">${event.venue_type}</h5>
                            </div>
                        `;
                        const mainEventForCalendarSlot = dynamicEvents.find(me => me.main_event_identifier === event.main_event_identifier);
                        if (mainEventForCalendarSlot) {
                            button.addEventListener('click', function() {
                                updateMainEventDetails(mainEventForCalendarSlot);
                            });
                        }
                        reservationListGroup.appendChild(button);
                    });
                } else {
                    noEventsSelectedDateMsg.style.display = 'block';
                }
            }

            document.getElementById('prev-month').addEventListener('click', function() {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar();
            });

            document.getElementById('next-month').addEventListener('click', function() {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar();
            });

            renderCalendar();
        });
    </script>
    <?= $this->endSection() ?>
    <?= $this->include("partials/footer"); ?>
</body>

</html>