<head>
    <meta charset="UTF-8">
  <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <link rel="stylesheet" href="<?= base_url('public/css/accountcontrol.css') ?>">
</head>
<body>
    <section id="useraccount-section">
        <section class="container-1">
            <div class="layer1-text">
                <div class="title-lbl">Account Control</div>
                <div class="stats-lbl">
                    <div class="activeacc-value"><?= esc($activeAccountsCount ?? 0) ?></div>
                    <div class="activeacc-lbl">Active Accounts</div>
                </div>
            </div>

            <div id="au-search-container">
                <input type="text" id="au-search" placeholder="Finding a user?">
            </div>

            <div id="calendar-reservations-container">
                <div id="layer-label">
                    <h5 id="ongoing-res-label">Attendee List</h5>
                    <div class="status-dropdown-wrapper">
                        <!-- <button class="status-tag" id="statusDropdownBtn">
                            <span id="selected-status">Active</span>
                            <svg class="dropdown-icon" width="12" height="12" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7L10 12L15 7" stroke="#333" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </button>
                        <ul class="status-options" id="statusOptions">
                            <li data-status="Active">Active</li>
                            <li data-status="Blocked">Blocked</li>
                        </ul> -->
                    </div>
                </div>

                <div class="list-group" id="reservation-list-group">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <button type="button" class="list-group-item list-group-item-action user-list-item" data-username="<?= esc($user['username']) ?>">
                                <div id="reservation-list-content-p1">
                                    <div class="res-date-desc">
                                        <div class="layer-1">
                                            <span class="user-name"><?= esc($user['surname'] . ', ' . $user['first_name']) ?></span>
                                            <span class="user-type"><?= esc(ucfirst($user['attendee_type'])) ?></span>
                                        </div>
                                        <span class="user-email"><?= esc($user['email']) ?></span>
                                        <?php if (isset($user['additional_detail'])): ?>
                                            <span class="user-studid"><?= esc($user['additional_detail']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No users found.</p>
                    <?php endif; ?>
                </div>
            </div>
            </div>
        </section>
        <section class="container-2">
            <div class="status-list">
                <div class="reserve-status-slider">
                    <div class="reserve-status">
                        <div class="slider-indicator"></div>
                        <div class="status-btn attended selected">Attended</div>
                        <div class="status-btn upcoming">Upcoming</div>
                        <div class="status-btn missed">Missed</div>
                    </div>
                </div>
            </div>

            <div class="list-group" id="user-list-group">
                </div>
        </section>
        </section>
</body>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const userListItems = document.querySelectorAll('.user-list-item');
    const userListGroup = document.getElementById('user-list-group'); // This is CONTAINER 2
    const statusBtns = document.querySelectorAll('.status-btn');
    const slider = document.querySelector('.slider-indicator');

    let currentReservations = []; // Store reservations for the currently selected user

    // Function to render reservations based on filter
    function renderReservations(reservationsToRender, filterStatus) {
        userListGroup.innerHTML = ''; // Clear existing list

        // Filter the reservations based on the selected status
        const filteredReservations = reservationsToRender.filter(reservation => {
            // Normalize the reservation status for comparison if needed, or map it.
            // Assuming reservation.status comes as 'Reserved', 'Attended', 'Missed' (capitalized from ucfirst)
            if (filterStatus === 'Upcoming' && reservation.status === 'Reserved') {
                return true; // Map 'Reserved' from API to 'Upcoming' filter
            }
            return reservation.status === filterStatus;
        });

        if (filteredReservations.length > 0) {
            filteredReservations.forEach(reservation => {
                const listItem = document.createElement('button');
                listItem.type = 'button';
                listItem.classList.add('list-group-item', 'list-group-item-action');

                // Determine CSS class for status badge
                let statusClass = '';
                if (reservation.status === 'Attended') {
                    statusClass = 'status-attended';
                } else if (reservation.status === 'Reserved' || reservation.status === 'Upcoming') { // Treat 'Reserved' as upcoming for display
                    statusClass = 'status-upcoming';
                } else if (reservation.status === 'Missed') {
                    statusClass = 'status-missed';
                }

                listItem.innerHTML = `
                    <div class="user-date-desc">
                        <div class="layer-1">
                            <span class="user-type">Attendee</span>
                            <span class="user-name">${reservation.attendee_name || 'N/A'}</span>
                        </div>
                        <div class="layer-2">
                            <span class="event-name">${reservation.event_name}</span>
                            <div class="layer-2-1">
                                <span class="user-lbl">Event at</span>
                                <span class="user-venue">${reservation.event_venue}</span>
                            </div>
                        </div>
                        <div class="layer-3">
                            <div class="seat">
                                <span class="seatnum-lbl">Seat Number</span>
                                <span class="seat-num">${reservation.seat_num}</span>
                            </div>
                            <div class="time">
                                <span class="restime-lbl">Reserved Time</span>
                                <span class="restime-val">${reservation.reservation_time}</span>
                            </div>
                            <div class="date">
                                <span class="resdate-lbl">Reservation Date</span>
                                <span class="resdate-val">${reservation.reservation_date}</span>
                            </div>
                        </div>
                        <div class="status-badge ${statusClass}">${reservation.status}</div>
                    </div>
                `;
                userListGroup.appendChild(listItem);
            });
        } else {
            // Adjust the message for upcoming specifically, as 'Reserved' might not be recognized
            const displayFilterStatus = (filterStatus === 'Upcoming') ? 'upcoming/reserved' : filterStatus.toLowerCase();
            userListGroup.innerHTML = `<p style="padding: 15px;">No ${displayFilterStatus} reservations found for this user.</p>`;
        }
    }


    userListItems.forEach(item => {
        item.addEventListener('click', async () => {
            const username = item.dataset.username;

            // Remove 'selected' class from previously selected user and add to current
            userListItems.forEach(li => li.classList.remove('selected'));
            item.classList.add('selected');

            // Clear existing content before fetching new data
            userListGroup.innerHTML = '';

            try {
                const response = await fetch(`<?= base_url('admin/get-user-reservations-and-details') ?>?username=${username}`);
                const data = await response.json(); // This line parses the JSON.

                if (data.status === 'success') {
                    // Store all fetched reservations and attach attendee name for display
                    currentReservations = data.reservations.map(res => ({
                        ...res,
                        attendee_name: data.attendee_details.name
                    }));

                    // Get the currently active status from the slider buttons (e.g., "Attended", "Upcoming", "Missed")
                    const selectedStatusBtn = document.querySelector('.status-btn.selected');
                    const activeFilterStatus = selectedStatusBtn ? selectedStatusBtn.textContent.trim() : 'Attended'; // Default to 'Attended'

                    // Render reservations with the active filter
                    renderReservations(currentReservations, activeFilterStatus);

                } else {
                    userListGroup.innerHTML = `<p style="padding: 15px; color: red;">Error: ${data.message || 'An unknown error occurred.'}</p>`;
                }
            } catch (error) {
                console.error('Error fetching user reservations:', error);
                userListGroup.innerHTML = `<p style="padding: 15px; color: red;">Failed to load reservations. Please try again. (${error.message})</p>`;
            }
        });
    });

    // Event listeners for the status filter buttons (Attended, Upcoming, Missed)
    statusBtns.forEach((btn, index) => {
        btn.addEventListener('click', () => {
            // Update slider visual indicator
            slider.style.transform = `translateX(${index * 100}%)`;

            // Update selected class for the buttons
            statusBtns.forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');

            // Get the text content of the clicked button (e.g., "Attended", "Upcoming")
            const filterStatus = btn.textContent.trim();

            // Render reservations based on the new filter, using the stored currentReservations
            renderReservations(currentReservations, filterStatus);
        });
    });

    // Initialize: Simulate a click on the first user to load their data on page load
    // Then, simulate a click on the default 'Attended' status button to apply the initial filter.
    if (userListItems.length > 0) {
        userListItems[0].click(); // Simulate a click on the first user in the left panel
        document.querySelector('.status-btn.attended').click(); // Simulate a click on the 'Attended' tab to show default filtered list
    }

    // Existing dropdown for Active/Blocked status (keep as is)
    const btn = document.getElementById('statusDropdownBtn');
    const options = document.getElementById('statusOptions');
    const selected = document.getElementById('selected-status');
    const statusColors = {
        Blocked: "#FBD8D8",
        Active: "#F2EC26",
    };
    const initStatus = selected.textContent.trim();
    btn.style.backgroundColor = statusColors[initStatus] || "#F2EC26";
    btn.style.color = initStatus === "Blocked" ? "#E82525" : "#020047";

    btn.addEventListener('click', () => {
        options.style.display = options.style.display === 'block' ? 'none' : 'block';
        btn.classList.toggle('active');
    });

    document.querySelectorAll('.status-options li').forEach(option => {
        option.addEventListener('click', () => {
            const status = option.dataset.status;
            selected.textContent = status;
            options.style.display = 'none';
            btn.classList.remove('active');

            // Update background color and text color for the dropdown button
            btn.style.backgroundColor = statusColors[status] || "#F2EC26";
            btn.style.color = status === "Blocked" ? "#E82525" : "#020047";
        });
    });
});
</script>