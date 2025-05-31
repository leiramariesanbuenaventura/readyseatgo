<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Ready, Seat, Go</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('public/css/createevent3.css') ?>">
    <style>
        .step-circle {
            background-color: #23ABE6; /* Default background color */
        }

        .step-circle.completed {
            background-color: transparent !important; /* Override with transparent if completed */
            background-image: url("http://localhost/ready_seat_go/images/ce-stepper-check.svg") !important;
            color: transparent !important;
        }

        .step-circle.active {
            background-color: #23ABE6 !important;
            color: white !important;
            background-image: none !important;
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
                                1
                            </div>
                            <div class="step-line completed"></div>
                        </div>
                        <div class="step">
                            <div class="step-circle completed" data-step="2">2</div>
                            <div class="step-line completed"></div>
                        </div>
                        <div class="step">
                            <div class="step-circle active" data-step="3">3</div>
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
                            
                            let currentStep = 3;

                            function updateStepper() {
                                steps.forEach((step, index) => {
                                    const stepCircle = step.querySelector('.step-circle');
                                    const stepLine = step.querySelector('.step-line');
                                    const stepNumber = index + 1;

                                    stepCircle.classList.remove('active', 'completed');
                                    stepCircle.style.backgroundColor = '';
                                    stepCircle.style.color = '';
                                    stepCircle.style.backgroundImage = '';
                                    stepCircle.textContent = stepNumber; // Ensure number is displayed initially
                                    if (stepLine) {
                                        stepLine.classList.remove('active', 'completed');
                                        stepLine.style.backgroundColor = '';
                                    }

                                    if (stepNumber < currentStep) {
                                        stepCircle.classList.add('completed');
                                        stepCircle.style.backgroundColor = 'transparent';
                                        stepCircle.style.backgroundImage = <?= base_url('public/css/images/ce-stepper-check.svg') ?>;
                                        stepCircle.style.color = 'transparent'; // Hide the number when completed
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

                            if (nextButton) {
                                    window.location.href = '<?= base_url('AdminController/viewCreate4') ?>';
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
            <h2><i>Where will it happen?</i></h2>
            <h4>Share your target  venues upon conducting the event.</h4>
        </div>
        <div id="second-layer2">
    <form id="venueForm" method="post" action="<?= base_url('AdminController/viewCreate4') ?>">
        <div class="venue-label">Venue</div>
        <div class="venue-radio-container">
            <label>
                <input type="radio" name="venueType" value="auditorium" onchange="updateSeats(this)">
                Auditorium
            </label>
            <label>
                <input type="radio" name="venueType" value="upat" onchange="updateSeats(this)">
                UMak Performing Arts Theater
            </label>
        </div>
        <div class="input-container">
            <input type="number" id="numSeats" name="numSeats" required placeholder=" " readonly>
            <label for="numSeats">Number of Reservable Seats</label>
        </div>
    </form>
</div>
        <div id="third-layer2">
        <button id="next-button" type="submit" form="venueForm">Next</button>
        </div>
    </div>
</section>

<script>
    function updateSeats(radio) {
        const numSeatsInput = document.getElementById('numSeats');
        if (radio.value === 'auditorium') {
            numSeatsInput.value = 120;
        } else if (radio.value === 'upat') {
            numSeatsInput.value = 1000;
        }
        numSeatsInput.readOnly = true; // Make it read-only after setting the value
    }

    document.addEventListener('DOMContentLoaded', function() {
        const numSeatsInput = document.getElementById('numSeats');
        const checkedRadio = document.querySelector('input[name="venueType"]:checked');

        // Make the input read-only initially
        numSeatsInput.readOnly = true;

        // If a radio button is already checked on page load, update and keep read-only
        if (checkedRadio) {
            updateSeats(checkedRadio);
        }
    });
</script>

</body>

</html>

