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
        #res-venue-desc {
            font-family: metropolis-light;
            font-size: 1rem;
            padding: 0;

        }

        #res-status-desc {
            font-family: metropolis-bold;
            font-size: 1rem;
        }

        #start-time-desc {
            font-family: metropolis-bold;
            font-size: 1rem;
            margin-left: 2em;
            margin-right: 0.3em;
        }

        #end-time-desc {
            font-family: metropolis-bold;
            font-size: 1rem;
            margin-right: 1em;
            margin-left: 0.2em;
        }

        #res-event-desc {
            font-family: metropolis-extrabold;
            letter-spacing: -0.5px;
            font-size: 1rem;
            margin: 0.1em;
            padding: 0;
        }

        #reservation-list-content-p2 {
            text-align: end;
            margin: auto 0;
        }

        #res-venue-desc {
            font-family: metropolis-bold;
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
                <?php if (!empty($events)): // Check if there are any events after filtering 
                ?>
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
                <?php else: // No events available after filtering 
                ?>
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
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Simple client-side search filter for cards (if needed, otherwise backend search)
        document.getElementById('searchbar-input').addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            const cards = document.querySelectorAll('.swiper-slide');
            cards.forEach(card => {
                // Check if card-content exists before trying to access its children
                const cardContent = card.querySelector('.card-content');
                if (cardContent) {
                    const eventNameElement = cardContent.querySelector('h3');
                    const eventDateElement = cardContent.querySelector('.date');

                    const eventName = eventNameElement ? eventNameElement.textContent.toLowerCase() : '';
                    const eventDate = eventDateElement ? eventDateElement.textContent.toLowerCase() : '';

                    if (eventName.includes(searchText) || eventDate.includes(searchText)) {
                        card.style.display = ''; // Show
                    } else {
                        card.style.display = 'none'; // Hide
                    }
                } else {
                    // If it's a "no event message" slide, always show it or hide it based on overall search results
                    // For now, let's assume we hide non-event slides during search if they don't contain the text.
                    // You might adjust this logic if you want the "no event" message to persist during some searches.
                    if (!card.classList.contains('no-event-message')) { // Assuming no-event-message is a class on the slide itself or inner div
                        card.style.display = 'none';
                    }
                }
            });

            // Re-check if after filtering, all cards are hidden. If so, display a general "no search results" message.
            // This requires more sophisticated logic to handle. For now, the individual card hiding is sufficient.
        });


        document.addEventListener("DOMContentLoaded", function() {
            // PHP variables passed from the controller
            const dynamicEvents = <?= json_encode($events) ?>; // Events with registration_status === 'Open'
            const allEventSlotsForCalendar = <?= json_encode($allEventSlotsForCalendar) ?>; // All event slots for calendar dates

            // Update the total event count based on available events for the main dashboard section
            document.getElementById('count-events').textContent = dynamicEvents.length;

            // Main event details display elements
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

            let currentDisplayedMainEvent = null; // To keep track of the event currently displayed in the main dashboard

            function updateMainEventDetails(mainEvent) {
                currentDisplayedMainEvent = mainEvent;
                if (mainEvent) {
                    facilitatorValue.textContent = mainEvent.event_facilitator || 'N/A';
                    eventTitleDesc.textContent = mainEvent.event_name || 'N/A';
                    eventVenueDesc.textContent = mainEvent.venue_type || 'N/A';
                    dateDesc.textContent = mainEvent.date_display || 'N/A';

                    // Handle multiple start/end times if available (from event_slots)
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

                } else {
                    // This block should ideally not be hit if PHP's 'if (!empty($events))' works as intended
                    // But as a fallback, if for some reason an update is called with null/undefined, handle it.
                    facilitatorValue.textContent = 'N/A';
                    eventTitleDesc.textContent = 'No Event Selected';
                    eventVenueDesc.textContent = 'N/A';
                    dateDesc.textContent = 'N/A';
                    timeStartDesc.textContent = 'N/A';
                    timeEndDesc.textContent = 'N/A';
                    eventDesc.textContent = 'Select an event from the list to see its details.';
                    seatsValue.textContent = 'N/A';
                    priceDesc.textContent = 'N/A';
                    btnReserveSeat.disabled = true;
                }
            }

            // Swiper (Ongoing Events) Logic
            const swiperWrapper = document.getElementById('swiper-dynamic-events');
            const dropdownType = document.getElementById('dropdown-type'); // Sort dropdown for Ongoing Events

            // Initialize with the default sort order (alphabetical is the first option)
            let currentSortOrderSwiper = dropdownType.value;

            // Function to render/re-render the Swiper slides
            function renderSwiperEvents(eventsToRender) {
                swiperWrapper.innerHTML = ''; // Clear any existing content

                if (eventsToRender.length > 0) {
                    eventsToRender.forEach(mainEvent => {
                        const slide = document.createElement('div');
                        slide.classList.add('swiper-slide');

                        const cardLink = document.createElement('a');
                        cardLink.href = `#event-details`; // Scrolls to the main details section
                        cardLink.classList.add('card-link');

                        cardLink.addEventListener('click', function(e) {
                            e.preventDefault(); // Prevent default anchor behavior
                            updateMainEventDetails(mainEvent);
                            // Optional: Scroll to the top of the dashboard-textcontent-container
                            document.getElementById('dashboard-textcontent-container').scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        });

                        const cardDiv = document.createElement('div');
                        cardDiv.classList.add('card');
                        const posterUrl = mainEvent.event_poster ? `<?= base_url() ?>${mainEvent.event_poster}` : `<?= base_url('public/uploads/posters/rsg-logo-ondark.png') ?>`;

                        cardDiv.style.backgroundImage = `url('${posterUrl}')`;
                        cardDiv.id = `card-${mainEvent.main_event_identifier}`; // Unique ID for each card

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

                    // Destroy and reinitialize Swiper instance to reflect new slides
                    if (window.swiperInstance) {
                        window.swiperInstance.destroy(true, true);
                    }
                    window.swiperInstance = new Swiper(".mySwiper", {
                        slidesPerView: 'auto',
                        spaceBetween: 20,
                        centeredSlides: false,
                        loop: false, // Set loop to false for dynamic content where length might change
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

                    // Ensure navigation buttons are visible if events are present
                    document.querySelector('.swiper-button-next').style.display = '';
                    document.querySelector('.swiper-button-prev').style.display = '';

                } else {
                    // Display "No events found" message directly in the swiper
                    const noEventsSlide = document.createElement('div');
                    noEventsSlide.classList.add('swiper-slide'); // Keep swiper-slide for styling consistency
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

                    // Destroy existing Swiper instance if it exists and there are no slides
                    if (window.swiperInstance) {
                        window.swiperInstance.destroy(true, true);
                        window.swiperInstance = null; // Clear the instance
                    }
                }
            }

            // Function to sort the main event list for the Swiper
            function sortSwiperEvents(events, sortOrder) {
                // Create a shallow copy to avoid modifying the original array that might be used elsewhere
                const sortedEvents = [...events];
                if (sortOrder === 'alphabetical') {
                    sortedEvents.sort((a, b) => a.event_name.localeCompare(b.event_name));
                } else if (sortOrder === 'newest') {
                    // Sort by event_date, then by event_id or start_time for stable sorting if dates are same
                    sortedEvents.sort((a, b) => {
                        const dateA = new Date(a.event_date);
                        const dateB = new Date(b.event_date);
                        if (dateA.getTime() === dateB.getTime()) {
                            // If dates are the same, sort by main_event_identifier (assuming it's a number or can be compared)
                            return b.main_event_identifier - a.main_event_identifier;
                        }
                        return dateB - dateA; // Newest date first
                    });
                }
                return sortedEvents;
            }

            // Event listener for the "Ongoing Events" sort dropdown
            dropdownType.addEventListener('change', function() {
                currentSortOrderSwiper = this.value; // Update the current sort order
                const sortedEvents = sortSwiperEvents(dynamicEvents, currentSortOrderSwiper);
                renderSwiperEvents(sortedEvents);
                // After re-rendering, if there are events, update main details with the first one
                if (sortedEvents.length > 0) {
                    updateMainEventDetails(sortedEvents[0]);
                } else {
                    // If no events after sorting, handle UI for no events
                    updateMainEventDetails(null); // Pass null to clear details
                }
            });

            // Initial render of Swiper events based on the default sort order (alphabetical by HTML default)
            const initialSortedSwiperEvents = sortSwiperEvents(dynamicEvents, currentSortOrderSwiper);
            renderSwiperEvents(initialSortedSwiperEvents);

            // Initialize main event details display with the first event (if any)
            if (initialSortedSwiperEvents.length > 0) {
                updateMainEventDetails(initialSortedSwiperEvents[0]);
            } else {
                // If there are no events in dynamicEvents, disable the reserve button
                const btnReserveSeatElement = document.getElementById('btn-reserve-seat');
                if (btnReserveSeatElement) {
                    btnReserveSeatElement.disabled = true;
                }
            }

            // Reservation Button functionality
            btnReserveSeat.addEventListener('click', function() {
                if (currentDisplayedMainEvent && currentDisplayedMainEvent.main_event_identifier) {
                    const mainEventIdentifier = currentDisplayedMainEvent.main_event_identifier;
                    window.location.href = `<?= base_url('DashboardController/reservation') ?>?main_event_identifier=${mainEventIdentifier}`;
                } else {
                    alert('No event selected or available for reservation.');
                }
            });

            // Calendar (Events on Selected Date) Logic
            let currentDate = new Date(); // Current date for calendar navigation
            const calendarDatesContainer = document.getElementById('calendar-dates');
            const monthYearDisplay = document.getElementById('current-month-year');
            const selectedDateDisplay = document.getElementById('selected-date');
            const reservationListGroup = document.getElementById('reservation-list-group');
            const noEventsSelectedDateMsg = document.getElementById('no-events-selected-date');
            const dropdownReservationType = document.getElementById('dropdown-reservation-type'); // Sort dropdown for Calendar Events

            // Initialize with the default sort order for calendar events (alphabetical is first option)
            let currentSortOrderCalendar = dropdownReservationType.value;

            // Pre-process allEventSlotsForCalendar into a map for quick lookup by date
            const eventsByDate = {};
            allEventSlotsForCalendar.forEach(event => {
                const eventDate = new Date(event.event_date);
                // Use UTC methods to avoid timezone issues affecting date keys
                const year = eventDate.getFullYear();
                const month = eventDate.getMonth() + 1; // getMonth() is 0-indexed
                const day = eventDate.getDate();
                const dateKey = `${year}-${month}-${day}`;

                if (!eventsByDate[dateKey]) {
                    eventsByDate[dateKey] = [];
                }
                eventsByDate[dateKey].push(event);
            });

            // Function to render the calendar grid
            function renderCalendar() {
                monthYearDisplay.textContent = new Intl.DateTimeFormat('en-US', {
                    month: 'long',
                    year: 'numeric'
                }).format(currentDate);

                calendarDatesContainer.innerHTML = ''; // Clear previous dates

                const firstDayOfMonth = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
                const lastDayOfMonth = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0);
                const daysInMonth = lastDayOfMonth.getDate();
                const startingDayOfWeek = firstDayOfMonth.getDay(); // 0 (Sunday) to 6 (Saturday)

                // Add empty divs for days before the first day of the month
                for (let i = 0; i < startingDayOfWeek; i++) {
                    const dateElement = document.createElement('div');
                    dateElement.classList.add('empty-date');
                    calendarDatesContainer.appendChild(dateElement);
                }

                const today = new Date(); // Get today's date for highlighting
                // Add divs for each day of the month
                for (let i = 1; i <= daysInMonth; i++) {
                    const dateElement = document.createElement('div');
                    dateElement.textContent = i;
                    dateElement.dataset.day = i; // Store day for easy retrieval

                    const currentLoopDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), i);
                    const dateKey = `${currentLoopDate.getFullYear()}-${currentLoopDate.getMonth() + 1}-${i}`;

                    // Add 'today' class if it's the current date
                    if (currentLoopDate.getFullYear() === today.getFullYear() &&
                        currentLoopDate.getMonth() === today.getMonth() &&
                        i === today.getDate()) {
                        dateElement.classList.add('today');
                    }

                    // Add 'has-event' class if there are events on this date
                    if (eventsByDate[dateKey] && eventsByDate[dateKey].length > 0) {
                        dateElement.classList.add('has-event');
                    }

                    // Click listener for each date cell
                    dateElement.addEventListener('click', function() {
                        // Remove 'selected' class from previously selected date
                        document.querySelectorAll('.calendar-dates div.selected').forEach(el => {
                            el.classList.remove('selected');
                        });
                        this.classList.add('selected'); // Add 'selected' class to the clicked date

                        const selectedDay = parseInt(this.dataset.day);
                        const selectedFullDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), selectedDay);

                        // Update selected date display
                        selectedDateDisplay.textContent = new Intl.DateTimeFormat('en-US', {
                            month: 'long',
                            day: 'numeric',
                            year: 'numeric'
                        }).format(selectedFullDate);

                        // Display events for the newly selected date
                        displayEventsForDate(selectedFullDate);
                    });

                    calendarDatesContainer.appendChild(dateElement);
                }

                // Add empty divs for days after the last day of the month to fill the last row
                const totalCells = startingDayOfWeek + daysInMonth;
                const remainingCells = 42 - totalCells; // Max 6 rows * 7 days = 42 cells
                for (let i = 0; i < remainingCells; i++) {
                    const dateElement = document.createElement('div');
                    dateElement.classList.add('empty-date');
                    calendarDatesContainer.appendChild(dateElement);
                }

                // Automatically select today's date if it's in the current view, or the first day of the month
                if (currentDate.getMonth() === today.getMonth() && currentDate.getFullYear() === today.getFullYear()) {
                    const todayElement = document.querySelector('.calendar-dates .today');
                    if (todayElement) {
                        todayElement.click(); // Programmatically click today's date to display its events
                    } else {
                        // Fallback if 'today' is not visible (e.g., month has passed)
                        const firstDayElement = document.querySelector(`.calendar-dates div[data-day="1"]`);
                        if (firstDayElement) {
                            firstDayElement.click();
                        } else {
                            // Handle case where calendar is completely empty (shouldn't happen with default 42 cells)
                            selectedDateDisplay.textContent = new Intl.DateTimeFormat('en-US', {
                                month: 'long',
                                day: 'numeric',
                                year: 'numeric'
                            }).format(new Date(currentDate.getFullYear(), currentDate.getMonth(), 1));
                            displayEventsForDate(new Date(currentDate.getFullYear(), currentDate.getMonth(), 1));
                        }
                    }
                } else {
                    // If not current month, select the first day of the month by default
                    const firstDayElement = document.querySelector(`.calendar-dates div[data-day="1"]`);
                    if (firstDayElement) {
                        firstDayElement.click();
                    } else {
                        selectedDateDisplay.textContent = new Intl.DateTimeFormat('en-US', {
                            month: 'long',
                            day: 'numeric',
                            year: 'numeric'
                        }).format(new Date(currentDate.getFullYear(), currentDate.getMonth(), 1));
                        displayEventsForDate(new Date(currentDate.getFullYear(), currentDate.getMonth(), 1));
                    }
                }
            }

            // Function to display events for a specific date in the reservation list
            function displayEventsForDate(date) {
                reservationListGroup.innerHTML = ''; // Clear existing list items
                const year = date.getFullYear();
                const month = date.getMonth() + 1;
                const day = date.getDate();
                const dateKey = `${year}-${month}-${day}`;

                let eventsOnThisDate = eventsByDate[dateKey]; // Get all event slots for this specific date

                if (eventsOnThisDate && eventsOnThisDate.length > 0) {
                    noEventsSelectedDateMsg.style.display = 'none'; // Hide "No events" message

                    // Sort the events for this date based on the current calendar sort order
                    eventsOnThisDate = sortCalendarEvents([...eventsOnThisDate], currentSortOrderCalendar);

                    eventsOnThisDate.forEach(event => {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.classList.add('list-group-item', 'list-group-item-action');
                        button.id = 'list-group-item'; // Note: ID should be unique if multiple. Consider using class instead.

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

                        // Find the corresponding main event from dynamicEvents to update the main dashboard area
                        const mainEventForCalendarSlot = dynamicEvents.find(me => me.main_event_identifier === event.main_event_identifier);
                        if (mainEventForCalendarSlot) {
                            button.addEventListener('click', function() {
                                updateMainEventDetails(mainEventForCalendarSlot);
                                // Optional: Scroll to the top of the dashboard-textcontent-container
                                document.getElementById('dashboard-textcontent-container').scrollIntoView({
                                    behavior: 'smooth',
                                    block: 'start'
                                });
                            });
                        }
                        reservationListGroup.appendChild(button);
                    });
                } else {
                    noEventsSelectedDateMsg.style.display = 'block'; // Show "No events" message
                }
            }

            // Function to sort the calendar events by date and time
            function sortCalendarEvents(events, sortOrder) {
                const sortedEvents = [...events]; // Create a shallow copy
                if (sortOrder === 'alphabetical') {
                    sortedEvents.sort((a, b) => a.event_name.localeCompare(b.event_name));
                } else if (sortOrder === 'newest') {
                    sortedEvents.sort((a, b) => {
                        // Parse full date and time for accurate chronological sorting
                        const dateTimeA = new Date(`${a.event_date} ${a.start_time_display}`);
                        const dateTimeB = new Date(`${b.event_date} ${b.start_time_display}`);
                        return dateTimeB - dateTimeA; // Newest first
                    });
                }
                return sortedEvents;
            }

            // Event listener for the "Events on Selected Date" sort dropdown
            dropdownReservationType.addEventListener('change', function() {
                currentSortOrderCalendar = this.value; // Update the current sort order
                // Re-display events for the currently selected date with the new sort order
                const selectedDateElement = document.querySelector('.calendar-dates div.selected');
                if (selectedDateElement) {
                    const selectedDay = parseInt(selectedDateElement.dataset.day);
                    // Ensure currentDate is correctly set to the month of the selected day
                    const selectedFullDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), selectedDay);
                    displayEventsForDate(selectedFullDate);
                } else {
                    // If no date is explicitly selected (e.g., first load of a non-current month),
                    // default to showing events for the first day of the current calendar month.
                    displayEventsForDate(new Date(currentDate.getFullYear(), currentDate.getMonth(), 1));
                }
            });

            // Calendar navigation buttons
            document.getElementById('prev-month').addEventListener('click', function() {
                currentDate.setMonth(currentDate.getMonth() - 1); // Go to previous month
                renderCalendar(); // Re-render calendar
            });

            document.getElementById('next-month').addEventListener('click', function() {
                currentDate.setMonth(currentDate.getMonth() + 1); // Go to next month
                renderCalendar(); // Re-render calendar
            });

            // Initial render of the calendar
            renderCalendar();
        });
    </script>
    <?= $this->endSection() ?>
    <?= $this->include("partials/footer"); ?>
</body>

</html>