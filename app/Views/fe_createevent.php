<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">

    <!-- Bootstrap CSS -->
    <script src="<?= base_url('public/js/animation.js') ?>"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap & jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('public/css/createevent.css') ?>">
</head>
<style>
    /* Style your calendar cells */
    #calendar-dates {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 5px;
    }

    .calendar-date {
        padding: 10px;
        text-align: center;
        cursor: pointer;
        border-radius: 50%;
    }

    .calendar-date:hover {
        background-color: #f2ec26;
        color: rgb(11, 27, 44);
    }

    .selected-date {
        background-color: #007bff;
        color: white;
    }

    .empty-date {
        cursor: default;
        background: transparent;
    }

    .calendar-date.selected-date {
        background-color: #f2ec26;
        color: rgb(11, 27, 44);
        border-radius: 50%;
    }
</style>

<body>
    <!-- Previous Button -->
    <button id="btn-prev" type="button">
        <i class="fas fa-arrow-left me-2"></i>
    </button>
    <div id="create-content-container">
        <!-- Progress Section -->
        <section id="create-progress-section">
            <div id="create-progress-container">
                <!-- ACCORDION TEMPLATE -->
                <div class="accordion accordion-flush" id="progress-container">
                    <!-- Progress Item 1 -->
                    <div class="progress-item1">
                        <h2 class="item-header">
                            <button class="accordion-button collapsed" href=#create-field-container-p1 type="button"
                                data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="true"
                                aria-controls="flush-collapseOne">
                                Basic Event Details
                            </button>
                        </h2>

                        <!-- Progress Item Body 1 -->
                        <div id="flush-collapseOne" class="accordion-collapse collapse show"
                            data-bs-parent="#progress-container">
                            <div class="item-body">
                                <h4 id="step-no">Step 1</h4>
                                <h2 id="step-head">Basic <span id="step-head-sec">Event Details</span></h2>
                                <p id="step-desc">Share basic details about the event you want to add.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Item 2 -->
                    <div class="progress-item2">
                        <h2 class="item-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseTwo" aria-expanded="false"
                                aria-controls="flush-collapseTwo">
                                Date and Venue
                            </button>
                        </h2>

                        <!-- Progress Item Body 2 -->
                        <div id="flush-collapseTwo" class="accordion-collapse collapse"
                            data-bs-parent="#progress-container">
                            <div class="item-body">
                                <h4 id="step-no">Step 2</h4>
                                <h2 id="step-head">Date and Venue <br><span id="step-head-sec-line">Details</span></h2>
                                <p id="step-desc">Share your target dates and venue for conducting the event.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Item 3 -->
                    <div class="progress-item3">
                        <h2 class="item-header">
                            <button class="accordion-button collapsed" href=#create-field-container-p3 type="button"
                                data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="true"
                                aria-controls="flush-collapseThree"> Additional Details
                            </button>
                        </h2>

                        <!-- Progress Item Body 3 -->
                        <div id="flush-collapseThree" class="accordion-collapse collapse show"
                            data-bs-parent="#progress-container">
                            <div class="item-body">
                                <h4 id="step-no">Step 3</h4>
                                <h2 id="step-head">Additional <span id="step-head-sec">Event Details</span></h2>
                                <p id="step-desc">Share additional details for each event.</p>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- END ACCORDION TEMPLATE -->
            </div>
        </section>

        <!-- Form Sections -->
        <section id="create-field-section">
            <form action="<?= isset($eventData) ? site_url('AdminController/confirmEvent') : site_url('AdminController/viewPreview') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <?php if (isset($eventData)): ?>
                    <input type="hidden" name="main_event_identifier" value="<?= esc($eventData['main_event_identifier']) ?>">
                    <input type="hidden" name="existing_event_poster" value="<?= esc($eventData['event_poster'] ?? '') ?>">
                <?php endif; ?>
                <div id="create-field-container-p1" name="create-field-container-p1" class="form-section active-section">
                    <h1 class="section-title">What’s your event all about?</h1>
                    <div class="form-content">
                        <div class="row-md-6">
                            <div data-mdb-input-init class="form-group" id="event-name-layer"> <input type="text" class="form-control form-control-lg" id="event-name" name="event_name" placeholder="Enter Event Name" value="<?= esc($eventData['event_name'] ?? '') ?>" required>
                                <label class="form-label" for="event-name">Event Name</label>
                            </div>

                            <div class="form-group">
                                <select class="form-control form-control-lg" id="event-type" name="event_type" required>
                                    <option value="">Select Event Type</option>
                                    <option value="Seminar" <?= (isset($eventData['event_type']) && $eventData['event_type'] == 'Seminar') ? 'selected' : '' ?>>Seminar</option>
                                    <option value="Competition" <?= (isset($eventData['event_type']) && $eventData['event_type'] == 'Competition') ? 'selected' : '' ?>>Competition</option>
                                    <option value="Workshop" <?= (isset($eventData['event_type']) && $eventData['event_type'] == 'Workshop') ? 'selected' : '' ?>>Workshop</option>
                                    <option value="Assembly" <?= (isset($eventData['event_type']) && $eventData['event_type'] == 'Assembly') ? 'selected' : '' ?>>Assembly</option>
                                    <option value="Others" <?= (isset($eventData['event_type']) && $eventData['event_type'] == 'Others') ? 'selected' : '' ?>>Others</option>
                                </select>
                                <label class="form-label" for="event-type">Event Type</label>
                            </div>
                        </div>

                        <div data-mdb-input-init class="form-group" id="event-desc-layer"> <input type="text" class="form-control form-control-lg" id="eventdesc-input" name="event_desc" placeholder="Enter Event Description" value="<?= esc($eventData['event_desc'] ?? '') ?>" required>
                            <label class="form-label" for="eventdesc-input">Event Description</label>
                        </div>

                        <div data-mdb-input-init class="form-group" id="college-layer">
                            <div class="form-group">
                                <select class="form-control form-control-lg" id="event-facilitator" name="event_facilitator" required>
                                    <option value="">Select College</option>
                                    <option value="CLAS" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'CLAS') ? 'selected' : '' ?>>College of Liberal Arts and Sciences (CLAS)</option>
                                    <option value="CHK" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'CHK') ? 'selected' : '' ?>>College of Human Kinetics (CHK)</option>
                                    <option value="CBFS" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'CBFS') ? 'selected' : '' ?>>College of Business and Financial Sciences (CBFS)</option>
                                    <option value="CCIS" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'CCIS') ? 'selected' : '' ?>>College of Computing and Information Sciences (CCIS)</option>
                                    <option value="CITE" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'CITE') ? 'selected' : '' ?>>College of Innovative Teacher Education (CITE)</option>
                                    <option value="CITE-HSU" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'CITE-HSU') ? 'selected' : '' ?>>College of Innovative Teacher Education - Higher School ng UMak(CITE-HSU)</option>
                                    <option value="CGPP" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'CGPP') ? 'selected' : '' ?>>College of Governance and Public Policy (CGPP)</option>
                                    <option value="CCSE" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'CCSE') ? 'selected' : '' ?>>College of Construction Sciences and Engineering (CCSE)</option>
                                    <option value="CET" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'CET') ? 'selected' : '' ?>>College of Engineering Technology (CET)</option>
                                    <option value="CTHM" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'CTHM') ? 'selected' : '' ?>>College of Tourism and Hospitality Management (CTHM)</option>
                                    <option value="CCAPS" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'CCAPS') ? 'selected' : '' ?>>College of Continuing, Advanced, and Professional Studies (CCAPS)</option>
                                    <option value="SOL" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'SOL') ? 'selected' : '' ?>>School of Law (SOL)</option>
                                    <option value="IAD" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'IAD') ? 'selected' : '' ?>>Institute of Arts and Design (IAD)</option>
                                    <option value="IOA" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'IOA') ? 'selected' : '' ?>>Institute of Accountancy (IOA)</option>
                                    <option value="IOP" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'IOP') ? 'selected' : '' ?>>Institute of Pharmacy (IOP)</option>
                                    <option value="ION" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'ION') ? 'selected' : '' ?>>Institute of Nursing (ION)</option>
                                    <option value="IIHS" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'IIHS') ? 'selected' : '' ?>>Institute of Imaging Health Sciences (IIHS)</option>
                                    <option value="ITEST" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'ITEST') ? 'selected' : '' ?>>Institute of Technical Education and Skills Training (ITEST)</option>
                                    <option value="ISDNB" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'ISDNB') ? 'selected' : '' ?>>Institute for Social Development and Nation Building (ISDNB)</option>
                                    <option value="IOPsy" <?= (isset($eventData['event_facilitator']) && $eventData['event_facilitator'] == 'IOPsy') ? 'selected' : '' ?>>Institute of Psychology (IOPsy)</option>
                                </select>
                                <label class="form-label" for="event-facilitator">Event Facilitator</label>
                            </div>
                        </div>

                        <div data-mdb-input-init class="form-group" id="posterfile-layer">
                            <input type="file" class="form-control form-control-lg" id="event-poster" name="event_poster" accept="image/jpeg, image/png"> 
                            <label for="event-poster" class="form-label">Upload Event Poster</label>
                            <div id="file-error" class="error-message"></div>
                            <?php if (isset($eventData['event_poster']) && $eventData['event_poster']): ?>
                                <p class="mt-2">Current Poster: <a href="<?= base_url($eventData['event_poster']) ?>" target="_blank">View Poster</a></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div id="create-field-container-p2" class="form-section">
                    <div class="form-content">
                        <h4 id="instructions-lbl">Select Event Dates</h4>
                        <div class="date-picker-container">
                            <div class="date-picker-header">
                                <div class="month-nav">
                                    <button type="button" id="prev-month"><i class="fas fa-chevron-left"></i></button>
                                    <div class="month-title" id="current-month"></div>
                                    <button type="button" id="next-month"><i class="fas fa-chevron-right"></i></button>
                                </div>
                            </div>

                            <div class="calendar-grid" id="day-headers">
                                <div class="day-header">Sun</div>
                                <div class="day-header">Mon</div>
                                <div class="day-header">Tue</div>
                                <div class="day-header">Wed</div>
                                <div class="day-header">Thu</div>
                                <div class="day-header">Fri</div>
                                <div class="day-header">Sat</div>
                            </div>

                            <div class="calendar-grid" id="calendar-dates"></div>

                            <div class="date-inputs">
                                <div class="date-input-group">
                                    <label for="start-date">Start Date</label>
                                    <input type="text" class="date-input" id="start-date" name="start_date" readonly value="<?= esc($eventData['overall_start_date'] ?? '') ?>">
                                </div>
                                <div class="date-input-group">
                                    <label for="end-date">End Date</label>
                                    <input type="text" class="date-input" id="end-date" name="end_date" readonly value="<?= esc($eventData['overall_end_date'] ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <input type="number" class="form-control form-control-lg" id="duration-type" name="duration" readonly placeholder="Duration is auto-filled" value="<?= esc($eventData['duration_overall'] ?? '') ?>" required>
                            <label class="form-label" for="duration-type">Duration (days)</label>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="time" class="form-control form-control-lg" id="start-time" name="start_time"
                                        placeholder="Enter start time" value="<?= esc($eventData['start_time'] ?? '') ?>">
                                    <label class="form-label" for="start-time">Start Time</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="time" class="form-control form-control-lg" id="end-time" name="end_time"
                                        placeholder="Enter end time" value="<?= esc($eventData['end_time'] ?? '') ?>">
                                    <label class="form-label" for="end-time">End Time</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select class="form-control form-control-lg" id="venue-type" name="venue_type">
                                        <option value="">Select Venue</option>
                                        <option value="UMak Performance Arts Theater" <?= (isset($eventData['venue_type']) && $eventData['venue_type'] == 'UMak Performance Arts Theater') ? 'selected' : '' ?>>UMak Performance Arts Theater</option>
                                        <option value="UMak Auditorium" <?= (isset($eventData['venue_type']) && $eventData['venue_type'] == 'UMak Auditorium') ? 'selected' : '' ?>>UMak Auditorium</option>
                                        <option value="Others" <?= (isset($eventData['venue_type']) && $eventData['venue_type'] == 'Others') ? 'selected' : '' ?>>Others</option>
                                    </select>
                                    <label class="form-label" for="venue">Venue</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="number" class="form-control form-control-lg" id="seats" name="seats"
                                        placeholder="Enter number of seats" value="<?= esc($eventData['seats'] ?? '') ?>" required>
                                    <label class="form-label" for="seats">Seat Capacity</label>
                                </div>
                            </div>
                        </div>
                        <div id="time-options-container">
                            <h5 id="header-time">Time Preference</h5>
                            <div class="time-options">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="time_option" id="same-time" value="same" <?= (isset($eventData['time_option']) && $eventData['time_option'] == 'same') || !isset($eventData) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="same-time">Same Time for All Days</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="time_option" id="custom-time" value="custom" <?= (isset($eventData['time_option']) && $eventData['time_option'] == 'custom') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="custom-time">Different Times for Each Day</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="create-field-container-p3" class="form-section">
                    <?php for ($i = 0; $i < 3; $i++): // Loop through potential 3 days ?>
                        <section id="day<?= $i + 1 ?>-form" style="display: none;">
                            <h4 id="instructions-lbl2-day<?= $i + 1 ?>">Day <span id="day-num-day<?= $i + 1 ?>"><?= $i + 1 ?></span></h4>
                            <div class="row-md-6">
                                <div class="form-content-day"> <div data-mdb-input-init class="form-group" id="event-date-day<?= $i + 1 ?>-container">
                                        <input type="text" class="form-control form-control-lg" id="event-date-day<?= $i + 1 ?>" name="event_date_day<?= $i + 1 ?>" readonly value="<?= esc($eventSlots[$i]['event_date'] ?? '') ?>">
                                        <label class="form-label" for="event-date-day<?= $i + 1 ?>">Event Date</label>
                                    </div>
                                    <div id="event-time-layer">
                                        <div data-mdb-input-init class="form-group" id="start-time-layer-day<?= $i + 1 ?>">
                                            <input type="time" class="form-control form-control-lg" id="start-time-day<?= $i + 1 ?>" name="start_time_day<?= $i + 1 ?>" value="<?= esc($eventSlots[$i]['start_time'] ?? '') ?>" required>
                                            <label class="form-label" for="start-time-day<?= $i + 1 ?>">Start Time</label>
                                        </div>
                                        <div data-mdb-input-init class="form-group" id="end-time-layer-day<?= $i + 1 ?>">
                                            <input type="time" class="form-control form-control-lg" id="end-time-day<?= $i + 1 ?>" name="end_time_day<?= $i + 1 ?>" value="<?= esc($eventSlots[$i]['end_time'] ?? '') ?>" required>
                                            <label class="form-label" for="end-time-day<?= $i + 1 ?>">End Time</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    <?php endfor; ?>
                </div>
                <div class="form-outline mb-3" id="submit-layer">
                    <button id="btn-submit" type="submit" class="btn-submit btn-lg">Submit</button>
                </div>
            </form>
        </section>
    </div>
    <script>
        // --- ALL JAVASCRIPT CODE GOES INSIDE THIS SINGLE DOMContentLoaded BLOCK ---
        document.addEventListener("DOMContentLoaded", function() {

            // GLOBAL (but now scoped to DOMContentLoaded) variable for selected dates
            let selectedDates = [];

            // venue type change listener
            document.getElementById("venue-type").addEventListener("change", function() {
                const venue = this.value;
                const seatsInput = document.getElementById("seats");

                if (venue === "UMak Performance Arts Theater" || venue === "UMak Auditorium") {
                    seatsInput.value = 36;
                    seatsInput.readOnly = true;
                } else {
                    seatsInput.value = "";
                    seatsInput.readOnly = false;
                }
            });

            // --- CALENDAR FUNCTIONS ---
            function renderCalendarDates(year, month) {
                const container = document.getElementById('calendar-dates');
                container.innerHTML = ''; // clear existing

                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const firstDayIndex = new Date(year, month, 1).getDay();

                for (let i = 0; i < firstDayIndex; i++) {
                    const blankCell = document.createElement('div');
                    blankCell.classList.add('calendar-date', 'empty-date');
                    container.appendChild(blankCell);
                }

                for (let day = 1; day <= daysInMonth; day++) {
                    const dateDiv = document.createElement('div');
                    dateDiv.classList.add('calendar-date');
                    const dateString = formatDateLocal(new Date(year, month, day));
                    dateDiv.setAttribute('data-date', dateString);
                    dateDiv.textContent = day;
                    container.appendChild(dateDiv);
                }
                attachCalendarListeners();
            }

            function attachCalendarListeners() {
                const dateCells = document.querySelectorAll('#calendar-dates .calendar-date:not(.empty-date)');
                dateCells.forEach(cell => {
                    cell.removeEventListener('click', onDateClick);
                    cell.addEventListener('click', onDateClick);
                });
            }

            function clearSelection() {
                selectedDates = [];
                document.querySelectorAll('.calendar-date.selected-date').forEach(el => el.classList.remove('selected-date'));
                document.getElementById('start-date').value = "";
                document.getElementById('end-date').value = "";
                document.getElementById('duration-type').value = "";
                // Ensure time inputs are also cleared and hidden when selection is cleared
                updateDayDates();
            }

            function highlightRange(start, end) {
                clearSelection(); // This also calls updateDayDates()

                const container = document.getElementById('calendar-dates');
                const allDateCells = container.querySelectorAll('.calendar-date:not(.empty-date)');

                let current = new Date(start);
                const endDate = new Date(end);

                while (current <= endDate) {
                    const dateStr = formatDateLocal(current);
                    const cell = Array.from(allDateCells).find(c => c.getAttribute('data-date') === dateStr);
                    if (cell) cell.classList.add('selected-date');
                    selectedDates.push(dateStr);
                    current.setDate(current.getDate() + 1);
                }

                document.getElementById('start-date').value = start;
                document.getElementById('end-date').value = end;
                document.getElementById('duration-type').value = selectedDates.length;

                // This call is crucial to update the time options and day forms
                updateDayDates();
            }

            function onDateClick(event) {
                const clickedDateStr = event.target.getAttribute('data-date');
                if (!clickedDateStr) return;

                const isAlreadySelected = selectedDates.includes(clickedDateStr);

                if (selectedDates.length === 1) {
                    const firstSelectedDateStr = selectedDates[0];
                    if (clickedDateStr === firstSelectedDateStr) {
                        clearSelection();
                        return;
                    }

                    const firstDate = new Date(firstSelectedDateStr);
                    const secondDate = new Date(clickedDateStr);
                    const startDate = firstDate < secondDate ? firstDate : secondDate;
                    const endDate = firstDate < secondDate ? secondDate : firstDate;
                    const diffDays = Math.floor((endDate - startDate) / (1000 * 60 * 60 * 24)) + 1;

                    if (![1, 2, 3].includes(diffDays)) {
                        alert("Please select 1, 2, or 3 consecutive days only.");
                        clearSelection();
                        return;
                    }
                    highlightRange(formatDateLocal(startDate), formatDateLocal(endDate));
                    return;
                }

                if (selectedDates.length === 0 || (selectedDates.length > 1 && !isAlreadySelected)) {
                    clearSelection();
                    highlightRange(clickedDateStr, clickedDateStr);
                    return;
                }

                if (selectedDates.length > 1 && isAlreadySelected) {
                    return;
                }
            }

            function formatDateLocal(date) {
                const year = date.getFullYear();
                const month = (date.getMonth() + 1).toString().padStart(2, '0');
                const day = date.getDate().toString().padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            // --- TIME OPTIONS FUNCTIONS ---
            // Get references to elements
            const customTimeOption = document.getElementById("custom-time");
            const sameTimeOption = document.getElementById("same-time");
            const sectionP3 = document.getElementById("create-field-container-p3");
            const timeOptionsContainer = document.getElementById("time-options-container");

            const timeInputsP3 = sectionP3.querySelectorAll('input[type="time"]');

            // Function to toggle 'required' attributes
            function toggleRequiredAttributes(enable) {
                timeInputsP3.forEach(input => {
                    if (enable) {
                        input.setAttribute('required', true);
                    } else {
                        input.removeAttribute('required');
                    }
                });
            }

            // Initial state setup for time options
            sectionP3.style.display = "none";
            toggleRequiredAttributes(false);
            timeOptionsContainer.style.display = "none";

            // Event Listeners for radio buttons
            sameTimeOption.addEventListener("change", function() {
                if (this.checked) {
                    sectionP3.style.display = "none";
                    toggleRequiredAttributes(false);
                    for (let i = 0; i < 3; i++) {
                        const dayForm = document.getElementById(`day${i + 1}-form`);
                        if (dayForm) dayForm.style.display = "none";
                    }
                }
            });

            customTimeOption.addEventListener("change", function() {
                if (this.checked) {
                    updateDayDates();
                } else {
                    toggleRequiredAttributes(false);
                    sectionP3.style.display = "none";
                    for (let i = 0; i < 3; i++) {
                        const dayForm = document.getElementById(`day${i + 1}-form`);
                        if (dayForm) dayForm.style.display = "none";
                    }
                }
            });

            // Function to update visibility of day-specific time forms and required attributes
            function updateDayDates() {
                const sortedDates = [...selectedDates].sort();

                if (customTimeOption.checked) {
                    sectionP3.style.display = "block";
                } else {
                    sectionP3.style.display = "none";
                }

                for (let i = 0; i < 3; i++) {
                    const dayForm = document.getElementById(`day${i + 1}-form`);
                    const startTimeInput = document.getElementById(`start-time-day${i + 1}`);
                    const endTimeInput = document.getElementById(`end-time-day${i + 1}`);
                    // Corrected: Target the event-date-dayX input directly for displaying the date
                    const dateInput = document.getElementById(`event-date-day${i + 1}`);
                    // The day-num-dayX span will remain as is, it's not dynamically updated by this function
                    // const dayNumSpan = document.getElementById(`day-num-day${i + 1}`); 

                    if (dayForm) {
                        if (sortedDates[i]) {
                            dayForm.style.display = "block";
                            // Update the date input value
                            if (dateInput) {
                                dateInput.value = formatDateLocal(new Date(sortedDates[i]));
                            }

                            if (customTimeOption.checked) {
                                if (startTimeInput) startTimeInput.setAttribute('required', true);
                                if (endTimeInput) endTimeInput.setAttribute('required', true);
                            } else {
                                if (startTimeInput) startTimeInput.removeAttribute('required');
                                if (endTimeInput) endTimeInput.removeAttribute('required');
                            }
                        } else {
                            dayForm.style.display = "none";
                            if (startTimeInput) startTimeInput.removeAttribute('required');
                            if (endTimeInput) endTimeInput.removeAttribute('required');
                            if (startTimeInput) startTimeInput.value = '';
                            if (endTimeInput) endTimeInput.value = '';
                            if (dateInput) dateInput.value = ''; // Clear date input if day form is hidden
                        }
                    }
                }
                toggleTimeOptions();
            }

            // Function to show/hide the main time options container (radio buttons)
            function toggleTimeOptions() {
                if (selectedDates.length >= 2) {
                    timeOptionsContainer.style.display = "block";
                } else {
                    timeOptionsContainer.style.display = "none";
                    sectionP3.style.display = "none";
                    toggleRequiredAttributes(false);
                    for (let i = 0; i < 3; i++) {
                        const dayForm = document.getElementById(`day${i + 1}-form`);
                        if (dayForm) dayForm.style.display = "none";
                    }
                }
            }

            // --- INITIALIZATION CALLS WHEN DOM IS READY ---
            const today = new Date();
            renderCalendarDates(today.getFullYear(), today.getMonth());
            updateDayDates(); // Initial call to set correct visibility for time options/day forms

            // Navigation buttons (moved inside DOMContentLoaded)
            document.getElementById('prev-month').addEventListener('click', function() {
                // Ensure there's at least one date cell to get current month/year from
                const anyDateCell = document.querySelector('.calendar-date[data-date]');
                let currentMonth, currentYear;
                if (anyDateCell) {
                    const dateFromCell = new Date(anyDateCell.getAttribute('data-date'));
                    currentMonth = dateFromCell.getMonth();
                    currentYear = dateFromCell.getFullYear();
                } else {
                    // Fallback to current date if no cells are rendered yet (shouldn't happen after renderCalendarDates)
                    const today = new Date();
                    currentMonth = today.getMonth();
                    currentYear = today.getFullYear();
                }
                renderCalendarDates(currentYear, currentMonth - 1);
            });

            document.getElementById('next-month').addEventListener('click', function() {
                // Ensure there's at least one date cell to get current month/year from
                const anyDateCell = document.querySelector('.calendar-date[data-date]');
                let currentMonth, currentYear;
                if (anyDateCell) {
                    const dateFromCell = new Date(anyDateCell.getAttribute('data-date'));
                    currentMonth = dateFromCell.getMonth();
                    currentYear = dateFromCell.getFullYear();
                } else {
                    // Fallback to current date if no cells are rendered yet (shouldn't happen after renderCalendarDates)
                    const today = new Date();
                    currentMonth = today.getMonth();
                    currentYear = today.getFullYear();
                }
                renderCalendarDates(currentYear, currentMonth + 1);
            });
        });

        //sayo
        // PROGRESS BAR SIDE START
        document.addEventListener("DOMContentLoaded", function() {
            // DOM Elements
            const formSections = document.querySelectorAll('.form-section');
            const accordionButtons = document.querySelectorAll('.accordion-button');
            const stepperItems = document.querySelectorAll('.stepper-item');
            const sendCodeButton = document.getElementById('send-code');

            document.getElementById('btn-prev').addEventListener('click', function() {
                window.location.href = '<?= base_url('AdminController') ?>';
            });

            // Section to accordion & stepper mapping
            const sectionAccordionMap = {
                'create-field-container-p1': 'flush-collapseOne',
                'create-field-container-p2': 'flush-collapseTwo',
                'create-field-container-p3': 'flush-collapseThree',
            };
            const sectionIndexMap = {
                'create-field-container-p1': 0,
                'create-field-container-p2': 1,
                'create-field-container-p3': 2
            };

            function updateStepper(index) {
                stepperItems.forEach((item, i) => {
                    item.classList.remove('active', 'completed', 'completed-line');
                    if (i < index) {
                        item.classList.add('completed', 'completed-line');
                    } else if (i === index) {
                        item.classList.add('active');
                    }
                });
            }

            // Observe which section is visible
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    const sectionId = entry.target.id;
                    const accordionId = sectionAccordionMap[sectionId];
                    const index = sectionIndexMap[sectionId];

                    if (accordionId) {
                        if (entry.isIntersecting) {
                            updateAccordionState(accordionId, true);
                            updateStepper(index);
                        } else {
                            updateAccordionState(accordionId, false);
                        }
                    }
                });
            }, {
                threshold: 0.6
            });

            formSections.forEach(section => observer.observe(section));

            // Accordion navigation
            accordionButtons.forEach((button, index) => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    scrollToSection(index);
                    updateStepper(index);
                });
            });

            // Utility: scroll to section
            function scrollToSection(index) {
                if (index >= 0 && index < formSections.length) {
                    formSections[index].scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    updateStepper(0);
                    updateAccordionState('flush-collapseOne', true);
                    updateAccordionState('flush-collapseTwo', false);
                    updateAccordionState('flush-collapseThree', false);

                    updateStepper(1);
                    updateAccordionState('flush-collapseOne', false);
                    updateAccordionState('flush-collapseTwo', true);
                    updateAccordionState('flush-collapseThree', false);

                    updateStepper(2);
                    updateAccordionState('flush-collapseOne', false);
                    updateAccordionState('flush-collapseTwo', false);
                    updateAccordionState('flush-collapseThree', true);
                }
            }

            // Utility: update accordion open/close
            function updateAccordionState(accordionId, shouldExpand) {
                const accordion = document.getElementById(accordionId);
                const button = document.querySelector(`[data-bs-target="#${accordionId}"]`);

                if (accordion && button) {
                    const collapseInstance = bootstrap.Collapse.getOrCreateInstance(accordion, {
                        toggle: false
                    });
                    if (shouldExpand) {
                        collapseInstance.show();
                        button.classList.remove('collapsed');
                        button.setAttribute('aria-expanded', 'true');
                    } else {
                        collapseInstance.hide();
                        button.classList.add('collapsed');
                        button.setAttribute('aria-expanded', 'false');
                    }
                }
            }

            // Floating label handling
            document.querySelectorAll('.form-control').forEach(input => {
                const label = input.nextElementSibling;
                if (input.value.trim() !== '') label.classList.add('active');

                input.addEventListener('input', () => label.classList.toggle('active', input.value.trim() !== ''));
                input.addEventListener('focus', () => label.classList.add('active'));
                input.addEventListener('blur', () => {
                    if (input.value.trim() === '') label.classList.remove('active');
                });
            });
        });

        // Date Range Picker Functionality
        let currentDate = new Date();
        let startDate = null;
        let endDate = null;

        function renderCalendar() {
            const monthYearDisplay = document.getElementById('current-month');
            const calendarDates = document.getElementById('calendar-dates');

            // Set month/year display
            const monthNames = ["January", "February", "March", "April", "May", "June",
                "July", "August", "September", "October", "November", "December"
            ];
            monthYearDisplay.textContent = `${monthNames[currentDate.getMonth()]} ${currentDate.getFullYear()}`;

            // Clear previous dates
            calendarDates.innerHTML = '';

            // Get first day of month and total days in month
            const firstDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1).getDay();
            const daysInMonth = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0).getDate();

            // Get days from previous month to display
            const prevMonthDays = new Date(currentDate.getFullYear(), currentDate.getMonth(), 0).getDate();

            // Add days from previous month
            for (let i = 0; i < firstDay; i++) {
                const dayElement = createDayElement(prevMonthDays - firstDay + i + 1, false, true);
                calendarDates.appendChild(dayElement);
            }

            // Add days from current month
            for (let i = 1; i <= daysInMonth; i++) {
                const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), i);
                const isDisabled = date < new Date(new Date().setHours(0, 0, 0, 0)); // Disable past dates

                let dayClass = 'current-month';
                if (isDisabled) dayClass += ' disabled';

                // Check if date is in selected range
                if (startDate && endDate) {
                    if (date > startDate && date < endDate) {
                        dayClass += ' in-range';
                    } else if (date.getTime() === startDate.getTime()) {
                        dayClass += ' selected start-date';
                    } else if (date.getTime() === endDate.getTime()) {
                        dayClass += ' selected end-date';
                    }
                } else if (startDate && date.getTime() === startDate.getTime()) {
                    dayClass += ' selected start-date';
                }

                const dayElement = createDayElement(i, false, false, dayClass, date);
                calendarDates.appendChild(dayElement);
            }

            // Calculate how many days from next month to display
            const totalCells = firstDay + daysInMonth;
            const remainingCells = totalCells > 35 ? 42 - totalCells : 35 - totalCells;

            // Add days from next month
            for (let i = 1; i <= remainingCells; i++) {
                const dayElement = createDayElement(i, false, true);
                calendarDates.appendChild(dayElement);
            }
        }

        function createDayElement(day, isToday, isOtherMonth, additionalClass = '', date = null) {
            const dayElement = document.createElement('div');
            dayElement.textContent = day;
            dayElement.className = `calendar-day ${isOtherMonth ? 'other-month' : 'current-month'} ${additionalClass}`;

            if (date && !isOtherMonth) {
                dayElement.addEventListener('click', function() {
                    handleDateClick(date);
                });
            }

            return dayElement;
        }

        function handleDateClick(date) {
            // If no start date selected, or both dates selected, set new start date
            if (!startDate || (startDate && endDate)) {
                startDate = date;
                endDate = null;
                document.getElementById('start-date').value = formatDate(startDate);
                document.getElementById('end-date').value = '';
            }
            // If start date is selected but end date isn't
            else if (startDate && !endDate) {
                // If selected date is before start date, swap them
                if (date < startDate) {
                    endDate = startDate;
                    startDate = date;
                } else {
                    endDate = date;
                }
                document.getElementById('start-date').value = formatDate(startDate);
                document.getElementById('end-date').value = formatDate(endDate);
            }

            renderCalendar();
        }

        function formatDate(date) {
            const options = {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            };
            return date.toLocaleDateString('en-US', options);
        }

        // Navigation buttons
        document.getElementById('prev-month').addEventListener('click', function() {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar();
        });

        document.getElementById('next-month').addEventListener('click', function() {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar();
        });

        // Initialize calendar
        renderCalendar();
    </script>
</body>

</html>