<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?= base_url('public/css/venue.css') ?>">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Add these styles to your venue.css or directly in this <style> block */
        /* These classes will be applied by JavaScript to override default colors */
        .seat.missed-status-seat label {
            background-color: #ff6347 !important;
            /* Tomato color for missed seats */
            color: white !important;
        }

        .seat.attended-status-seat label {
            background-color: #198754 !important;
            /* Example: Green for attended, similar to success */
            color: white !important;
        }

        .seat.reserved-status-seat label {
            background-color: #23ABE6 !important;
            /* Original blue for 'reserved' status */
            color: #666 !important;
        }

        /* Ensure selected state still works on top */
        /* This targets the label of the *checked* radio button */
        .seat input[type="radio"]:checked+label {
            background-color: #F2EC26 !important;
            /* Keep yellow for selected */
            color: #020047 !important;
            border-color: #F2EC26 !important;
        }

        /* Adjust missed legend color to match missed */
        #missed-color {
            background-color: #ff6347 !important;
            /* Match missed color */
        }

        /* Cleanly re-typed CSS rules that had syntax errors previously */
        .seat input[type="radio"]:disabled+label {
            background-color: #23ABE6;
            cursor: not-allowed;
            color: #666;
        }

        .seat input[type="radio"]:disabled+label:hover {
            cursor: not-allowed;
            transform: translateY(0px);
            box-shadow: none;
        }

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
    <?= $this->extend("layout/adminbase") ?>
    <?= $this->section("content") ?>

    <section class="container-fluid" id="eventvenue-section">
        <?php if (!empty($event)): ?>
            <section id="event-details">
                <div id="details-static-container">
                    <h3 id="event-status-tag" class="status-<?= esc($event['overall_status'] ?? 'N/A') ?>">
                        <?= esc(ucfirst($event['overall_status'] ?? 'N/A')) ?> Event
                    </h3>
                    <h5 id="event-faci">Facilitated By <span id="faci"><?= esc($event['event_facilitator'] ?? 'N/A') ?></span></h5>
                    <h5 id="event-name"><?= esc($event['event_name'] ?? 'N/A') ?></h5>
                    <h4 id="venue-name"><?= esc($event['venue_type'] ?? 'N/A') ?></h4>
                    <p id="event-desc"><?= esc($event['event_desc'] ?? 'No description provided.') ?></p>
                </div>
                <div id="event-secdetails">
                    <div id="date-container">
                        <h5 id="date-label">DATE</h5>
                        <h5 id="date-desc">
                            <?php
                            if (!empty($event['event_date'])) {
                                echo esc(date('F j, Y', strtotime($event['event_date'])));
                            } else {
                                echo 'N/A';
                            }
                            ?>
                        </h5>
                    </div>
                    <div id="time-container">
                        <h5 id="time-label">TIME</h5>
                        <h5 id="time-start-desc"><?= esc(date('g:i A', strtotime($event['start_time'] ?? 'N/A'))) ?></h5>
                        <h5 id="time-end-desc"><?= esc(date('g:i A', strtotime($event['end_time'] ?? 'N/A'))) ?></h5>
                    </div>
                    <div id="price-container">
                        <h5 id="price-label">PRICE</h5>
                        <h5 id="price-desc">FREE</h5>
                    </div>
                    <div id="regstat-container">
                        <h5 id="price-label">REGISTRATION STATUS</h5>
                        <div id="price-desc">
                            <div class="status-dropdown-wrapper" style="position: relative; display: inline-block;">
                                <button class="status-tag" id="statusDropdownBtn">
                                    <span id="selected-status"><?= esc($event['registration_status'] ?? 'Closed') ?></span>
                                    <svg class="dropdown-icon" width="12" height="12" viewBox="0 0 20 20" fill="none">
                                        <path d="M5 7L10 12L15 7" stroke="#333" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                </button>
                                <ul class="status-options" id="statusOptions">
                                    <li data-status="Closed">Closed</li>
                                    <li data-status="Open">Open</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="attendee-header1">ATTENDEE DETAILS</div>
                <div id="attendee-details-container">
                    <div id="attendee-container1">
                        <div id="attendee-container1-label">ATTENDEE NAME</div>
                        <div id="attendee-container1-name">N/A</div>
                    </div>
                    <div id="attendee-container2">
                        <div id="attendee-container2-label">STUDENT NUMBER / COLLEGE / CONTACT</div>
                        <div id="attendee-container2-name">N/A</div>
                    </div>
                    <div id="attendee-container3">
                        <div id="attendee-header2">BOOKED RESERVATION</div>
                        <div id="attendee-inner-container3">
                            <div id="attendee-container3-date">
                                <div id="attendee-container3-label-date">DATE</div>
                                <div id="attendee-container3-date-val">N/A</div>
                            </div>
                            <div id="attendee-container3-time">
                                <div id="attendee-container3-label-time">TIME</div>
                                <div id="attendee-container3-time-val">N/A</div>
                            </div>
                            <div id="attendee-container3-status">
                                <div id="attendee-container3-label-status">STATUS</div>
                                <div id="attendee-container3-status-val">N/A</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="seats-details">
                <div id="reservation-chart-container">
                    <div id="seat-layout-container">
                        <div id="seats">
                            <h4 id="stage-label">FRONT STAGE</h4>
                            <?= $this->include("partials/seatchart"); ?>
                            <h4 id="stage-label">TECHNICAL BOOTH</h4>

                            <div id="legend-chart">
                                <div class="legend-chart-item">
                                    <div class="color-dot" id="attended-color"></div>
                                    <h6 class="legend-label">Attended</h6>
                                </div>
                                <div class="legend-chart-item">
                                    <div class="color-dot" id="selected-color"></div>
                                    <h6 class="legend-label">Selected</h6>
                                </div>
                                <div class="legend-chart-item">
                                    <div class="color-dot" id="missed-color"></div>
                                    <h6 class="legend-label">Missed</h6>
                                </div>
                            </div>

                            <div id="seat-details-container">
                                <div id="reserved-number-details">
                                    <h3 id="reserved-number-detail-label">RESERVED SEATS</h3>
                                    <h3 id="reserved-number-desc"><?= esc($event['reserved_seats_count'] ?? 0) ?></h3>
                                </div>
                                <div id="seat-number-details">
                                    <h3 id="seat-number-detail-label">SELECTED SEAT</h3>
                                    <h3 id="seat-number-desc">C3</h3>
                                </div>
                                <div id="available-number-details">
                                    <h3 id="available-number-detail-label">AVAILABLE SEATS</h3>
                                    <h3 id="available-number-desc"><?= esc($event['seats'] ?? 'N/A') ?></h3>
                                </div>
                            </div>
                        </div>

                        <div id="btn-process-container">
                            <button id="btn-edit">Edit</button>
                            <button id="btn-delete">Delete</button>
                        </div>
                    </div>
                </div>
            </section>
        <?php else: ?>
            <p>No event details available. Please select an event from the dashboard.</p>
        <?php endif; ?>
    </section>
    <?= $this->endSection() ?>
</body>
<?= $this->include("partials/footer"); ?>

<script>
    // Moved these declarations to the top of the script block for better scope management
    const btn = document.getElementById('statusDropdownBtn');
    const options = document.getElementById('statusOptions');
    const selected = document.getElementById('selected-status');
    const statusColors = {
        Closed: "#FBD8D8",
        Open: "#F2EC26",
    };
    // Fetch event ID and CSRF tokens for AJAX call
    const eventId = "<?= esc($event['id'] ?? '') ?>";
    const csrfToken = "<?= csrf_hash() ?>";
    const csrfName = "<?= csrf_token() ?>";

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize the display based on the PHP-rendered value
        const initStatus = selected.textContent.trim();
        applyStatusStyles(initStatus); //

        btn.addEventListener('click', () => {
            options.style.display = options.style.display === 'block' ? 'none' : 'block';
            btn.classList.toggle('open');
        });

        document.querySelectorAll('.status-options li').forEach(option => {
            option.addEventListener('click', async () => {
                const newStatus = option.dataset.status;
                selected.textContent = newStatus;
                options.style.display = 'none';
                btn.classList.remove('open');

                applyStatusStyles(newStatus); //

                // Send AJAX request to update status in the database
                try {
                    const formData = new FormData();
                    formData.append('event_id', eventId);
                    formData.append('status', newStatus);
                    formData.append(csrfName, csrfToken);

                    const response = await fetch('<?= base_url('AdminController/updateEventRegistrationStatus') ?>', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();

                    if (data.status === 'success') {
                        alert('Registration status updated successfully!');
                    } else {
                        alert('Failed to update registration status: ' + data.message);
                        selected.textContent = initStatus;
                        applyStatusStyles(initStatus); //
                    }
                } catch (error) {
                    console.error('Error updating registration status:', error);
                    alert('An error occurred while updating registration status.');
                    selected.textContent = initStatus;
                    applyStatusStyles(initStatus); //
                }
            });
        });

        // Helper function to apply styles based on status
        function applyStatusStyles(status) {
            btn.style.backgroundColor = statusColors[status] || "#F2EC26";
            btn.style.color = status === "Closed" ? "#E82525" : "#020047";
        }


        // Close dropdown if clicked outside
        document.addEventListener('click', (e) => {
            if (!btn.contains(e.target) && !options.contains(e.target)) {
                options.style.display = 'none';
                btn.classList.remove('open');
            }
        });

        document.getElementById('btn-edit').addEventListener('click', function() {
            const mainEventIdentifier = "<?= esc($event['main_event_identifier'] ?? '') ?>";
            if (mainEventIdentifier) {
                window.location.href = `<?= base_url('AdminController/viewCreate') ?>?main_event_identifier=${mainEventIdentifier}`;
            } else {
                alert('Cannot edit: Event identifier not found.');
            }
        });

        document.getElementById('btn-delete').addEventListener('click', function() {
            const mainEventIdentifier = "<?= esc($event['main_event_identifier'] ?? '') ?>";
            if (mainEventIdentifier) {
                if (confirm('Are you sure you want to delete this event and all its associated schedules? This action cannot be undone.')) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `<?= base_url('AdminController/deleteEvent/') ?>${mainEventIdentifier}`;
                    form.style.display = 'none';

                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '<?= csrf_token() ?>';
                    csrfInput.value = '<?= csrf_hash() ?>';
                    form.appendChild(csrfInput);

                    document.body.appendChild(form);
                    form.submit();
                }
            } else {
                alert('Cannot delete: Event identifier not found.');
            }
        });

        // --- New JavaScript for fetching attendee details ---
        const seats = document.querySelectorAll('.seat input[type="radio"]');
        const reservedSeatsStatusMap = <?= json_encode($event['reserved_seats_status_map'] ?? []) ?>;

        const attendeeNameElem = document.getElementById('attendee-container1-name');
        const attendeeSecondDetailElem = document.getElementById('attendee-container2-name');
        const attendeeSecondLabelElem = document.getElementById('attendee-container2-label');
        const bookedDateElem = document.getElementById('attendee-container3-date-val');
        const bookedTimeElem = document.getElementById('attendee-container3-time-val');
        const bookedStatusElem = document.getElementById('attendee-container3-status-val');
        const selectedSeatDesc = document.getElementById('seat-number-desc');


        function clearAttendeeDetails() {
            attendeeNameElem.textContent = 'N/A';
            attendeeSecondLabelElem.textContent = 'STUDENT NUMBER / COLLEGE / CONTACT';
            attendeeSecondDetailElem.textContent = 'N/A';
            bookedDateElem.textContent = 'N/A';
            bookedTimeElem.textContent = 'N/A';
            bookedStatusElem.textContent = 'N/A';
        }

        async function fetchAttendeeDetails(seatID, eventID) {
            clearAttendeeDetails();

            if (!seatID || !eventID) {
                console.warn("Missing seat ID or event ID for fetching details.");
                return;
            }

            const currentSeatDiv = document.querySelector(`.seat[data-seat-id="${seatID}"]`);

            try {
                const response = await fetch(`<?= base_url('AdminController/getAttendeeDetails') ?>?event_id=${eventID}&seat_num=${seatID}`);
                const data = await response.json();

                if (data.status === 'success') {
                    const details = data.attendee_details;
                    const booked = data.booked_reservation_details;

                    attendeeNameElem.textContent = details.name;
                    bookedDateElem.textContent = booked.date;
                    bookedTimeElem.textContent = booked.time;
                    bookedStatusElem.textContent = booked.status;
                    selectedSeatDesc.textContent = seatID;

                    if (currentSeatDiv) {
                        currentSeatDiv.classList.remove('missed-status-seat', 'attended-status-seat', 'reserved-status-seat');

                        const reservationStatus = booked.status.toLowerCase();
                        if (reservationStatus === 'missed') {
                            currentSeatDiv.classList.add('missed-status-seat');
                        } else if (reservationStatus === 'attended') {
                            currentSeatDiv.classList.add('attended-status-seat');
                        } else if (reservationStatus === 'reserved') {
                            currentSeatDiv.classList.add('reserved-status-seat');
                        }
                    }

                    switch (data.attendee_type) {
                        case 'student':
                            attendeeSecondLabelElem.textContent = 'COLLEGE / DEPARTMENT';
                            attendeeSecondDetailElem.textContent = details.student_number_or_college_department;
                            break;
                        case 'alumni':
                            attendeeSecondLabelElem.textContent = 'COLLEGE / DEPARTMENT';
                            attendeeSecondDetailElem.textContent = details.college_department;
                            break;
                        case 'visitor':
                            attendeeSecondLabelElem.textContent = 'CONTACT PERSON';
                            attendeeSecondDetailElem.textContent = details.contact_person;
                            break;
                        default:
                            attendeeSecondLabelElem.textContent = 'ATTENDEE TYPE';
                            attendeeSecondDetailElem.textContent = data.attendee_type.toUpperCase();
                            break;
                    }

                } else if (data.status === 'not_reserved') {
                    console.log(data.message);
                    if (currentSeatDiv) {
                        currentSeatDiv.classList.remove('missed-status-seat', 'attended-status-seat', 'reserved-status-seat');
                    }
                    clearAttendeeDetails();
                    selectedSeatDesc.textContent = seatID;
                } else {
                    console.error("Error fetching attendee details:", data.message);
                    alert("Error fetching attendee details: " + data.message);
                    clearAttendeeDetails();
                    selectedSeatDesc.textContent = seatID;
                }
            } catch (error) {
                console.error("Network or parsing error:", error);
                alert("An error occurred while fetching attendee details.");
                clearAttendeeDetails();
                selectedSeatDesc.textContent = seatID;
            }
        }

        document.querySelectorAll('.seat').forEach(seatDiv => {
            const seatID = seatDiv.dataset.seatId;
            const reservationStatus = reservedSeatsStatusMap[seatID];

            seatDiv.classList.remove('is-reserved-initial');

            if (reservationStatus) {
                if (reservationStatus.toLowerCase() === 'missed') {
                    seatDiv.classList.add('missed-status-seat');
                } else if (reservationStatus.toLowerCase() === 'attended') {
                    seatDiv.classList.add('attended-status-seat');
                } else if (reservationStatus.toLowerCase() === 'reserved') {
                    seatDiv.classList.add('reserved-status-seat');
                }
            } else {
                seatDiv.classList.remove('missed-status-seat', 'attended-status-seat', 'reserved-status-seat');
            }
        });


        seats.forEach(seatInput => {
            seatInput.addEventListener('change', function() {
                if (this.checked) {
                    const selectedSeatID = this.closest('.seat').dataset.seatId;
                    selectedSeatDesc.textContent = selectedSeatID;
                    fetchAttendeeDetails(selectedSeatID, eventId);
                }
            });
        });

        const initiallySelectedSeat = document.querySelector('.seat input[type="radio"]:checked');
        if (initiallySelectedSeat) {
            const initialSeatID = initiallySelectedSeat.closest('.seat').dataset.seatId;
            selectedSeatDesc.textContent = initialSeatID;
            fetchAttendeeDetails(initialSeatID, eventId);
        } else {
            clearAttendeeDetails();
            selectedSeatDesc.textContent = 'N/A';
        }
    });
</script>

</html>