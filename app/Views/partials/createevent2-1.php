<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Ready, Seat, Go</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('public/css/createevent2-1.css') ?>">
    <style>
        .step-circle {
            background-color: #23ABE6; /* Default background color */
        }

        .step-circle.completed {
            background-color: transparent !important; /* Override with transparent if completed */
            background-image: url(images/ce-stepper-check.svg) !important;
            color: transparent !important;
        }

        .step-circle.active {
            background-color: #23ABE6 !important;
            color: white !important;
            background-image: none !important;
        }

        .error-message {
            color: #FF4D4D; /* A more prominent red */
            font-size: 0.85em; /* Slightly larger for better readability */
            margin-top: 5px;
            font-weight: bold; /* Make it stand out */
            display: block; /* Ensure it takes up its own line */
        }
    </style>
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
                            <div class="step-circle completed" data-step="1">

                            </div>
                            <div class="step-line completed"></div>
                        </div>
                        <div class="step">
                            <div class="step-circle active" data-step="2">2</div>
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
                        document.addEventListener('DOMContentLoaded', function() {
                            const steps = document.querySelectorAll('.step');
                            const nextButton = document.getElementById('next-button');
                            let currentStep = 2;

                            function updateStepper() {
                                steps.forEach((step, index) => {
                                    const stepCircle = step.querySelector('.step-circle');
                                    const stepLine = step.querySelector('.step-line');
                                    const stepNumber = index + 1;

                                    stepCircle.classList.remove('active', 'completed');
                                    stepCircle.style.backgroundColor = '';
                                    stepCircle.style.color = '';
                                    stepCircle.style.backgroundImage = '';
                                    stepCircle.textContent = stepNumber;

                                    if (stepLine) {
                                        stepLine.classList.remove('active', 'completed');
                                        stepLine.style.backgroundColor = '';
                                    }

                                    if (stepNumber < currentStep) {
                                        stepCircle.classList.add('completed');
                                    } else if (stepNumber === currentStep) {
                                        stepCircle.classList.add('active');
                                        if (index > 0 && steps[index - 1].querySelector('.step-circle').classList.contains('completed')) {
                                            const previousStepLine = steps[index - 1].querySelector('.step-line');
                                            if (previousStepLine) {
                                                previousStepLine.classList.add('active', 'completed');
                                                previousStepLine.style.backgroundColor = '#23ABE6';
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
                                const eventDate = document.getElementById('eventDate');
                                const startTime = document.getElementById('startTime');
                                const endTime = document.getElementById('endTime');
                                const timePreferenceCustomize = document.querySelector('input[name="timePreference"][value="customize"]');
                                const timePreferenceSame = document.querySelector('input[name="timePreference"][value="same"]');

                                let isValid = true;

                                // Reset error messages
                                document.querySelectorAll('.error-message').forEach(el => el.remove());

                                if (!timePreferenceCustomize.checked && !timePreferenceSame.checked) {
                                    const radioContainer = document.querySelector('.radio-container');
                                    const error = document.createElement('div');
                                    error.classList.add('error-message');
                                    error.textContent = 'Please select a time preference.';
                                    radioContainer.parentNode.insertBefore(error, radioContainer.nextSibling);
                                    isValid = false;
                                }

                                if (!eventDate.value.trim()) {
                                    const error = document.createElement('div');
                                    error.classList.add('error-message');
                                    error.textContent = 'Event Date is required.';
                                    eventDate.parentNode.appendChild(error);
                                    isValid = false;
                                }

                                if (!startTime.value.trim()) {
                                    const error = document.createElement('div');
                                    error.classList.add('error-message');
                                    error.textContent = 'Start Time is required.';
                                    startTime.parentNode.appendChild(error);
                                    isValid = false;
                                }

                                if (!endTime.value.trim()) {
                                    const error = document.createElement('div');
                                    error.classList.add('error-message');
                                    error.textContent = 'End Time is required.';
                                    endTime.parentNode.appendChild(error);
                                    isValid = false;
                                }

                                if (isValid) {
                                    // Redirect to the next page
                                    window.location.href = '<?= base_url('event/goToDuration') ?>';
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
            <h2><i>DAY 1</i></h2>
            <h4>Share your target dates and time upon conducting the event.</h4>
        </div>
        <div id="second-layer2">

            <div class="input-container">
                <input type="text" id="eventDate" name="eventDate" required placeholder=" ">
                <label for="eventDate">Event Date</label>
            </div>


            <div class="time-input-group">
                <div class="input-container">
                    <input type="time" id="startTime" name="startTime" required placeholder=" ">
                    <label for="startTime">Start Time</label>
                </div>

                <div class="input-container">
                    <input type="time" id="endTime" name="endTime" required placeholder=" ">
                    <label for="endTime">End Time</label>
                </div>
            </div>
        </div>
        <div id="third-layer2">
            <button id="next-button">Next</button>
        </div>
    </div>
</section>
</body>

</html>
