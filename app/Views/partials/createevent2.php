<!-- CreateEvent2Date.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Ready, Seat, Go</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('public/css/createevent2.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>

<body>


    <section class="vh-100" id="useraccount-section">
        <div id="container1">
            <div id="first-layer">
                <div id="first-layer-container">
                    <div id="header-label">
                        <h2>Create Event</h2>
                    </div>
                    <div id="stepper-container">
                        <div class="stepper">
                            <div class="step">
                                <div class="step-circle active" data-step="1">
                                    1
                                </div>
                                <div class="step-line"></div>
                            </div>
                            <div class="step">
                                <div class="step-circle" data-step="2">2</div>
                                <div class="step-line"></div>
                            </div>
                            <div class="step">
                                <div class="step-circle" data-step="3">3</div>
                                <div class="step-line"></div>
                            </div>
                            <div class="step">
                                <div class="step-circle" data-step="4">4</div>
                            </div>
                        </div>
                        <script>
                            //  Handles the visual progression of the stepper component.
                            document.addEventListener('DOMContentLoaded', function () {
                                const steps = document.querySelectorAll('.step');
                                const nextButton = document.getElementById('next-button');
                                let currentStep = 2;

                                function updateStepper() {
                                    steps.forEach((step, index) => {
                                        const stepCircle = step.querySelector('.step-circle');
                                        const stepLine = step.querySelector('.step-line');
                                        const stepNumber = index + 1;

                                        stepCircle.classList.remove('active', 'completed', 'pending');
                                        stepCircle.style.backgroundColor = '#23ABE6';
                                        stepCircle.style.color = 'white';
                                        stepCircle.style.backgroundImage = 'none';
                                        stepCircle.textContent = stepNumber; // Ensure number is displayed initially
                                        if (stepLine) {
                                            stepLine.classList.remove('active', 'completed', 'pending');
                                            stepLine.style.backgroundColor = '#23ABE6';
                                        }

                                        if (stepNumber < currentStep) {
                                            stepCircle.classList.add('completed');
                                            stepCircle.style.backgroundColor = 'transparent';
                                            stepCircle.style.backgroundImage = 'url("http://localhost/ready_seat_go/images/ce-stepper-check.svg")';
                                            stepCircle.style.color = 'transparent'; // Hide the number when completed
                                            if (stepLine) {
                                                stepLine.classList.add('completed');
                                                stepLine.style.backgroundColor = '#110CC3';
                                            }
                                        } else if (stepNumber === currentStep) {
                                            stepCircle.classList.add('active');
                                            stepCircle.style.backgroundColor = '#23ABE6';
                                            stepCircle.style.color = 'white';
                                            stepCircle.style.backgroundImage = 'none';
                                            stepCircle.textContent = stepNumber; // Ensure number is displayed when active
                                            if (index > 0 && steps[index - 1].querySelector('.step-circle').classList.contains('completed')) {
                                                const previousStepLine = steps[index - 1].querySelector('.step-line');
                                                if (previousStepLine) {
                                                    previousStepLine.classList.add('active', 'completed');
                                                    previousStepLine.style.backgroundColor = '#110CC3';
                                                }
                                            }
                                        } else if (stepNumber > currentStep && index > 0 && steps[index - 1].querySelector('.step-circle').classList.contains('completed')) {
                                            const previousStepLine = steps[index - 1].querySelector('.step-line');
                                            if (previousStepLine) {
                                                previousStepLine.classList.add('active', 'completed');
                                                previousStepLine.style.backgroundColor = '#23ABE6';
                                            }
                                        }
                                    });
                                }

                                function nextStep() {
                                    if (currentStep < steps.length) {
                                        const currentStepCircle = steps[currentStep - 1].querySelector('.step-circle');
                                        currentStepCircle.classList.add('completed');
                                        currentStepCircle.style.backgroundColor = 'transparent';
                                        currentStepCircle.style.backgroundImage = 'url("http://localhost/ready_seat_go/images/ce-stepper-check.svg")';
                                        currentStepCircle.style.color = 'transparent'; // Hide the number when completed

                                        const currentStepLine = steps[currentStep - 1].querySelector('.step-line');
                                        if (currentStepLine) {
                                            currentStepLine.classList.add('active', 'completed');
                                            currentStepLine.style.backgroundColor = '#110CC3';
                                        }

                                        currentStep++;
                                        updateStepper();
                                        console.log('Current Step:', currentStep);
                                        // In a real application, you would also handle the display of the next form section here.
                                    } else {
                                        console.log('Last step reached');
                                        // Handle what happens after the last step (e.g., submit form).
                                    }
                                }

                                if (nextButton) {
                                    nextButton.addEventListener('click', nextStep);
                                }

                                // Initial setup
                                updateStepper();
                            });
                        </script>
                        <div id="stepper-label-container">

                        </div>
                    </div>
                    <div id="stepper-label-container">
                        <div>Basic Details</div>
                        <div>Date and Time</div>
                        <div>Venue</div>
                        <div>Preview</div>
                    </div>
                </div>
            </div>
        </div>
        <div id="container2">
            <div id="first-layer2">
                <h2><i>When will it happen?</i></h2>
                <h4>Share your target dates and time upon conducting the event.</h4>
            </div>

            <div class="horizontal-layers">
                <div id="second-layer2">
                    <div id="calendar-container-outer">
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
                                <div>Fri</div>
                                <div>Sat</div>
                            </div>
                            <div class="calendar-dates" id="calendar-dates">
                            </div>
                        </div>
                    </div>
                </div>
                <div id="third-layer2">

                    <div class="input-container">
                        <input type="number" id="duration" name="duration" required placeholder=" " min="1">
                        <label for="duration">Duration</label>
                        <h4 class="duration-label">Duration of the event day/s</h4>
                    </div>

                    <div class="vertical-container">
                        <h2 class="time-preference-label">Time Preference</h2>
                        <div class="radio-container">
                            <label>
                                <input type="radio" name="timePreference" value="customize">
                                Customize Time
                            </label>
                        </div>
                        <div class="radio-container">
                            <label>
                                <input type="radio" name="timePreference" value="same">
                                Same Time
                            </label>
                        </div>
                        <div id="timePreferenceError" class="error-message"></div>
                    </div>
                </div>
            </div>
            <div id="fourth-layer2">
                <form action="<?= base_url('AdminController/viewCreate3') ?>" method="post" id="date-time-form">
                    <input type="hidden" id="selectedDateInput" name="selectedDate">
                    <input type="hidden" id="durationInput" name="duration">
                    <input type="hidden" id="timePreferenceInput" name="timePreference">
                    <button type="submit" id="next-button">Next</button>
                </form>
            </div>
        </div>
    </section>

    <script>
        // Handles the validation of the date and time selection form before proceeding.
        document.getElementById('next-button').addEventListener('click', function (event) {
            const selectedDateElement = document.querySelector('.calendar-dates .selected');
            const durationInput = document.getElementById('duration');
            const timePreference = document.querySelector('input[name="timePreference"]:checked');
            const timePreferenceError = document.getElementById('timePreferenceError');
            const steps = document.querySelectorAll('.step');
            let currentStep = 2; // Assuming this is step 2

            let validationPassed = true;
            let alertMessages = [];

            // Validate calendar date
            let selectedDate = null;
            if (!selectedDateElement || selectedDateElement.classList.contains('disabled')) {
                validationPassed = false;
                alertMessages.push("Please select a valid date from the calendar.");
            } else {
                selectedDate = selectedDateElement.textContent;
            }

            // Validate duration
            const duration = durationInput.value.trim();
            if (!duration || isNaN(duration) || parseInt(duration) < 1) {
                validationPassed = false;
                alertMessages.push("Please enter a valid duration greater than 0.");
            }

            // Validate radio selection
            if (!timePreference) {
                validationPassed = false;
                alertMessages.push("Please select a time preference.");
                timePreferenceError.textContent = "Please select a time preference.";
            } else {
                timePreferenceError.textContent = ""; // Clear any previous error message
            }

            // If validation fails
            if (!validationPassed) {
                event.preventDefault(); // Prevent default button action
                alert(alertMessages.join('\n'));

                // Reset the stepper circle color if validation fails on this step
                const currentStepCircle = steps[currentStep - 1].querySelector('.step-circle');
                currentStepCircle.classList.remove('completed');
                currentStepCircle.style.backgroundColor = '#23ABE6';
                currentStepCircle.style.backgroundImage = 'none';
                currentStepCircle.style.color = 'white';
            } else {
                // Set the values of the hidden input fields
                document.getElementById('selectedDateInput').value = document.getElementById('selected-date').textContent;
                document.getElementById('durationInput').value = duration;
                document.getElementById('timePreferenceInput').value = timePreference.value;

                console.log("Validation passed. Proceeding with:", {
                    selectedDate: document.getElementById('selected-date').textContent,
                    duration: duration,
                    timePreference: timePreference.value
                });

                const form = document.getElementById('date-time-form');
                const selectedTimePref = timePreference.value;

                if (selectedTimePref === 'customize') {
                    form.action = "<?= site_url('AdminController/viewCreate21') ?>";
                } else if (selectedTimePref === 'same') {
                    form.action = "<?= site_url('AdminController/viewCreate3') ?>";
                }

                form.submit(); // Only submit after action is updated

            }
        });

        // Implements the interactive calendar for selecting the event date.
        const calendarDates = document.getElementById('calendar-dates');
        const currentMonthYear = document.getElementById('current-month-year');
        const prevMonthBtn = document.getElementById('prev-month');
        const nextMonthBtn = document.getElementById('next-month');
        const selectedDateSpan = document.getElementById('selected-date');

        let currentDate = new Date();
        let selectedDateObject;

        function renderCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const firstDayOfMonth = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const today = new Date();

            const monthNames = ["January", "February", "March", "April", "May", "June",
                "July", "August", "September", "October", "November", "December"
            ];
            currentMonthYear.textContent = `${monthNames[month]} ${year}`;
            calendarDates.innerHTML = '';

            // Add empty cells for the days before the first day of the month
            for (let i = 0; i < firstDayOfMonth; i++) {
                const emptyCell = document.createElement('div');
                calendarDates.appendChild(emptyCell);
            }

            // Add the days of the month
            for (let i = 1; i <= daysInMonth; i++) {
                const dateCell = document.createElement('div');
                dateCell.textContent = i;
                const fullDate = new Date(year, month, i);
                const isToday = fullDate.toDateString() === today.toDateString();

                // Initially select today's date if no date is selected yet
                if (!selectedDateObject && isToday) {
                    dateCell.classList.add('selected');
                    selectedDateSpan.textContent = `${monthNames[month]} ${i}, ${year}`;
                    selectedDateObject = fullDate;
                } else if (selectedDateObject && fullDate.toDateString() === selectedDateObject.toDateString()) {
                    dateCell.classList.add('selected');
                }

                dateCell.addEventListener('click', () => {
                    // Remove previous selected class
                    document.querySelectorAll('.calendar-dates div.selected').forEach(el => el.classList.remove('selected'));
                    dateCell.classList.add('selected');
                    selectedDateSpan.textContent = `${monthNames[month]} ${i}, ${year}`;
                    selectedDateObject = new Date(year, month, i);
                });

                // Disable past dates
                if (fullDate < today) {
                    dateCell.classList.add('disabled');
                } else {
                    dateCell.style.cursor = 'pointer'; // Indicate clickable for future dates
                }

                calendarDates.appendChild(dateCell);
            }
        }

        prevMonthBtn.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar();
        });

        nextMonthBtn.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar();
        });

        renderCalendar();

        //  Provides real-time validation for the duration input field to ensure it's a number greater than 0.
        document.getElementById('duration').addEventListener('input', function () {
            const val = parseInt(this.value, 10);
            if (isNaN(val) || val < 1) {
                this.setCustomValidity("Please enter a number greater than 0");
            } else {
                this.setCustomValidity("");
            }
        });

    </script>
</body>

</html>