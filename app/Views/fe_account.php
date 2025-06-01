<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <link rel="stylesheet" href="<?= base_url('public/css/account.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/qrious@4.0.2/dist/qrious.min.js"></script>
</head>

<body>
    <?= $this->extend("layout/base") ?>
    <?= $this->section("content") ?>

    <section id="main-container">
        <section id="inner-container1">
            <div class="user-info-container">
                <div class="profile-picture-wrapper">
                    <img id="profile-pic" src="<?= base_url('public/css/images/default-profile.svg') ?>">
                    <div class="edit-icon-overlay">
                        <label for="upload-profile">
                            <i class="fas fa-camera"></i>
                        </label>
                        <input type="file" id="upload-profile" accept="image/*" style="display:none;">
                    </div>
                </div>

                <div class="user-details">
                    <div class="name">
                        <h5 id="fname"><?= esc($userDetails['first_name'] ?? 'N/A') ?></h5>
                        <h5 id="surname"><?= esc($userDetails['surname'] ?? 'N/A') ?></h5>
                    </div>
                    <div class="email"><?= esc($userDetails['email'] ?? 'N/A') ?></div>
                    <div class="acc-status">
                        <div class="active-stat">
                            <?= esc($accountStatusDisplay) ?>
                            <?php if (isset($userDetails['attendee_type'])): ?>
                                <?php if ($userDetails['attendee_type'] === 'student' && isset($attendeeSpecificDetail['college_department'])): ?>
                                    (<?= esc($attendeeSpecificDetail['college_department']) ?>)
                                <?php elseif ($userDetails['attendee_type'] === 'alumni' && isset($attendeeSpecificDetail['college_department'])): ?>
                                    (<?= esc($attendeeSpecificDetail['college_department']) ?>)
                                <?php elseif ($userDetails['attendee_type'] === 'visitor' && isset($attendeeSpecificDetail['contact_person'])): ?>
                                    (<?= esc($attendeeSpecificDetail['contact_person']) ?>)
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="reserve-status-slider">
                <div class="reserve-status">
                    <div class="status-btn attended selected" data-status="attended">Attended</div>
                    <div class="status-btn upcoming" data-status="upcoming">Upcoming</div>
                    <div class="status-btn missed" data-status="missed">Missed</div>
                    <div class="slider-indicator"></div>
                </div>
            </div>
            <div id="calendar-reservations-container">
                <div id="accordion-label">
                    <h5 id="ongoing-res-label">Reservations</h5>
                    <div id="sort">
                        <select name="sort-type" id="dropdown-reservation-type" aria-label="Sort events by">
                            <option value="alphabetical" class="form-control form-control-lg" id="dropdown-res-item">A -
                                Z</option>
                            <option value="newest" class="form-control form-control-lg" id="dropdown-res-item">Newest -
                                Oldest</option>
                        </select>
                    </div>
                </div>

                <div class="list-group" id="reservation-list-group">
                    <?php if (!empty($userReservations)): ?>
                        <?php foreach ($userReservations as $reservation): ?>
                            <?php
                            // Prepare data for displaying in "Reservation Details" section
                            $displayEventDate = date('F j, Y', strtotime($reservation['event_date']));
                            $displayStartTime = date('g:i A', strtotime($reservation['start_time']));
                            $displayEndTime = date('g:i A', strtotime($reservation['end_time']));

                            // Prepare QR data
                            $qrData = [
                                'reservationCode' => $reservation['reservation_id'],
                                'event_id' => $reservation['evnt_id'],
                                'event_name' => $reservation['event_name'],
                                'seat_id' => $reservation['seat_num'],
                                'username' => $reservation['username'],
                                'date' => $reservation['event_date'],
                                'time' => $reservation['start_time'] . '-' . $reservation['end_time'],
                            ];
                            ?>
                            <button type="button" class="list-group-item list-group-item-action reservation-item"
                                data-status="<?= esc(strtolower($reservation['display_status'])) ?>"
                                data-event-name="<?= esc($reservation['event_name']) ?>"
                                data-venue-type="<?= esc($reservation['venue_type']) ?>"
                                data-event-facilitator="<?= esc($reservation['event_facilitator']) ?>"
                                data-event-desc="<?= esc($reservation['event_desc']) ?>"
                                data-event-date="<?= esc($reservation['event_date']) ?>"
                                data-start-time="<?= esc($reservation['start_time']) ?>"
                                data-end-time="<?= esc($reservation['end_time']) ?>"
                                data-qr-data='<?= json_encode($qrData) ?>'>
                                <div id="reservation-list-content-p1">
                                    <div class="res-date-desc">
                                        <span class="res-date"><?= $displayEventDate ?></span>
                                        <span class="res-time"><?= $displayStartTime ?> to <?= $displayEndTime ?></span>
                                        <span class="res-status"><?= esc(strtoupper($reservation['display_status'])) ?></span>
                                    </div>
                                    <h5 id="res-event-desc"><?= esc($reservation['event_name']) ?></h5>
                                </div>
                                <div id="reservation-list-content-p2">
                                    <h5 id="res-venue-lbl">Venue at</h5>
                                    <h5 id="res-venue-desc"><?= esc($reservation['venue_type']) ?></h5>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-reservations">No reservations found.</p>
                    <?php endif; ?>
                </div>
                <button id="logout-btn">Logout</button>
            </div>
            </div>
        </section>
        <section id="inner-container2">
            <div class="container-fluid" id="figures-container">
                <h3 id="lbl-keyfacts">Quick Figures</h3>
                <div class="container-fluid h-custom" id="facts-container">
                    <div class="block" id="attendees-container">
                        <h3 id="count-attendees"><?= esc($attendedCount) ?></h3>
                        <h3 id="lbl-attendees">Attended Events</h3>
                    </div>
                    <div class="block" id="events-container">
                        <h3 id="count-events"><?= esc($missedCount) ?></h3>
                        <h3 id="lbl-events">Missed Events</h3>
                    </div>
                    <div class="block" id="venues-container">
                        <h3 id="count-venues"><?= esc($upcomingCount) ?></h3>
                        <h3 id="lbl-venues">Upcoming Events</h3>
                    </div>
                </div>
            </div>

            <div class="reservation-details">
                <div class="detail-header">Reservation Details</div>

                <div class="reservation-subdetails">
                    <div class="reservation-details-1">
                        <div class="event-facilitator">Event by <span id="college-name"><?= esc($initialReservationDetails['event_facilitator']) ?></span></div>
                        <div class="event-header"><?= esc($initialReservationDetails['event_name']) ?></div>
                        <div class="event-venue"><?= esc($initialReservationDetails['venue_type']) ?></div>
                    </div>
                    <div class="reservation-details-2">
                        <canvas id="qr-code-canvas"></canvas>
                    </div>
                </div>

                <div class="event-description"><?= esc($initialReservationDetails['event_desc']) ?></div>
                <div class="second-reservation-layer">
                    <div class="date-block">
                        <div class="date-lbl">DATE</div>
                        <div class="date-desc"><?= esc($initialReservationDetails['event_date']) ?></div>
                    </div>
                    <div class="time-block">
                        <div class="time-lbl">TIME</div>
                        <div class="time-desc"><?= esc($initialReservationDetails['start_time']) ?> - <?= esc($initialReservationDetails['end_time']) ?></div>
                    </div>
                    <div class="price-block">
                        <div class="price-lbl">PRICE</div>
                        <div class="price-desc">Free Admission</div>
                    </div>
                </div>
            </div>
        </section>
    </section>
    <script>
        // Function to format time
        function formatTime(timeString) {
            const [hours, minutes, seconds] = timeString.split(':');
            const date = new Date();
            date.setHours(hours);
            date.setMinutes(minutes);
            date.setSeconds(seconds);
            return date.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: 'numeric',
                hour12: true
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            const statusBtns = document.querySelectorAll('.status-btn');
            const slider = document.querySelector('.slider-indicator');
            const reservationItems = document.querySelectorAll('.reservation-item');

            // Elements for reservation details display
            const detailEventFacilitator = document.querySelector('.reservation-details-1 .event-facilitator #college-name');
            const detailEventHeader = document.querySelector('.reservation-details-1 .event-header');
            const detailEventVenue = document.querySelector('.reservation-details-1 .event-venue');
            const detailEventDescription = document.querySelector('.event-description');
            const detailDate = document.querySelector('.date-block .date-desc');
            const detailTime = document.querySelector('.time-block .time-desc');
            const qrCodeCanvas = document.getElementById('qr-code-canvas');

            let qr = new QRious({
                element: qrCodeCanvas,
                size: 150, // Adjust size as needed
                value: '<?= esc($initialReservationDetails['qrData'], 'js') ?>' // Initialize QR with initial data
            });

            // Function to filter reservations based on status
            function filterReservations(status) {
                let firstVisibleReservation = null;
                reservationItems.forEach(item => {
                    if (status === 'all' || item.dataset.status === status) {
                        item.style.display = 'flex'; // Or 'block', depending on your CSS
                        if (!firstVisibleReservation) {
                            firstVisibleReservation = item;
                        }
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Automatically display details of the first visible reservation
                if (firstVisibleReservation) {
                    displayReservationDetails(firstVisibleReservation);
                    firstVisibleReservation.classList.add('active-res'); // Highlight the selected reservation
                } else {
                    // Clear details if no reservations are found for the selected status
                    clearReservationDetails();
                }
            }

            // Function to display reservation details
            function displayReservationDetails(item) {
                // Remove active class from previously selected item
                document.querySelectorAll('.reservation-item').forEach(btn => btn.classList.remove('active-res'));
                // Add active class to the currently selected item
                item.classList.add('active-res');

                const eventName = item.dataset.eventName;
                const venueType = item.dataset.venueType;
                const eventFacilitator = item.dataset.eventFacilitator;
                const eventDesc = item.dataset.eventDesc;
                const eventDate = item.dataset.eventDate;
                const startTime = item.dataset.startTime;
                const endTime = item.dataset.endTime;
                const qrData = JSON.parse(item.dataset.qrData);

                detailEventFacilitator.textContent = eventFacilitator;
                detailEventHeader.textContent = eventName;
                detailEventVenue.textContent = venueType;
                detailEventDescription.textContent = eventDesc;
                detailDate.textContent = new Date(eventDate + 'T00:00:00').toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                detailTime.textContent = `${formatTime(startTime)} to ${formatTime(endTime)}`;

                // Generate QR code
                qr.value = JSON.stringify(qrData);
            }

            // Function to clear reservation details
            function clearReservationDetails() {
                detailEventFacilitator.textContent = 'N/A';
                detailEventHeader.textContent = 'No reservation selected';
                detailEventVenue.textContent = 'N/A';
                detailEventDescription.textContent = 'Select a reservation to view its details.';
                detailDate.textContent = 'N/A';
                detailTime.textContent = 'N/A';
                qr.value = 'No reservation selected'; // Clear QR code
            }

            statusBtns.forEach((btn, index) => {
                btn.addEventListener('click', () => {
                    // Move slider
                    slider.style.transform = `translateX(${index * 100}%)`;

                    // Update selected class
                    statusBtns.forEach(b => b.classList.remove('selected'));
                    btn.classList.add('selected');

                    // Filter reservations
                    filterReservations(btn.dataset.status);
                });
            });

            // Add click listener to each reservation item
            reservationItems.forEach(item => {
                item.addEventListener('click', () => {
                    displayReservationDetails(item);
                });
            });

            // Set initial filter to 'attended' when page loads
            // This also calls displayReservationDetails for the first item
            filterReservations('attended');
            // Position slider for 'attended' initially
            const initialSelectedBtn = document.querySelector('.status-btn.selected');
            if (initialSelectedBtn) {
                const initialIndex = Array.from(statusBtns).indexOf(initialSelectedBtn);
                slider.style.transform = `translateX(${initialIndex * 100}%)`;
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const profilePic = document.getElementById('profile-pic');
            const uploadProfile = document.getElementById('upload-profile');

            uploadProfile.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        profilePic.src = e.target.result; // Display temporarily

                        // Now, send the image to the server for permanent storage
                        const formData = new FormData();
                        formData.append('profile_image', file); // 'profile_image' is the field name your server expects

                        fetch('<?= base_url('your_upload_endpoint') ?>', { // Replace with your actual server endpoint
                                method: 'POST',
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    // Optionally update the image source with the server's response
                                    if (data.new_image_url) {
                                        profilePic.src = data.new_image_url;
                                    }
                                    alert('Profile picture updated successfully!');
                                } else {
                                    alert('Error updating profile picture.');
                                }
                            })
                            .catch(error => {
                                console.error('Error uploading image:', error);
                                alert('Error uploading image.');
                            });
                    }
                    reader.readAsDataURL(file); // Read for temporary display
                }
            });
        });

        const logOutButton = document.getElementById('logout-btn');
        document.getElementById('logout-btn').addEventListener('click', function() {
            window.location.href = "<?= site_url('AccountController/login') ?>";
        })
    </script>
    <?= $this->endSection() ?>
    <?= $this->include("partials/footer"); ?>

</body>

</html>