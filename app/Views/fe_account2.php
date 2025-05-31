<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <link rel="stylesheet" href="<?= base_url('public/css/account.css') ?>">

    <style>
    #reservation-list-group{
        width:100%;
        background-color:#007bff;
    }
    #list-group-item{
        font-family:metropolis-reg;
        display: flex;
        flex-direction:row;
        justify-content:space-between;
        align-items: justify;
        width: 100%;
        padding:1.5em 1.5em 1em;
        margin-bottom: 0.65rem;
        border:none;
        border-radius: 1em;
        background-color: #b4bfe532;
        color:#020047;
    }
    #reservation-list-content-p1{
        text-align:left;
        flex:1;
        width:100%;
    }
    </style>
</head>

<body>
    <?= $this->extend("layout/adminbase") ?>
    <?= $this->section("content") ?>

    <section id="main-container">
        <!-- FIRST SECTION -->
        <section id="inner-container1">
            <!-- FIRST SECTION - FIRST LAYER -->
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
                        <h5 id="fname">Emmaus</h5>
                        <h5 id="surname">Digol</h5>
                    </div>
                    <div class="email">edigol.k11937984@umak.edu.ph</div>
                    <div class="acc-status">
                        <div class="active-acc-stat">Active</div>
                        <div class="active-stat">UMak Student</div>
                    </div>
                </div>
            </div>

            <div class="reserve-status-slider">
                <div class="reserve-status">
                    <div class="slider-indicator"></div>
                    <div class="status-btn attended selected">Attended</div>
                    <div class="status-btn upcoming">Upcoming</div>
                    <div class="status-btn missed">Missed</div>
                </div>
            </div>
            <!-- FIRST SECTION - SECOND LAYER -->
            <div id="calendar-reservations-container">
                <div id="accordion-label">
                    <h5 id="ongoing-res-label">Ongoing reservations</h5>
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
                    <button type="button" class="list-group-item list-group-item-action" id="list-group-item">
                        <div id="reservation-list-content-p1">
                            <div class="res-date-desc">
                                <span class="res-date">March 15, 2025</span>
                                <span class="res-time">4:00pm to 7:00pm</span>
                                <span class="res-status">ONGOING</span>
                            </div>
                            <h5 id="res-event-desc">AI Tech Juncture</h5>
                        </div>
                        <div id="reservation-list-content-p2">
                            <h5 id="res-venue-lbl">Venue at</h5>
                            <h5 id="res-venue-desc">UMak Auditorium</h5>
                        </div>
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" id="list-group-item">
                        <div id="reservation-list-content-p1">
                            <div class="res-date-desc">
                                <span class="res-date">March 15, 2025</span>
                                <span class="res-time">4:00pm to 7:00pm</span>
                                <span class="res-status">ONGOING</span>
                            </div>
                            <h5 id="res-event-desc">SHE++ Masterclass</h5>
                        </div>
                        <div id="reservation-list-content-p2">
                            <h5 id="res-venue-lbl">Venue at</h5>
                            <h5 id="res-venue-desc">UMak Auditorium</h5>
                        </div>
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" id="list-group-item">
                        <div id="reservation-list-content-p1">
                            <div class="res-date-desc">
                                <span class="res-date">March 15, 2025</span>
                                <span class="res-time">4:00pm to 7:00pm</span>
                                <span class="res-status">ONGOING</span>
                            </div>
                            <h5 id="res-event-desc">SHE++ Masterclass</h5>
                        </div>
                        <div id="reservation-list-content-p2">
                            <h5 id="res-venue-lbl">Venue at</h5>
                            <h5 id="res-venue-desc">UMak Auditorium</h5>
                        </div>
                    </button>
                </div>
                <button id="logout-btn">Logout</button>
            </div>
            </div>
        </section>
        <!-- END INNER-CONTAINER 1 -->

        <!-- SECOND SECTION -->
        <section id="inner-container2">
            <div class="container-fluid" id="figures-container">
                <h3 id="lbl-keyfacts">Quick Figures</h3>
                <div class="container-fluid h-custom" id="facts-container">
                    <!-- Attendees Count -->
                    <div class="block" id="attendees-container">
                        <h3 id="count-attendees">23</h3>
                        <h3 id="lbl-attendees">Attended Events</h3>
                    </div>
                    <!-- Events Count -->
                    <div class="block" id="events-container">
                        <h3 id="count-events">23</h3>
                        <h3 id="lbl-events">Missed Events</h3>
                    </div>
                    <!-- Venues  Count -->
                    <div class="block" id="venues-container">
                        <h3 id="count-venues">24</h3>
                        <h3 id="lbl-venues">Ongoing Events</h3>
                    </div>
                </div>
            </div>

            <div class="reservation-details">
                <div class="detail-header">Reservation Details</div>

                <div class="reservation-subdetails">
                    <div class="reservation-details-1">
                        <div class="event-facilitator">Event by <span id="college-name">CCIS</span></div>
                        <div class="event-header">Hackathon 2025</div>
                        <div class="event-venue">UMak Performance Arts Theater</div>
                    </div>
                    <div class="reservation-details-2">
                        <img src="<?= base_url('public/css/images/qr-sample.svg') ?>" type="image/svg" alt="..."
                            id="qr-code">
                    </div>
                </div>

                <div class="event-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                    tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                    exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </div>
                <div class="second-reservation-layer">
                    <div class="date-block">
                        <div class="date-lbl">Date</div>
                        <div class="date-desc">March 20, 2025</div>
                    </div>
                    <div class="time-block">
                        <div class="time-lbl">Time</div>
                        <div class="time-desc">3:00 PM</div>
                    </div>
                    <div class="price-block">
                        <div class="price-lbl">Price</div>
                        <div class="price-desc">Free Admission</div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END INNER-CONTAINER 2 -->
    </section>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const statusBtns = document.querySelectorAll('.status-btn');
            const slider = document.querySelector('.slider-indicator');

            statusBtns.forEach((btn, index) => {
                btn.addEventListener('click', () => {
                    // Move slider
                    slider.style.transform = `translateX(${index * 100}%)`;

                    // Update selected class
                    statusBtns.forEach(b => b.classList.remove('selected'));
                    btn.classList.add('selected');
                });
            });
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
        window.location.href = "<?= site_url('AccountController/login') ?>";
    </script>
    <?= $this->endSection() ?>
    <?= $this->include("partials/footer"); ?>

</body>

</html>