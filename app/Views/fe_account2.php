<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <link rel="stylesheet" href="<?= base_url('public/css/account.css') ?>">

    <style>
        /* ... your existing styles ... */
    </style>
</head>

<body>
    <?= $this->extend("layout/adminbase") ?>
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
                        <h5 id="fname"><?= esc($admin['first_name'] ?? 'N/A') ?></h5>
                        <h5 id="surname"><?= esc($admin['surname'] ?? 'N/A') ?></h5>
                    </div>
                    <div class="email"><?= esc($admin['email'] ?? 'N/A') ?></div>
                    <div class="acc-status">
                        <div class="active-acc-stat">Active</div>
                        <div class="active-stat"><?= esc($admin['attendee_type'] ?? 'N/A') ?></div>
                    </div>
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
            <a id="logout-btn" href="<?= base_url('AccountController/login') ?>">Logout</a>
        </section>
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
        });    </script>
    <?= $this->endSection() ?>
    <?= $this->include("partials/footer"); ?>

</body>

</html>