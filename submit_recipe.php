<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share Your Recipe - FoodFusion Community</title>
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
                <h1>Share Your Culinary Masterpiece</h1>
                <p class="lead">We're excited to see what you've been cooking! Fill out the details below to add your recipe to the FoodFusion community cookbook.</p>
            </div>
        </header>
        <section class="section section-light" id="submitRecipePageContent">
            <div class="container">
                <div id="authCheckMessageRecipe" style="text-align:center; margin-bottom:30px; display:none;">
                    <p class="lead">You need to be logged in to share a recipe.</p>
                    <button class="btn btn-primary open-join-modal" data-modal-type="login">Login to Continue</button>
                </div>
                <div class="form-container" id="recipeSubmissionFormContainer" style="display:none;"> 
                    <h2>New Recipe Details</h2>
                    <div id="submitRecipeFeedback" class="form-feedback" style="display:none;"></div>
                   <!-- Inside submit_recipe.php -->
<form id="recipeSubmissionForm" action="php_processing/recipe_submit_process.php" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="recipeTitle">Recipe Title <span style="color:var(--wfk-accent-primary);">*</span></label>
        <input type="text" id="recipeTitle" name="recipeTitle" required>
    </div>
    <div class="form-group">
        <label for="recipeDescription">Short Description <span style="color:var(--wfk-accent-primary);">*</span></label>
        <textarea id="recipeDescription" name="recipeDescription" rows="4" required></textarea>
    </div>
    <div class="form-group">
        <label for="prepTime">Prep Time (minutes)</label>
        <input type="number" id="prepTime" name="prepTime" min="0">
    </div>
    <div class="form-group">
        <label for="cookTime">Cook Time (minutes)</label>
        <input type="number" id="cookTime" name="cookTime" min="0">
    </div>
    <div class="form-group">
        <label for="servings">Servings</label>
        <input type="text" id="servings" name="servings" placeholder="e.g., 4-6 servings">
    </div>
    <div class="form-group">
        <label for="cuisineTypeSubmit">Cuisine Type</label>
        <select id="cuisineTypeSubmit" name="cuisine_id">
            <option value="">Select Cuisine</option>
            <option value="1">Italian</option>
            <option value="2">Mexican</option>
            <option value="3">Indian</option>
            <option value="4">Chinese</option>
            <option value="5">American</option>
            <option value="6">French</option>
            <option value="7">Japanese</option>
            <option value="8">Mediterranean</option>
            <option value="9">Thai</option>
            <option value="10">Greek</option>
            <option value="11">Spanish</option>
            <option value="12">Korean</option>
            <option value="13">Vietnamese</option>
            <option value="14">Turkish</option>
            <option value="15">Lebanese</option>
            <option value="16">Moroccan</option>    
            <option value="17">Caribbean</option>
            <option value="18">African</option>
            <option value="19">British</option>
            <option value="20">German</option>
            <option value="21">Russian</option>
            <option value="22">Brazilian</option>
            <option value="23">Argentinian</option>
            <option value="24">Peruvian</option>
            <option value="25">Australian</option>
            <option value="26">Canadian</option>    
            <option value="27">Other</option>
        </select>
    </div>
    <div class="form-group">
        <label for="difficultySubmit">Difficulty</label>
        <select id="difficultySubmit" name="difficulty_id"> <!-- NAME IS difficulty_id -->
            <option value="">Select Difficulty</option>
            <option value="1">Easy</option>
            <option value="2">Medium</option>
            <option value="3">Hard</option>
        </select>
    </div>
    <div class="form-group">
        <label for="recipeIngredients">Ingredients <span style="color:var(--wfk-accent-primary);">*</span></label>
        <textarea id="recipeIngredients" name="recipeIngredients" rows="10" required></textarea>
    </div>
    <div class="form-group">
        <label for="recipeInstructions">Instructions <span style="color:var(--wfk-accent-primary);">*</span></label>
        <textarea id="recipeInstructions" name="recipeInstructions" rows="12" required></textarea>
    </div>
    <div class="form-group">
        <label for="recipeImageUpload">Upload a Photo</label>
        <input type="file" id="recipeImageUpload" name="recipeImage" accept="image/jpeg, image/jpg, image/gif">
    </div>
    <div class="form-group">
        <label for="recipeNotes">Optional: Chef's Notes or Tips</label>
        <textarea id="recipeNotes" name="recipeNotes" rows="4"></textarea>
    </div>
    <div class="form-group text-center">
        <button type="submit" class="btn btn-primary btn-large" id="submitRecipeBtn">Submit My Recipe</button>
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
    const formContainer = document.getElementById('recipeSubmissionFormContainer');
    const authMessage = document.getElementById('authCheckMessageRecipe');
    const recipeForm = document.getElementById('recipeSubmissionForm');
    const feedbackEl = document.getElementById('submitRecipeFeedback');
    const submitBtn = document.getElementById('submitRecipeBtn');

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

    if (recipeForm && submitBtn) {
        recipeForm.addEventListener('submit', async function(event) {
            event.preventDefault();
            const formData = new FormData(recipeForm);
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:10px;"></i> Submitting...';

            if (feedbackEl) feedbackEl.style.display = 'none';

            try {
                const response = await fetch(recipeForm.action, {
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
                    throw new Error(result.message || 'Failed to submit recipe.');
                }

                if (feedbackEl) {
                    feedbackEl.textContent = result.message;
                    feedbackEl.className = 'form-feedback success';
                    feedbackEl.style.display = 'block';
                }
                recipeForm.reset();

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