<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Event Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('public/css/createevent1.css') ?>">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">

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
                        document.addEventListener('DOMContentLoaded', function() {
                            const steps = document.querySelectorAll('.step');
                            const nextButton = document.getElementById('next-button');
                            let currentStep = 1;

                            function updateStepper() {
                                steps.forEach((step, index) => {
                                    const stepCircle = step.querySelector('.step-circle');
                                    const stepLine = step.querySelector('.step-line');
                                    const stepNumber = index + 1;

                                    stepCircle.classList.remove('active', 'completed');
                                    stepCircle.style.backgroundColor = '#23ABE6';
                                    stepCircle.style.color = 'white';
                                    stepCircle.style.backgroundImage = 'none';
                                    stepCircle.textContent = stepNumber; // Ensure number is displayed initially
                                    if (stepLine) {
                                        stepLine.classList.remove('active', 'completed');
                                        stepLine.style.backgroundColor = '#23ABE6';
                                    }

                                    if (stepNumber < currentStep) {
                                        stepCircle.classList.add('completed');
                                        stepCircle.style.backgroundColor = 'transparent';
                                        stepCircle.style.backgroundImage = 'url("http://localhost/ready_seat_go/images/ce-stepper-check.svg")';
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
            <h2><i>What’s your event all about?</i></h2>
            <h4>Share basic details about the event you want to add.</h4>
        </div>
        <div id="second-layer2">
        <form action="<?= base_url('AdminController/viewCreate2') ?>" method="post" onsubmit="return validateForm()">
            <div class="input-container">
                <input type="text" id="eventName" name="eventName" required placeholder=" ">
                <label for="eventName">Event Name</label>
            </div>

            <div class="input-container" >
                <input type="text" id="eventDescription" name="eventDescription" required placeholder=" ">
                <label for="eventDescription">Event Description</label>
            </div>

            <div class="input-container" >
                <input type="text" id="eventType" name="eventType" required placeholder=" ">
                <label for="eventType">Event Type</label>
            </div>

            <div class="input-container file-input-container">
                <input type="file" id="eventPoster" name="eventPoster" class="file-input" accept="image/jpeg, image/png" onchange="updateFileName(this)">
                <label for="eventPoster" class="file-label">Upload Event Poster</label>
                <div id="file-error" class="error-message"></div>
            </div>
            <script>
                function updateFileName(input) {
                    const fileLabel = document.querySelector('.file-label');
                    const fileError = document.getElementById('file-error');
                    const allowedTypes = ['image/jpeg', 'image/png'];

                    if (input.files && input.files.length > 0) {
                        const file = input.files[0];
                        if (!allowedTypes.includes(file.type)) {
                            fileError.textContent = 'Please upload only JPEG or PNG files.';
                            input.value = ''; // Clear the invalid file
                            fileLabel.textContent = 'Upload Event Poster'; // Retain the label
                            return false;
                        } else {
                            fileError.textContent = '';
                            fileLabel.textContent = 'Upload Event Poster'; // You might want to show the filename here
                            return true;
                        }
                    } else {
                        fileError.textContent = ''; // No file selected, clear any error
                        fileLabel.textContent = 'Upload Event Poster'; // Retain the label
                        return true;
                    }
                }
            </script>

            <div id="third-layer2">
                <button type="submit" id="next-button">Next</button>
            </div>
        </form>
        </div>

    </div>
</section>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const nextButton = document.getElementById('next-button');

        nextButton.addEventListener('click', function () {
            const eventName = document.getElementById('eventName');
            const eventDescription = document.getElementById('eventDescription');
            const eventType = document.getElementById('eventType');

            if (eventName.value.trim() === '' || eventDescription.value.trim() === '' || eventType.value.trim() === '') {
                alert('Please fill out all required fields.');
                return; // prevent navigation
            }

            // All fields are filled, proceed to next page
            window.location.href = "<?= site_url('AdminController/viewCreate2') ?>";
            // Replace 'EventController/createEvent2Duration' with your actual controller/method if different
        });
    });
</script>
</body>

</html>
