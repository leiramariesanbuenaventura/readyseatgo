<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('public/css/seatreservation.css') ?>">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Add a style for unavailable seats if not already defined in seatreservation.css */
        .seat input[type="radio"]:disabled+label {
            background-color: #23ABE6;
            /* Or any color for unavailable seats */
            cursor: not-allowed;
            color: #666;
        }

        .seat input[type="radio"]:disabled+label:hover {
            cursor: not-allowed;
            transform: translateY(0px);
            /* Prevent hover effect on disabled seats */
            box-shadow: none;
            /* Remove shadow on hover for disabled seats */
        }

        #available-color {
            background-color: aliceblue;
            /* Example color for available seats */
        }

        #selected-color {
            background-color: #f2ec26;
            /* Example color for selected seats */
        }

        /* Define color for unavailable in legend */
        #unavailable-color {
            background-color: #23ABE6;
        }

        #stage-label {
            font-family: metropolis-semi;
            font-size: 0.9rem !important;
            color: #f2ec26;
            width: 100%;
            margin-top: 3em;
            margin-bottom: 3em;
            text-align: center;
        }
    </style>
</head>

<body>
    <?= $this->extend("layout/base") ?>
    <?= $this->section("content") ?>

    <section id="reservation-section">
        <div class="container-fluid h-custom" id="reservation-content-container">
            <div id="reservation-details-container">
                <?php if ($selectedEvent): ?>
                    <h5 id="event-faci">Event by <span
                            id="faci"><?= esc($selectedEvent['event_facilitator'] ?? 'N/A') ?></span></h5>
                    <h5 id="event-name"><?= esc($selectedEvent['event_name'] ?? 'N/A') ?></h5>
                    <h4 id="venue-name"><?= esc($selectedEvent['venue_type'] ?? 'N/A') ?></h4>
                    <h3 id="event-price-tag">
                        FREE
                    </h3>
                    <p id="event-desc"><?= esc($selectedEvent['event_desc'] ?? 'No description provided.') ?></p>
                <?php else: ?>
                    <h5 id="event-faci">Event by <span id="faci">N/A</span></h5>
                    <h5 id="event-name">Event Not Found</h5>
                    <h4 id="venue-name">Please go back and select an event.</h4>
                    <h3 id="event-price-tag">N/A</h3>
                    <p id="event-desc">No event details to display.</p>
                <?php endif; ?>
                <div id="picking-details-container">
                    <div id="selection">
                        <div class="dropdown">
                            <select name="date-slot" id="dropdown-date-slot" aria-placeholder="Select a date" class="form-control form-control-lg">
                                <?= implode("\n", $eventDatesOptions) ?>
                            </select>
                        </div>
                        <div class="dropdown">
                            <select name="time-slot" id="dropdown-time-slot" aria-placeholder="Select a time" class="form-control form-control-lg">
                                <?= implode("\n", $eventTimeSlotsOptions) ?>
                            </select>
                        </div>
                    </div>
                    <div id="selected-details">
                        <div id="seat-number-details">
                            <h3 id="seat-number-detail-label">Selected Seat</h3>
                            <h3 id="seat-number-desc">N/A</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div id="reservation-chart-container">
                <div id="seat-layout-container">
                    <div id="seats-text-content">
                        <div class="dropdown">
                            <select name="event-type" id="dropdown-event-selector" class="form-control form-control-lg">
                                <?= implode("\n", $eventSelectorOptions) ?>
                            </select>
                        </div>
                    </div>
                    <div id="seats">
                        <h6 id="stage-label">FRONT STAGE</h6>
                        <form action="<?= base_url('DashboardController/storeReservation') ?>" method="post"
                            id="reservationForm">
                            <?= csrf_field() ?>
                            <input type="hidden" name="event_id" id="hidden-event-id" value="<?= esc($initialSelectedSlot['value'] ?? '') ?>">
                            <input type="hidden" name="reservation_date" id="hidden-reservation-date" value="<?= esc($initialSelectedSlot['date'] ?? '') ?>">
                            <input type="hidden" name="reservation_start_time" id="hidden-reservation-start-time" value="<?= esc($initialSelectedSlot['start_time'] ?? '') ?>">
                            <input type="hidden" name="reservation_end_time" id="hidden-reservation-end-time" value="<?= esc($initialSelectedSlot['end_time'] ?? '') ?>">
                            <input type="hidden" name="selected_seat_id" id="hidden-selected-seat-id">

                            <?= $this->include("partials/seatchart"); ?>
                            <h6 id="stage-label">TECHNICAL BOOTH</h6>

                            <div id="legend-chart">
                                <div class="legend-chart-item">
                                    <div class="color-dot" id="available-color"></div>
                                    <h6 class="legend-label">Available</h6>
                                </div>
                                <div class="legend-chart-item">
                                    <div class="color-dot" id="selected-color"></div>
                                    <h6 class="legend-label">Selected</h6>
                                </div>
                                <div class="legend-chart-item">
                                    <div class="color-dot" id="unavailable-color"></div>
                                    <h6 class="legend-label">Reserved</h6>
                                </div>
                            </div>

                            <h6 id="seat-note">Note: Only one seat can be reserved per person</h6>

                            <div id="btn-reserve-container">
                                <button type="submit" id="btn-reserve-seat">Reserve a seat</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?= $this->endSection() ?>
    <?= $this->include("partials/footer"); ?>

</body>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Renamed 'reserveButton' to 'submitButton' for clarity to avoid confusion with the old AJAX setup
        const submitButton = document.getElementById('btn-reserve-seat');
        const hiddenEventId = document.getElementById('hidden-event-id');
        const hiddenReservationDate = document.getElementById('hidden-reservation-date');
        const hiddenReservationTime = document.getElementById('hidden-reservation-start-time');
        const hiddenReservationEndTime = document.getElementById('hidden-reservation-end-time'); // Keep if needed
        const hiddenSelectedSeatId = document.getElementById('hidden-selected-seat-id');

        const dateSlotDropdown = document.getElementById('dropdown-date-slot');
        const timeSlotDropdown = document.getElementById('dropdown-time-slot');
        const eventSelectorDropdown = document.getElementById('dropdown-event-selector');

        const eventDetails = <?= json_encode($selectedEvent) ?>;

        console.log("eventDetails from PHP:", eventDetails); // Add this
        console.log("Element with faci ID:", document.getElementById('faci')); // Add this

        document.getElementById('faci').textContent = eventDetails.event_facilitator || 'N/A'; // This is line 547




        const allEventsForDropdown = <?= json_encode($allEvents) ?>; // PHP variable renamed for clarity
        const allEventSlotsData = <?= json_encode($eventSlots) ?>; // All individual event slots for the selected main event
        let reservedSeats = <?= json_encode($reservedSeats ?? []) ?>; // Initially reserved seats

        const seatNumberDesc = document.getElementById('seat-number-desc');
        const btnReserveSeat = document.getElementById('btn-reserve-seat'); // This refers to the submit button
        let selectedSeatInput = null; // Holds the currently selected radio button element

        // Populate initial event details display
        document.getElementById('faci').textContent = eventDetails.event_facilitator || 'N/A';
        document.getElementById('event-name').textContent = eventDetails.event_name || 'No Event Selected';
        document.getElementById('venue-name').textContent = eventDetails.venue_type || 'N/A';
        document.getElementById('event-desc').textContent = eventDetails.event_desc || 'No description available.';

        // Hide event poster display if it exists on this page (from previous context, not directly in provided code)
        const eventPosterDisplay = document.getElementById('event-poster-display');
        if (eventPosterDisplay) {
            eventPosterDisplay.style.display = 'none';
            eventPosterDisplay.removeAttribute('src');
            eventPosterDisplay.removeAttribute('alt');
        }

        // Helper function to format time
        function formatTime(timeString) {
            if (!timeString || typeof timeString !== 'string' || timeString.trim() === '') {
                return 'Invalid Time';
            }
            try {
                const dateObj = new Date(`2000-01-01T${timeString}`);
                if (isNaN(dateObj.getTime())) {
                    return 'Invalid Time';
                }
                return dateObj.toLocaleTimeString('en-US', {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                });
            } catch (e) {
                console.error("Error formatting time:", timeString, e);
                return 'Invalid Time';
            }
        }

        // Function to update hidden inputs and display event details
        async function updateEventDetailsAndHiddenInputs() {
            const selectedDateOption = dateSlotDropdown.options[dateSlotDropdown.selectedIndex];
            const selectedTimeOption = timeSlotDropdown.options[timeSlotDropdown.selectedIndex];

            let currentEventId = '';
            let currentReservationDate = '';
            let currentStartTime = '';
            let currentEndTime = '';

            if (selectedDateOption && selectedTimeOption) {
                // Ensure the value of timeSlotDropdown option is the actual event slot ID (e.g., from 'events.id')
                currentEventId = selectedTimeOption.value;
                currentReservationDate = selectedDateOption.value;
                currentStartTime = selectedTimeOption.dataset.startTime; // Get start_time from data-attribute
                currentEndTime = selectedTimeOption.dataset.endTime; // Get end_time from data-attribute

                // Find the corresponding event slot data to update display details
                const currentSlotDetails = allEventSlotsData.find(slot => String(slot.id) === String(currentEventId));

                if (currentSlotDetails) {
                    document.getElementById('faci').textContent = currentSlotDetails.event_facilitator || 'N/A';
                    document.getElementById('event-name').textContent = currentSlotDetails.event_name || 'N/A';
                    document.getElementById('venue-name').textContent = currentSlotDetails.venue_type || 'N/A';
                    document.getElementById('event-desc').textContent = currentSlotDetails.event_desc || 'No description provided.';
                }

            }

            hiddenEventId.value = currentEventId;
            hiddenReservationDate.value = currentReservationDate;
            hiddenReservationTime.value = currentStartTime;
            hiddenReservationEndTime.value = currentEndTime; // Update hidden end time

            // Fetch and update reserved seats based on the newly selected slot
            await fetchReservedSeats(currentEventId, currentReservationDate, currentStartTime);
            updateSeatChart();
        }

        // Function to fetch reserved seats via AJAX
        async function fetchReservedSeats(eventId, date, time) {
            if (!eventId || !date || !time) {
                console.warn("Cannot fetch reserved seats: Missing event ID, date, or time.");
                reservedSeats = [];
                return;
            }
            try {
                const response = await fetch(`<?= base_url('DashboardController/getReservedSeatsAjax') ?>?eventId=${eventId}&date=${date}&time=${time}`);
                if (!response.ok) {
                    throw new Error('Network response was not ok.');
                }
                reservedSeats = await response.json();
                console.log("AJAX fetched reserved seats:", reservedSeats);
            } catch (error) {
                console.error('Error fetching reserved seats:', error);
                reservedSeats = [];
            }
        }

        // Function to update the seat chart based on reserved seats
        function updateSeatChart() {
            // Reset all seats to available
            document.querySelectorAll('.seat').forEach(seatDiv => {
                const radioButton = seatDiv.querySelector('input[type="radio"]');
                seatDiv.classList.remove('unavailable', 'selected'); // Remove unavailable and selected classes
                radioButton.disabled = false;
                radioButton.checked = false; // Uncheck all radio buttons
            });

            // Mark reserved seats as unavailable
            reservedSeats.forEach(seatId => {
                const seatDiv = document.querySelector(`.seat[data-seat-id="${seatId}"]`);
                if (seatDiv) {
                    const radioButton = seatDiv.querySelector('input[type="radio"]');
                    seatDiv.classList.add('unavailable');
                    radioButton.disabled = true;
                    radioButton.checked = false; // Ensure it's unchecked
                }
            });

            // Reset selected seat display
            selectedSeatInput = null;
            seatNumberDesc.textContent = 'N/A';
            hiddenSelectedSeatId.value = '';
            btnReserveSeat.disabled = true; // Disable button until a seat is selected
        }

        // Event listener for date slot dropdown change
        if (dateSlotDropdown) {
            dateSlotDropdown.addEventListener('change', populateTimeSlotDropdown);
        }

        // Event listener for time slot dropdown change
        if (timeSlotDropdown) {
            timeSlotDropdown.addEventListener('change', updateEventDetailsAndHiddenInputs);
        }

        // Seat selection logic (updated to use 'change' event on radio buttons directly)
        document.querySelectorAll('.seat input[type="radio"]').forEach(radioButton => {
            radioButton.addEventListener('change', function() {
                const parentSeatDiv = this.closest('.seat');

                if (this.disabled) {
                    alert('This seat is unavailable. Please choose another.');
                    this.checked = false; // Ensure it's not checked if disabled
                    return;
                }

                // Deselect previous seat visually
                if (selectedSeatInput && selectedSeatInput !== this) {
                    selectedSeatInput.closest('.seat').classList.remove('selected');
                }

                // Apply/remove 'selected' class and update hidden input
                if (this.checked) {
                    parentSeatDiv.classList.add('selected');
                    selectedSeatInput = this;
                    const seatId = parentSeatDiv.dataset.seatId;
                    seatNumberDesc.textContent = seatId;
                    hiddenSelectedSeatId.value = seatId; // Crucial: Update the hidden input
                    btnReserveSeat.disabled = false;
                } else {
                    parentSeatDiv.classList.remove('selected');
                    selectedSeatInput = null;
                    seatNumberDesc.textContent = 'N/A';
                    hiddenSelectedSeatId.value = ''; // Crucial: Clear the hidden input
                    btnReserveSeat.disabled = true;
                }
            });
        });

        // Client-side validation before form submission
        // This is correctly attached to the form's submit event.
        document.getElementById('reservationForm').addEventListener('submit', function(e) {
            if (!hiddenSelectedSeatId.value) {
                e.preventDefault();
                alert('Please select a seat before reserving.');
                return;
            }
            if (!hiddenReservationDate.value || !hiddenReservationTime.value || !hiddenEventId.value) {
                e.preventDefault();
                alert('Please select a valid date and time slot.');
                return;
            }
            const selectedSeatElement = document.querySelector(`.seat[data-seat-id="${hiddenSelectedSeatId.value}"]`);
            if (selectedSeatElement && selectedSeatElement.classList.contains('unavailable')) {
                e.preventDefault();
                alert('The selected seat is no longer available. Please choose another.');
            }
        });


        // Function to populate the time slot dropdown based on selected date
        function populateTimeSlotDropdown() {
            if (!timeSlotDropdown) return;
            timeSlotDropdown.innerHTML = ''; // Clear existing options

            const selectedDate = dateSlotDropdown.value;

            // Filter all event slots for the selected date
            // Note: `eventSlots` comes from PHP, containing all slots for the *main* event
            const filteredTimeSlots = allEventSlotsData.filter(slot => slot.event_date === selectedDate);

            if (filteredTimeSlots.length > 0) {
                // Sort time slots by start_time
                filteredTimeSlots.sort((a, b) => {
                    const timeA = new Date(`1970-01-01T${a.start_time}`);
                    const timeB = new Date(`1970-01-01T${b.start_time}`);
                    return timeA - timeB;
                });

                filteredTimeSlots.forEach(slot => {
                    const option = document.createElement('option');
                    // The value of the option should be the event slot's ID (which is 'id' in your EventModel data, not 'event_id')
                    option.value = slot.id; // Corrected to use 'id'
                    option.textContent = `${formatTime(slot.start_time)} - ${formatTime(slot.end_time)}`;
                    // Store start_time and end_time as data attributes for easy retrieval
                    option.dataset.startTime = slot.start_time;
                    option.dataset.endTime = slot.end_time;
                    timeSlotDropdown.appendChild(option);
                });

                // Select the first available time slot by default
                timeSlotDropdown.value = filteredTimeSlots[0].id;
                timeSlotDropdown.disabled = false;
            } else {
                const option = document.createElement('option');
                option.value = '';
                option.textContent = 'No time slots available for this date';
                timeSlotDropdown.appendChild(option);
                timeSlotDropdown.disabled = true;
            }

            // After populating time slots, update the main event details and seat chart
            updateEventDetailsAndHiddenInputs();
        }

        // Initialize dropdowns and seat chart on page load
        // Populate event selector dropdown
        if (eventSelectorDropdown && allEventsForDropdown) {
            eventSelectorDropdown.innerHTML = '';
            allEventsForDropdown.forEach(event => {
                const option = document.createElement('option');
                option.value = event.main_event_identifier || event.id; // Use main_event_identifier
                option.textContent = event.event_name || 'Unnamed Event';

                if (event.main_event_identifier === eventDetails.main_event_identifier) {
                    option.selected = true;
                }
                eventSelectorDropdown.appendChild(option);
            });

            eventSelectorDropdown.addEventListener('change', function() {
                const newEventIdentifier = this.value;
                if (newEventIdentifier) {
                    // Redirect to the reservation page with the new identifier as a GET parameter
                    window.location.href = `<?= base_url('DashboardController/reservation') ?>?main_event_identifier=${newEventIdentifier}`;
                }
            });
        }

        // Initial call to populate date and time dropdowns and update UI
        // This will also trigger updateEventDetailsAndHiddenInputs
        populateTimeSlotDropdown();
    });
</script>

</html>