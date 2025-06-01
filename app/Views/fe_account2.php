<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($PageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
    <link rel="stylesheet" href="<?= base_url('public/css/account.css') ?>">
    <style>
        #logout-btn {
            padding: 1em;
            border: none;
            background-color: #8e0013;
            font-size: 0.8rem;
            padding:1.2em 4em;
            color: aliceblue;
        }
        #btn-container{
            height:fit-content;
            justify-content: start;
            align-items:start;
            text-align:start;
            text-decoration: none;
            padding:2em;
        }
    </style>
</head>

<body>
    <?= $this->extend("layout/adminbase") ?>
    <?= $this->section("content") ?>

    <section id="main-container">
        <section id="inner-container1">
            <div class="user-info-container">
                <div class="profile-picture-wrapper">
                    <img id="profile-pic" src="<?= base_url($admin['profile_image'] ?? 'public/css/images/default-profile.svg') ?>">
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
            <div id="btn-container">
                <a id="logout-btn" href="<?= base_url('AccountController/login') ?>">Logout</a>
            </div>
        </section>
    </section>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const statusBtns = document.querySelectorAll('.status-btn');
            const slider = document.querySelector('.slider-indicator');

            statusBtns.forEach((btn, index) => {
                btn.addEventListener('click', () => {
                    slider.style.transform = `translateX(${index * 100}%)`;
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

                        const formData = new FormData();
                        formData.append('profile_image', file);

                        fetch('<?= base_url('admin/uploadProfileImage') ?>', {
                                method: 'POST',
                                // Add headers explicitly
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest' // <--- Add this line
                                },
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    if (data.new_image_url) {
                                        profilePic.src = data.new_image_url;
                                    }
                                    alert('Profile picture updated successfully!');
                                } else {
                                    let errorMessage = 'Error updating profile picture.';
                                    if (data.errors) {
                                        for (const key in data.errors) {
                                            errorMessage += '\n' + data.errors[key];
                                        }
                                    } else if (data.message) {
                                        errorMessage += '\n' + data.message;
                                    }
                                    alert(errorMessage);
                                }
                            })
                            .catch(error => {
                                console.error('Error uploading image:', error);
                                alert('Network error or server unreachable. Please try again.');
                            });
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
    <?= $this->endSection() ?>
    <?= $this->include("partials/footer"); ?>

</body>

</html>