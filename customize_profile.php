<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customize Your Profile - FoodFusion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@400;500;600&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
     <link rel="icon" href="assets/images/logo.png" type="image/png">
    <script src="https://kit.fontawesome.com/YOUR_KIT_CODE.js" crossorigin="anonymous"></script> 
</head>
<body>
    <header class="main-header">
        <div class="container">
            <nav class="main-nav">
                <a href="index.php" class="logo">Food<span>Fusion</span></a>
                <div class="nav-auth">
                    <a href="#" class="btn btn-primary btn-sm" id="navLogoutBtn" style="display:none;">Log out</a>
                </div>
            </nav>
        </div>
    </header>
    <main>
        <header class="page-header">
            <div class="container">
                <h1 id="customizeProfileWelcome">Welcome to FoodFusion, <span id="userNamePlaceholder">[User's First Name]</span>!</h1>
                <p class="lead">Let's set up your profile so you can get the most out of our community.</p>
            </div>
        </header>
        <section class="section section-light" id="customizeProfilePageContent">
            <div class="container">
                <div id="authCheckMessageCustomize" style="text-align:center; padding: 40px 0; display:none;">
                    <p class="lead" style="font-size:1.4rem;">Please Login</p>
                    <p>You need to be logged in to customize your profile.</p>
                    <button class="btn btn-primary open-join-modal" data-modal-type="login">Login</button>
                </div>
                <div class="form-container" id="profileCustomizationFormContainer" style="display:none;">
                    <h2>Customize Your Profile</h2>
                    <p>Make your FoodFusion profile uniquely yours!</p>
                    <div id="customizeProfileFeedback" class="form-feedback" style="display:none;"></div>
                    <form id="customizeProfileForm" action="php_processing/profile_update_process.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group text-center">
                            <img id="avatarPreview" src="assets/images/avatars/default_avatar.jpg" alt="Your Avatar" style="width: 150px; height: 150px; border-radius: 50%; margin-bottom: 15px; border: 3px solid var(--color-border); object-fit: cover;">
                            <label for="avatarUpload" class="btn btn-outline-primary btn-sm">Upload New Avatar</label>
                            <input type="file" id="avatarUpload" name="avatar" accept="image/jpeg, image/jpg, image/gif" style="display:none;">
                            <small style="display:block; margin-top:5px; color:var(--color-text-secondary);">Max 2MB. JPG, PNG, GIF.</small>
                        </div>
                        <div class="form-group">
                            <label for="customUsername">Username (optional, must be unique)</label>
                            <input type="text" id="customUsername" name="username" placeholder="e.g., FoodieFan123">
                            <small style="color:var(--color-text-secondary); font-size:0.85em;">Alphanumeric characters and underscores only.</small>
                        </div>
                        <div class="form-group">
                            <label for="customBio">Bio / About You (optional)</label>
                            <textarea id="customBio" name="bio" rows="4" placeholder="Tell the community a little about yourself and your cooking interests..."></textarea>
                        </div>
                        <div class="form-group">
                            <label for="customLocation">Location (optional)</label>
                            <input type="text" id="customLocation" name="location" placeholder="e.g., New York, USA">
                        </div>
                        <div class="form-group">
                            <label for="customWebsite">Website/Social Link (optional)</label>
                            <input type="url" id="customWebsite" name="website_url" placeholder="e.g., https://myfoodblog.com">
                        </div>
                        <input type="hidden" name="is_initial_customization" value="true">
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary btn-large" id="saveCustomizationsBtn">
                                <i class="fas fa-save" style="margin-right:10px;"></i> Save & Continue to Profile
                            </button>
                            <a href="profile.php id="skipCustomizationBtn" class="btn btn-link" style="display:block; margin-top:15px; color:var(--color-text-secondary);">Skip for now, I'll do this later</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
    <footer class="main-footer">
        <div class="container">
            <p class="footer-copyright" style="border-top:none; margin-top:0;">© <span id="currentYear"></span> FoodFusion. All Rights Reserved.</p>
        </div>
    </footer>
    <div class="modal-overlay" id="joinUsModalOverlay">
        <div class="modal-content">
        </div>
    </div>
    <script src="script.js"></script>
    <script>
       document.addEventListener('DOMContentLoaded', async function() {
            const authCheckMessageEl = document.getElementById('authCheckMessageCustomize');
            const formContainerEl = document.getElementById('profileCustomizationFormContainer');
            const userNamePlaceholderEl = document.getElementById('userNamePlaceholder');
            const avatarPreviewEl = document.getElementById('avatarPreview');
            const avatarUploadInputEl = document.getElementById('avatarUpload');
            const customizeProfileFormEl = document.getElementById('customizeProfileForm');
            const feedbackEl = document.getElementById('customizeProfileFeedback');
            const saveBtn = document.getElementById('saveCustomizationsBtn');
            const navLogoutBtn = document.getElementById('navLogoutBtn'); 
            async function checkUserStatusAndPopulate() {
                try {
                    const authData = {
                        loggedIn: Math.random() > 0.2, 
                        userInfo: {
                            id: 123, 
                            firstName: 'TestUser',
                            avatarUrl: 'assets/images/avatars/default_avatar.jpg'
                        }
                    };
                    if (authData.loggedIn && authData.userInfo) {
                        if(userNamePlaceholderEl) userNamePlaceholderEl.textContent = authData.userInfo.firstName;
                        if(avatarPreviewEl && authData.userInfo.avatarUrl) avatarPreviewEl.src = authData.userInfo.avatarUrl;
                        if(formContainerEl) formContainerEl.style.display = 'block';
                        if(authCheckMessageEl) authCheckMessageEl.style.display = 'none';
                        if(navLogoutBtn) navLogoutBtn.style.display = 'inline-block';
                    } else {
                        if(formContainerEl) formContainerEl.style.display = 'none';
                        if(authCheckMessageEl) authCheckMessageEl.style.display = 'block';
                        if(navLogoutBtn) navLogoutBtn.style.display = 'none';
                    }
                } catch (error) {
                    console.error("Error checking auth status:", error);
                    if(formContainerEl) formContainerEl.style.display = 'none';
                    if(authCheckMessageEl) {
                        authCheckMessageEl.textContent = "Error loading profile information. Please try refreshing.";
                        authCheckMessageEl.style.display = 'block';
                    }
                }
            }
            if (avatarUploadInputEl && avatarPreviewEl) {
                avatarUploadInputEl.addEventListener('change', function(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            avatarPreviewEl.src = e.target.result;
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }
            if (customizeProfileFormEl) {
                customizeProfileFormEl.addEventListener('submit', async function(event) {
                    event.preventDefault();
                    const formData = new FormData(customizeProfileFormEl);
                    const originalBtnText = saveBtn.innerHTML;
                    saveBtn.disabled = true;
                    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:10px;"></i> Saving...';
                    if(feedbackEl) feedbackEl.style.display = 'none';
                    try {
                        const response = await fetch(customizeProfileFormEl.action, {
                            method: 'POST',
                            body: formData
                        });
                        const result = await response.json();
                        if(feedbackEl) {
                            feedbackEl.textContent = result.message;
                            feedbackEl.className = 'form-feedback ' + (result.success ? 'success' : 'info'); 
                            feedbackEl.style.display = 'block';
                        }
                        if (result.success) {
                            setTimeout(() => {
                                window.location.href = result.redirect_url || 'profile.php';
                            }, 1500);
                        }
                    } catch (error) {
                        console.error("Profile customization error:", error);
                        if(feedbackEl) {
                            feedbackEl.textContent = 'An unexpected error occurred. Please try again.';
                            feedbackEl.className = 'form-feedback error';
                            feedbackEl.style.display = 'block';
                        }
                    } finally {
                        saveBtn.disabled = false;
                        saveBtn.innerHTML = originalBtnText;
                    }
                });
            }
            if (navLogoutBtn) { 
                navLogoutBtn.addEventListener('click', async (e) => {
                    e.preventDefault();
                    try {
                        await fetch('php_processing/logout_process.php');
                        window.location.href = 'index.php';
                    } catch (err) { console.error("Logout failed", err); }
                });
            }
            checkUserStatusAndPopulate();
        });
    </script>
</body>
</html>