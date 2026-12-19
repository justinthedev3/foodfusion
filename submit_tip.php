<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share a Culinary Tip - FoodFusion Community</title>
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
                <h1>Share Your Culinary Wisdom</h1>
                <p class="lead">Have a brilliant kitchen hack, a time-saving tip, or a unique culinary insight? Share it with the FoodFusion community!</p>
            </div>
        </header>
        <section class="section section-light" id="submitTipPageContent">
            <div class="container">
                 <div id="authCheckMessageTip" style="text-align:center; margin-bottom:30px; display:none;">
                    <p class="lead">You need to be logged in to share a tip.</p>
                    <button class="btn btn-primary open-join-modal" data-modal-type="login">Login to Continue</button>
                </div>
                <div class="form-container" id="tipSubmissionFormContainer" style="display:none;">
                    <h2>New Culinary Tip or Hack</h2>
                    <div id="submitTipFeedback" class="form-feedback" style="display:none;"></div>
                    <form id="tipSubmissionForm" action="php_processing/tip_submit_process.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="tipTitle">Tip Title / Headline <span style="color:var(--wfk-accent-primary);">*</span></label>
                            <input type="text" id="tipTitle" name="tipTitle" required>
                        </div>
                        <div class="form-group">
                            <label for="tipContent">Your Tip / Explanation <span style="color:var(--wfk-accent-primary);">*</span></label>
                            <textarea id="tipContent" name="tipContent" rows="8" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="tipCategory">Category (Optional)</label>
                            <select id="tipCategory" name="tipCategory">
                                <option value="">Select a Category</option>
                                <option value="Kitchen Hack">Kitchen Hack</option>
                                <option value="Cooking Technique">Cooking Technique</option>
                                <option value="Ingredient Tip">Ingredient Tip</option>
                                <option value="Food Storage">Food Storage</option>
                                <option value="Culinary Experience">Culinary Experience</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tipImageUpload">Relevant Image (Optional)</label>
                            <input type="file" id="tipImageUpload" name="tipImage" accept="image/jpeg, image/jpg, image/gif">
                            <small>Max file size: 2MB.</small>
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary btn-large" id="submitTipBtn">Share My Tip</button>
                        </div>
                    </form>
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
document.addEventListener('DOMContentLoaded', async function() {
    const formContainer = document.getElementById('tipSubmissionFormContainer');
    const authMessage = document.getElementById('authCheckMessageTip');
    const tipForm = document.getElementById('tipSubmissionForm');
    const feedbackEl = document.getElementById('submitTipFeedback');
    const submitBtn = document.getElementById('submitTipBtn');

    try {
        const authRes = await fetch('php_api/auth_status.php', { credentials: 'include' });
        const authData = await authRes.json();

        if (authData.loggedIn) {
            if (formContainer) formContainer.style.display = 'block';
            if (authMessage) authMessage.style.display = 'none';
        } else {
            if (formContainer) formContainer.style.display = 'none';
            if (authMessage) authMessage.style.display = 'block';
            return;
        }
    } catch (err) {
        if (formContainer) formContainer.style.display = 'none';
        if (authMessage) authMessage.style.display = 'block';
        return;
    }

    if (tipForm && submitBtn) {
        tipForm.addEventListener('submit', async function(event) {
            event.preventDefault();
            const formData = new FormData(tipForm);
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:10px;"></i> Sharing...';

            if (feedbackEl) feedbackEl.style.display = 'none';

            try {
                const response = await fetch(tipForm.action, {
                    method: 'POST',
                    body: formData,
                    credentials: 'include'
                });
                const responseText = await response.text();
                let result = null;
                try {
                    result = JSON.parse(responseText);
                } catch (e) {
                    result = null;
                }

                if (!result) {
                    throw new Error('Server returned an unexpected response.');
                }

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Failed to submit tip.');
                }

                if (feedbackEl) {
                    feedbackEl.textContent = result.message;
                    feedbackEl.className = 'form-feedback success';
                    feedbackEl.style.display = 'block';
                }
                tipForm.reset();

                setTimeout(() => {
                    window.location.href = result.redirect_url || 'profile.php#my-contributions';
                }, 1200);
            } catch (error) {
                if (feedbackEl) {
                    feedbackEl.textContent = error.message;
                    feedbackEl.className = 'form-feedback error';
                    feedbackEl.style.display = 'block';
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            }
        });
    }
});
</script>
</body>
</html>