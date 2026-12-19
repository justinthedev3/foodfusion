<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile - FoodFusion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@400;500;600&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
     <link rel="icon" href="assets/images/logo.png" type="image/png">
    <script src="https://kit.fontawesome.com/443bff8ecd.js" crossorigin="anonymous"></script>
</head>
<body>
        <header class="main-header">
            <div class="container">
                <nav class="main-nav">
                    <a href="index.php" class="logo">Food<span>Fusion</span></a>
                    <ul class="nav-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="recipes.php">Recipes</a></li>
                        <li><a href="community.php">Community</a></li>
                        <li><a href="culinary_resources.php">Resources</a></li>
                        <li><a href="events.php">Events</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                    <div class="nav-auth">
                        <button class="btn btn-outline-primary btn-sm open-join-modal" data-modal-type="login" id="navLoginBtn">Login</button>
                        <button class="btn btn-primary btn-sm open-join-modal" data-modal-type="register" id="navRegisterBtn">Join Us</button>
                        <div class="nav-user-profile" id="navUserProfile" style="display: none; align-items: center; gap: 0.75rem; cursor: pointer;">
                            <img id="navUserAvatar" src="assets/images/avatars/default_avatar.jpg" alt="User Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid var(--color-border);">
                            <span id="navUserName" style="font-family: var(--font-subheading); font-weight: 500; color: var(--text-primary);">User</span>
                        </div>
                        <button class="btn btn-secondary btn-sm" id="navLogoutBtn" style="display:none;">Log out</button>
                    </div>
                    <button class="mobile-nav-toggle" aria-label="Open navigation">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </nav>
            </div>
        </header>
    <main>
        <header class="page-header">
            <div class="container">
                <h1 id="profilePageWelcome">Your FoodFusion Profile</h1>
                <p class="lead">Manage your account details, view your contributions, and update your preferences.</p>
            </div>
        </header>
        <section class="section section-light" id="profilePageContent">
            <div class="container">
                <div id="profileAuthCheckMessage" style="text-align:center; padding: 40px 0; display:none;">
                    <p class="lead" style="font-size:1.4rem;">Access Denied</p>
                    <p>You must be logged in to view your profile. Please login or create an account.</p>
                    <button class="btn btn-primary open-join-modal" data-modal-type="login" style="margin-right:10px;">Login</button>
                    <button class="btn btn-secondary open-join-modal" data-modal-type="register">Register</button>
                </div>
                <div id="profileLoadingIndicator" style="text-align:center; padding: 40px 0;">
                    <p class="lead"><i class="fas fa-spinner fa-spin fa-2x" style="color:var(--color-accent-primary);"></i> Loading your profile...</p>
                </div>
                <div id="userProfileDashboard" style="display:none;">
                    <div class="profile-layout">
                        <aside class="profile-sidebar" style="background:var(--color-bg-secondary); padding:25px; border-radius:var(--border-radius); text-align:center;">
                            <img id="profileUserAvatar" src="images/user-avatar.jpg" alt="Your Avatar" style="width:150px; height:150px; border-radius:50%; margin-bottom:15px; border: 4px solid var(--color-white); box-shadow:var(--box-shadow-subtle);">
                            <h3 id="profileSidebarName" style="margin-bottom:5px;">User Name</h3>
                            <p id="profileSidebarEmail" style="color:var(--color-text-secondary); font-size:0.9em; margin-bottom:20px;">user@example.com</p>
                            <button class="btn btn-sm btn-outline-primary btn-block" id="changeAvatarBtn" style="margin-bottom:10px;">Change Avatar</button>
                            <hr style="border-color: var(--color-border); margin: 20px 0;">
                            <ul style="list-style:none; padding:0; text-align:left;">
                                <li style="margin-bottom:10px;"><a href="#personal-info" class="profile-nav-link active-profile-tab"><i class="fas fa-user-edit" style="margin-right:10px; width:20px;"></i>Edit Profile</a></li>
                                <li style="margin-bottom:10px;"><a href="#my-contributions" class="profile-nav-link"><i class="fas fa-utensils" style="margin-right:10px; width:20px;"></i>My Contributions</a></li>
                                <li style="margin-bottom:10px;"><a href="#saved-recipes" class="profile-nav-link"><i class="fas fa-heart" style="margin-right:10px; width:20px;"></i>Saved Recipes</a></li>
                                <li style="margin-bottom:10px;"><a href="#account-settings" class="profile-nav-link"><i class="fas fa-cog" style="margin-right:10px; width:20px;"></i>Account Settings</a></li>
                            </ul>
                        </aside>
                        <div class="profile-main-content">
                            <div class="profile-tab-content active-profile-tab-content" id="personal-info">
                                <div class="form-container" style="box-shadow: none; padding:0;">
                                    <h2>Personal Information</h2>
                                    <p>Keep your personal details up to date.</p>
                                    <div id="profileUpdateFeedback" class="form-feedback" style="display:none;"></div>
                                    <form id="profileUpdateForm" action="php_processing/profile_update_process.php" method="POST">
                                        <div class="form-group">
                                            <label for="profileFirstName">First Name</label>
                                            <input type="text" id="profileFirstName" name="firstName" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="profileLastName">Last Name</label>
                                            <input type="text" id="profileLastName" name="lastName" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="profileUserEmailDisplay">Email (cannot be changed)</label>
                                            <input type="email" id="profileUserEmailDisplay" name="email_display" readonly disabled style="background-color:var(--color-bg-secondary); cursor:not-allowed;">
                                        </div>
                                        <hr style="margin: 30px 0;">
                                        <h3>Change Password (Optional)</h3>
                                        <div class="form-group">
                                            <label for="profileCurrentPassword">Current Password</label>
                                            <input type="password" id="profileCurrentPassword" name="currentPassword" placeholder="Enter current password to change">
                                        </div>
                                        <div class="form-group">
                                            <label for="profileNewPassword">New Password</label>
                                            <input type="password" id="profileNewPassword" name="newPassword" placeholder="Minimum 8 characters">
                                        </div>
                                        <div class="form-group">
                                            <label for="profileConfirmPassword">Confirm New Password</label>
                                            <input type="password" id="profileConfirmPassword" name="confirmPassword" placeholder="Re-enter new password">
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-block" id="updateProfileSubmitBtn">Update Profile</button>
                                    </form>
                                </div>
                            </div>
                            <div class="profile-tab-content" id="my-contributions" style="display:none;">
                                <h2>Your Culinary Contributions</h2>
                                <p>Recipes and tips you've shared with the FoodFusion community.</p>
                                <div id="userContributionsListContainer" class="card-grid">
                                    <p>Loading your contributions...</p>
                                </div>
                                <a href="submit_recipe.php" class="btn btn-secondary" style="margin-top:20px;">+ Add New Recipe</a>
                            </div>
                            <div class="profile-tab-content" id="saved-recipes" style="display:none;">
                                <h2>Your Saved Favorites</h2>
                                <p>Quickly access recipes you've saved for later.</p>
                                <div id="userSavedRecipesListContainer" class="card-grid">
                                    <p>Loading your saved recipes...</p>
                                </div>
                            </div>
                            <div class="profile-tab-content" id="account-settings" style="display:none;">
                                <h2>Account Settings</h2>
                                <p>Manage your notification preferences and other account settings.</p>
                                <div class="form-container" style="box-shadow: none; padding:0;">
                                    <form id="accountSettingsForm">
                                        <h4>Notification Preferences</h4>
                                        <div class="form-group" style="display:flex; align-items:center;">
                                            <input type="checkbox" id="emailNotifications" name="emailNotifications" style="width:auto; margin-right:10px;" checked>
                                            <label for="emailNotifications" style="margin-bottom:0;">Receive email notifications for new comments on your posts.</label>
                                        </div>
                                         <div class="form-group" style="display:flex; align-items:center;">
                                            <input type="checkbox" id="newsletterSub" name="newsletterSub" style="width:auto; margin-right:10px;">
                                            <label for="newsletterSub" style="margin-bottom:0;">Subscribe to FoodFusion weekly newsletter.</label>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Save Settings</button>
                                        <hr style="margin:30px 0;">
                                        <h4>Danger Zone</h4>
                                        <button type="button" class="btn" id="deleteAccountBtn" style="background-color:#dc3545; color:white;">Delete My Account</button>
                                        <small style="display:block; margin-top:10px; color:var(--color-text-secondary);">This action is irreversible and will permanently delete all your data.</small>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </section>
    </main>
    <footer class="main-footer">
        <div class="container">
            <a href="index.php" class="footer-logo">Food<span>Fusion</span></a>
            <p class="footer-tagline">Your daily sprinkle of culinary joy.</p>
            <div class="footer-nav-links">
                <a href="about.php">About Us</a>
                <a href="contact.php">Contact</a>
                <a href="privacy_policy.php">Privacy Policy</a>
                <a href="cookie_policy.php">Cookie Policy</a>
                <a href="terms_of_service.php">Terms of Service</a>
            </div>
            <div>
                <h3 class="footer-title">Follow Us</h3>
                  <div class="social-links">
                    <a href="#" class="social-link">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link">
                      <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link">
                      <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link">
                      <i class="fab fa-pinterest"></i>
                    </a>
                  </div>
              </div>
           <p class="footer-copyright">© <span id="currentYear"></span> FoodFusion. All Rights Reserved. Crafted with <span style="color: var(--color-accent-primary);">❤</span>. <br> Developed by Justin Boakye-Yiadom.</p>
        </div>
    </footer>
    <div class="modal-overlay" id="joinUsModalOverlay">
        <div class="modal-content">
            <button class="modal-close-btn" id="closeJoinModalBtn" aria-label="Close modal">×</button>
            <h2 id="modalTitle" class="text-center">Join FoodFusion</h2>
            <form id="modalForm" method="POST"
                  data-register-action="php_processing/register_process.php"
                  data-login-action="php_processing/login_process.php">
                <div class="form-group" data-form-type="register">
                    <label for="modalFirstName">First Name</label>
                    <input type="text" id="modalFirstName" name="firstName">
                </div>
                <div class="form-group" data-form-type="register">
                    <label for="modalLastName">Last Name</label>
                    <input type="text" id="modalLastName" name="lastName">
                </div>
                <div class="form-group" data-form-type="common">
                    <label for="modalEmail">Email Address</label>
                    <input type="email" id="modalEmail" name="email">
                </div>
                <div class="form-group" data-form-type="common">
                    <label for="modalPassword">Password</label>
                    <input type="password" id="modalPassword" name="password">
                </div>
                <button type="submit" class="btn btn-primary btn-block" id="modalSubmitButton">Create Account</button>
                <p class="modal-form-footer-text" data-form-type="register">By registering, you agree to our Privacy Policy and Terms of Service.</p>
                <p class="modal-form-footer-text">
                    <span data-form-type="register" id="registerFooterText">Already have an account? <a href="#" id="switchToLogin">Login here</a></span>
                    <span data-form-type="login" id="loginFooterText" style="display:none;">Don't have an account? <a href="#" id="switchToRegister">Register here</a></span>
                </p>
            </form>
        </div>
    </div>
    <div class="cookie-consent" id="cookieConsentBanner">
        <p>We use cookies to enhance your browsing experience, serve personalized ads or content, and analyze our traffic. By clicking "Accept All", you consent to our use of cookies. <a href="#">Read our Cookie Policy</a>.</p>
        <button class="btn btn-sm" id="acceptCookiesBtn">Accept All</button>
    </div>
 
    <script src="script.js"></script>
    <script>
        // Specific JS for Profile Page
        document.addEventListener('DOMContentLoaded', async function() {
            const authCheckMessageEl = document.getElementById('profileAuthCheckMessage');
            const loadingIndicatorEl = document.getElementById('profileLoadingIndicator');
            const userProfileDashboardEl = document.getElementById('userProfileDashboard');
            const profileUpdateFormEl = document.getElementById('profileUpdateForm');
            const profileUpdateFeedbackEl = document.getElementById('profileUpdateFeedback');
            // Elements for populating data
            const profilePageWelcomeEl = document.getElementById('profilePageWelcome');
            const profileSidebarNameEl = document.getElementById('profileSidebarName');
            const profileSidebarEmailEl = document.getElementById('profileSidebarEmail');
            const profileUserAvatarEl = document.getElementById('profileUserAvatar');
            const profileFirstNameInputEl = document.getElementById('profileFirstName');
            const profileLastNameInputEl = document.getElementById('profileLastName');
            const profileUserEmailDisplayEl = document.getElementById('profileUserEmailDisplay');
            // Add IDs for username, bio, location, website if those fields are in profile.phpform
            // const profileUsernameInputEl = document.getElementById('profileUsername');
            // const profileBioTextareaEl = document.getElementById('profileBio');
            async function fetchUserAuthStatus() {
                try {
                    const response = await fetch('php_api/auth_status.php');
                    if (!response.ok) {
                        console.error("Auth status check failed with status:", response.status);
                        return { loggedIn: false, message: "Auth check failed." };
                    }
                    return await response.json();
                } catch (error) {
                    console.error("Error fetching auth status:", error);
                    return { loggedIn: false, message: "Network error during auth check." };
                }
            }
            async function fetchUserProfileData() {
                try {
                    const response = await fetch('php_api/get_user_profile.php');
                     if (!response.ok) {
                        console.error("Get profile data failed with status:", response.status);
                        const errorData = await response.text(); // Get raw text if not JSON
                        console.error("Error response body:", errorData);
                        return { success: false, message: `Failed to fetch profile (Status: ${response.status})` };
                    }
                    return await response.json();
                } catch (error) {
                    console.error("Error fetching user profile data:", error);
                    return { success: false, message: "Network error fetching profile data." };
                }
            }
            function populateProfilePage(userData) {
                if (profilePageWelcomeEl) profilePageWelcomeEl.textContent = `Welcome, ${userData.firstName || 'User'}!`;
                if (profileSidebarNameEl) profileSidebarNameEl.textContent = `${userData.firstName || ''} ${userData.lastName || ''}`.trim();
                if (profileSidebarEmailEl) profileSidebarEmailEl.textContent = userData.email;
                if (profileUserAvatarEl) {
                    profileUserAvatarEl.src = userData.avatar_url || 'assets/images/avatars/default_avatar.jpg';
                    profileUserAvatarEl.alt = `${userData.firstName || 'User'}'s Avatar`;
                }
                // Populate form fields in 'personal-info' tab
                if (profileFirstNameInputEl) profileFirstNameInputEl.value = userData.firstName || '';
                if (profileLastNameInputEl) profileLastNameInputEl.value = userData.lastName || '';
                if (profileUserEmailDisplayEl) profileUserEmailDisplayEl.value = userData.email || '';
             
            }

             // Containers for dynamic content
        const contributionsContainer = document.getElementById('userContributionsListContainer');
        const savedRecipesContainer = document.getElementById('userSavedRecipesListContainer');

        // --- Helper Function ---
        function escapeHTML(str) {
            if (!str) return '';
            return str.toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#39;");
        }

        // --- Card Rendering Functions ---
        function createRecipeCard(recipe) {
            const card = document.createElement('div');
            card.className = 'card';
            card.innerHTML = `
                <a href="recipe_single.php?id=${recipe.id}" class="card-image">
                    <img src="${escapeHTML(recipe.image_url)}" alt="${escapeHTML(recipe.title)}">
                </a>
                <div class="card-content">
                    <h3><a href="recipe_single.php?id=${recipe.id}" style="color:inherit;">${escapeHTML(recipe.title)}</a></h3>
                    <div class="card-footer">
                        <span class="card-meta"><i class="fas fa-tag"></i> ${escapeHTML(recipe.cuisine_name || 'N/A')}</span>
                        <span style="font-size:0.9em; color:var(--wfk-accent-highlight);"><i class="fas fa-star"></i> ${parseFloat(recipe.average_rating || 0).toFixed(1)}</span>
                    </div>
                </div>
            `;
            return card;
        }

        function createContributionCard(post) {
            const card = document.createElement('div');
            card.className = 'card';
            let statusBadge = '';
            if (!post.is_approved) {
                statusBadge = '<span style="background:var(--wfk-accent-highlight); color:#555; font-size:0.7rem; padding:3px 8px; border-radius:4px; font-weight:600;">Pending Approval</span>';
            }
            card.innerHTML = `
                ${post.image_url ? `<a href="community_post_single.php?id=${post.id}" class="card-image"><img src="${escapeHTML(post.image_url)}" alt="${escapeHTML(post.title)}"></a>` : ''}
                <div class="card-content">
                    <span class="card-meta">${escapeHTML(post.post_type)}</span>
                    <h3><a href="community_post_single.php?id=${post.id}" style="color:inherit;">${escapeHTML(post.title)}</a></h3>
                    <p>${escapeHTML(post.content_snippet)}</p>
                    <div class="card-footer" style="display:flex; justify-content:space-between; align-items:center;">
                        ${statusBadge}
                        <span style="font-size:0.85em; color:var(--wfk-text-secondary);"><i class="far fa-thumbs-up"></i> ${post.like_count}</span>
                    </div>
                </div>
            `;
            return card;
        }

        // --- Data Fetching Functions ---
        async function fetchUserContributions() {
            if (!contributionsContainer) return;
            try {
                const response = await fetch('php_api/get_user_contributions.php');
                const data = await response.json();
                contributionsContainer.innerHTML = ''; // Clear loading message
                if (data.success && data.contributions && data.contributions.length > 0) {
                    data.contributions.forEach(post => {
                        contributionsContainer.appendChild(createContributionCard(post));
                    });
                } else {
                    contributionsContainer.innerHTML = "<p style=\"grid-column: 1 / -1; text-align:center;\">You haven't made any contributions yet. Share a recipe or tip to get started!</p>";
                }
            } catch (error) {
                console.error("Failed to fetch contributions:", error);
                contributionsContainer.innerHTML = '<p style="grid-column: 1 / -1; text-align:center; color:var(--wfk-error);">Could not load your contributions.</p>';
            }
        }

        async function fetchUserSavedRecipes() {
            if (!savedRecipesContainer) return;
            try {
                const response = await fetch('php_api/get_user_favorites.php');
                const data = await response.json();
                savedRecipesContainer.innerHTML = ''; // Clear loading message
                if (data.success && data.recipes && data.recipes.length > 0) {
                    data.recipes.forEach(recipe => {
                        savedRecipesContainer.appendChild(createRecipeCard(recipe));
                    });
                } else {
                    savedRecipesContainer.innerHTML = "<p style=\"grid-column: 1 / -1; text-align:center;\">You haven't saved any favorite recipes yet. Start exploring!</p>";
                }
            } catch (error) {
                console.error("Failed to fetch saved recipes:", error);
                savedRecipesContainer.innerHTML = '<p style="grid-column: 1 / -1; text-align:center; color:var(--wfk-error);">Could not load your saved recipes.</p>';
            }
        }

            async function initializeProfilePage() {
                if(loadingIndicatorEl) loadingIndicatorEl.style.display = 'block';
                if(userProfileDashboardEl) userProfileDashboardEl.style.display = 'none';
                if(authCheckMessageEl) authCheckMessageEl.style.display = 'none';
                const authStatus = await fetchUserAuthStatus();
                if (!authStatus.loggedIn) {
                    if(loadingIndicatorEl) loadingIndicatorEl.style.display = 'none';
                    if(authCheckMessageEl) authCheckMessageEl.style.display = 'block'; // Show the "Access Denied" message
                    // The "Login" button in authCheckMessageEl should already trigger the modal via main script.js
                    return;
                }
                // User is logged in. Check if profile needs initial customization.
                // authStatus.userInfo should contain profile_customized_once
                if (authStatus.userInfo && authStatus.userInfo.profile_customized_once === false) {
                    // Redirect to customize profile page
                    window.location.href = 'customize_profile.php';
                    return; // Stop further execution on this page
                }
                // User is logged in and profile has been customized (or customization is not mandatory before viewing profile)
                // Fetch detailed profile data
                const profileDataResponse = await fetchUserProfileData();
                if (profileDataResponse.success && profileDataResponse.profile) {
                    populateProfilePage(profileDataResponse.profile);
                      // *** NEW PART: Fetch data for the tabs ***
                        fetchUserContributions();
                        fetchUserSavedRecipes();
                    if(loadingIndicatorEl) loadingIndicatorEl.style.display = 'none';
                    if(userProfileDashboardEl) userProfileDashboardEl.style.display = 'grid'; // Or 'block' depending on your CSS
                } else {
                    if(loadingIndicatorEl) loadingIndicatorEl.style.display = 'none';
                    if(authCheckMessageEl) {
                        authCheckMessageEl.innerHTML = `<p class="lead">Error Loading Profile</p><p>${profileDataResponse.message || 'Could not load your profile data. Please try again.'}</p>`;
                        authCheckMessageEl.style.display = 'block';
                    }
                }
            }
            // Tab navigation for profile sections (Keep your existing tab logic here)
            const profileNavLinks = document.querySelectorAll('.profile-nav-link');
            const profileTabContents = document.querySelectorAll('.profile-tab-content');
            if (profileNavLinks.length > 0 && profileTabContents.length > 0) {
                profileNavLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        profileNavLinks.forEach(nav => nav.classList.remove('active-profile-tab'));
                        profileTabContents.forEach(content => content.classList.remove('active-profile-tab-content')); // Ensure correct class for hiding
                        profileTabContents.forEach(content => content.style.display = 'none'); // Direct hide
                        this.classList.add('active-profile-tab');
                        const activeTabId = this.getAttribute('href').substring(1);
                        const activeTabContent = document.getElementById(activeTabId);
                        if(activeTabContent) {
                            activeTabContent.classList.add('active-profile-tab-content');
                            activeTabContent.style.display = 'block'; // Direct show
                        }
                    });
                });
                // Activate the first tab by default if needed
                if(profileNavLinks[0]) profileNavLinks[0].click();
            }
            // Profile Update Form Submission (Keep your existing logic for this)
            if (profileUpdateFormEl) {
                profileUpdateFormEl.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    const formData = new FormData(profileUpdateFormEl);
                    const submitBtn = document.getElementById('updateProfileSubmitBtn');
                    const originalBtnText = submitBtn.textContent;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:5px;"></i> Updating...';
                    if(profileUpdateFeedbackEl) profileUpdateFeedbackEl.style.display = 'none';
                    try {
                        const response = await fetch(profileUpdateFormEl.action, {
                            method: 'POST',
                            body: formData
                        });
                        const result = await response.json();
                        if(profileUpdateFeedbackEl) {
                            profileUpdateFeedbackEl.textContent = result.message;
                            profileUpdateFeedbackEl.className = 'form-feedback ' + (result.success ? 'success' : 'error');
                            profileUpdateFeedbackEl.style.display = 'block';
                        }
                        if (result.success) {
                            // Optionally update displayed name if changed and if backend returns it
                            if(result.updatedUser && result.updatedUser.firstName && profileSidebarNameEl) {
                                profileSidebarNameEl.textContent = `${result.updatedUser.firstName} ${result.updatedUser.lastName || ''}`.trim();
                            }
                            if(result.updatedUser && result.updatedUser.avatarUrl && profileUserAvatarEl){
                                profileUserAvatarEl.src = result.updatedUser.avatarUrl;
                            }
                            // Clear password fields after attempt
                            if(document.getElementById('profileCurrentPassword')) document.getElementById('profileCurrentPassword').value = '';
                            if(document.getElementById('profileNewPassword')) document.getElementById('profileNewPassword').value = '';
                            if(document.getElementById('profileConfirmPassword')) document.getElementById('profileConfirmPassword').value = '';
                        }
                    } catch (error) {
                        console.error("Profile update error:", error);
                        if(profileUpdateFeedbackEl) {
                            profileUpdateFeedbackEl.textContent = 'An error occurred. Please try again.';
                            profileUpdateFeedbackEl.className = 'form-feedback error';
                            profileUpdateFeedbackEl.style.display = 'block';
                        }
                    } finally {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalBtnText;
                    }
                });
            }
            // Delete Account Button (Keep your existing logic for this)
            const deleteAccountBtn = document.getElementById('deleteAccountBtn');
            if(deleteAccountBtn) {
                deleteAccountBtn.addEventListener('click', function() {
                    if(confirm("Are you absolutely sure you want to delete your account? This action is permanent and cannot be undone.")) {
                        if(confirm("Second confirmation: All your recipes, comments, and profile data will be erased. Proceed?")) {
                            // Proceed with AJAX call to php_processing/delete_account_process.php
                            // fetch('php_processing/delete_account_process.php', { method: 'POST' })
                            // .then(response => response.json())
                            // .then(result => {
                            //     if(result.success) {
                            //         alert("Account deleted successfully.");
                            //         window.location.href = 'php_processing/logout_process.php'; // Force logout
                            //     } else {
                            //         alert("Error deleting account: " + result.message);
                            //     }
                            // })
                            // .catch(err => alert("Error: " + err));
                            alert("Account deletion initiated (conceptual - backend not fully implemented here).");
                        }
                    }
                });
            }
            // Initialize the page
            initializeProfilePage();
        });
    </script>
</body>
</html>