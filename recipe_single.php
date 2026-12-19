<?php
require_once 'php_includes/config.php';

$recipe_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$recipe = null;
$page_title = "Recipe Not Found";

// This PHP variable will now control what the user sees
$isUserLoggedIn = is_logged_in(); // Use the function from functions.php

if ($recipe_id) {
    try {
        $sql = "SELECT r.*, 
                       c.name as cuisine_name, 
                       d.name as difficulty_name,
                       u.first_name as author_first_name,
                       u.last_name as author_last_name
                FROM recipes r
                LEFT JOIN cuisines c ON r.cuisine_id = c.id
                LEFT JOIN difficulties d ON r.difficulty_id = d.id
                LEFT JOIN users u ON r.user_id = u.id
                WHERE r.id = :recipe_id AND r.is_published = TRUE";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':recipe_id', $recipe_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $recipe = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($recipe) {
            $page_title = escape_html($recipe['title']);
        };

    } catch (PDOException $e) {
        error_log("Error fetching recipe (ID: $recipe_id): " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - FoodFusion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
     <link rel="icon" href="assets/images/logo.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
        <?php if ($recipe): ?>
            
            <header class="page-header">
                <div class="container">
                    <h1><?php echo escape_html($recipe['title']); ?></h1>
                    <?php if (!empty($recipe['author_first_name'])): ?>
                        <p class="lead">A delicious recipe by <?php echo escape_html($recipe['author_first_name'] . ' ' . $recipe['author_last_name']); ?></p>
                    <?php elseif (!empty($recipe['description'])): ?>
                        <p class="lead"><?php echo escape_html($recipe['description']); ?></p>
                    <?php endif; ?>
                </div>
            </header>

            <section class="section section-light">
                <div class="container">
                    <div style="max-width: 900px; margin: 0 auto;">
                        <!-- Recipe Details (Image, Quick Info, Ingredients, Instructions) -->
                        <div class="recipe-hero-image-container" style="margin-bottom: 30px;">
                            <img src="<?php echo escape_html($recipe['image_url'] ?? 'assets/images/placeholder_recipe.jpg'); ?>" alt="<?php echo escape_html($recipe['title']); ?>" style="width: 100%; border-radius: var(--border-radius-large); box-shadow: var(--shadow-strong);">
                        </div>
                        <div class="recipe-quick-info" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 15px; background-color: var(--wfk-bg-secondary); padding: 20px; border-radius: var(--border-radius-large); margin-bottom: 40px; text-align: center;">
                            <div>
                                <strong style="display:block; font-family:var(--font-heading); font-size:0.9rem; color:var(--wfk-text-secondary); text-transform:uppercase;">Prep Time</strong>
                                <span><?php echo escape_html($recipe['prep_time_minutes'] ?? 'N/A'); ?> mins</span>
                            </div>
                            <div>
                                <strong style="display:block; font-family:var(--font-heading); font-size:0.9rem; color:var(--wfk-text-secondary); text-transform:uppercase;">Cook Time</strong>
                                <span><?php echo escape_html($recipe['cook_time_minutes'] ?? 'N/A'); ?> mins</span>
                            </div>
                            <div>
                                <strong style="display:block; font-family:var(--font-heading); font-size:0.9rem; color:var(--wfk-text-secondary); text-transform:uppercase;">Servings</strong>
                                <span><?php echo escape_html($recipe['servings'] ?? 'N/A'); ?></span>
                            </div>
                            <div>
                                <strong style="display:block; font-family:var(--font-heading); font-size:0.9rem; color:var(--wfk-text-secondary); text-transform:uppercase;">Difficulty</strong>
                                <span><?php echo escape_html($recipe['difficulty_name'] ?? 'N/A'); ?></span>
                            </div>
                             <div>
                                <strong style="display:block; font-family:var(--font-heading); font-size:0.9rem; color:var(--wfk-text-secondary); text-transform:uppercase;">Cuisine</strong>
                                <span><?php echo escape_html($recipe['cuisine_name'] ?? 'N/A'); ?></span>
                            </div>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr; gap: 40px;">
                            <div class="recipe-ingredients-list" style="background: var(--wfk-white); padding: 30px; border-radius: var(--border-radius-large); border:1px solid var(--wfk-border);">
                                <h3><i class="fas fa-shopping-basket" style="margin-right: 10px; color:var(--wfk-accent-primary);"></i>Ingredients</h3>
                                <ul style="list-style: none; padding-left: 0;">
                                    <?php
                                        $ingredients = explode("\n", trim($recipe['ingredients_text']));
                                        foreach ($ingredients as $index => $ingredient) {
                                            if (!empty(trim($ingredient))) {
                                                $checkbox_id = "ing-" . $recipe_id . "-" . $index;
                                                echo '<li style="padding: 8px 0; border-bottom: 1px dashed var(--wfk-border);"><input type="checkbox" id="' . $checkbox_id . '" style="margin-right:10px;"> <label for="' . $checkbox_id . '">' . escape_html(trim($ingredient)) . '</label></li>';
                                            }
                                        }
                                    ?>
                                </ul>
                            </div>
                            <div class="recipe-instructions-steps">
                                <h3><i class="fas fa-list-ol" style="margin-right: 10px; color:var(--wfk-accent-primary);"></i>Instructions</h3>
                                <ol style="padding-left: 20px;">
                                    <?php
                                        $instructions = explode("\n", trim($recipe['instructions_text']));
                                        foreach ($instructions as $step) {
                                            if (!empty(trim($step))) {
                                                echo '<li style="margin-bottom: 1.5em; padding-left: 10px;">' . nl2br(escape_html(trim($step))) . '</li>';
                                            }
                                        }
                                    ?>
                                </ol>
                            </div>
                        </div>
                        <?php if (!empty($recipe['notes'])): ?>
                        <div id="recipeNotesSection" style="margin-top: 40px; padding: 25px; border-radius:var(--border-radius-large); background-color: var(--wfk-bg-secondary);">
                             <h3><i class="fas fa-lightbulb" style="margin-right: 10px; color:var(--wfk-accent-primary);"></i>Chef's Notes & Tips</h3>
                             <p style="margin-bottom:0;"><?php echo nl2br(escape_html($recipe['notes'])); ?></p>
                        </div>
                        <?php endif; ?>
                        <div class="recipe-actions" style="margin-top: 40px; text-align:center; padding-top:30px; border-top: 1px solid var(--wfk-border);">
                            <button class="btn btn-secondary" onclick="window.print();"><i class="fas fa-print" style="margin-right: 8px;"></i> Print Recipe</button>
                            <button class="btn btn-primary" id="saveToFavoritesBtn" style="margin-left:15px;" data-recipe-id="<?php echo $recipe_id; ?>"><i class="far fa-heart" style="margin-right: 8px;"></i> Save to Favorites</button>
                        </div>

                        <!-- Comments/Reviews Section -->
                        <div class="comments-section" style="margin-top: 60px; padding-top:40px; border-top: 2px solid var(--wfk-accent-primary);">
                            <h2>Community Reviews & Discussion (<span id="commentCount">0</span>)</h2>
                            
                            <div id="commentFormWrapper" class="form-container" style="margin-top:20px; padding:30px; background-color: var(--wfk-bg-secondary); box-shadow:none;">
                                
                                <?php if ($isUserLoggedIn): ?>
                                    <!-- Show the Form if Logged In -->
                                    <h3>Leave a Review</h3>
                                            <div id="commentFormFeedback" class="form-feedback" style="display:none;"></div>
                                            <form id="newCommentForm" action="php_processing/submit_recipe_comment.php" method="POST">
                                                <input type="hidden" name="recipe_id" value="<?php echo escape_html($recipe['id']); ?>">
                                                <div class="form-group">
                                                    <label for="commentRating">Your Rating (Optional)</label>
                                                    <select name="rating" id="commentRating">
                                                        <option value="">No Rating</option>
                                                        <option value="5">★★★★★ Excellent</option>
                                                        <option value="4">★★★★☆ Great</option>
                                                        <option value="3">★★★☆☆ Good</option>
                                                        <option value="2">★★☆☆☆ Fair</option>
                                                        <option value="1">★☆☆☆☆ Poor</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="commentText">Your Comment</label>
                                                    <textarea name="comment_text" id="commentText" rows="4" required placeholder="Share your thoughts, tips, or variations..."></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Post Review</button>
                                            </form>

                                <?php else: ?>
                                    <!-- Show the Login Prompt if Not Logged In -->
                                    <p id="loginToCommentPrompt" style="text-align:center; margin: 0;">
                                        Please <a href="#" class="open-join-modal" data-modal-type="login">login</a> or <a href="#" class="open-join-modal" data-modal-type="register">register</a> to post a review.
                                    </p>
                                <?php endif; ?>

                            </div>
                            
                            <div id="commentsListContainer" style="margin-top: 30px;">
                                <p style="text-align:center; padding: 20px; color:var(--wfk-text-secondary);"><i class="fas fa-spinner fa-spin"></i> Loading comments...</p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        
        <?php else: ?>
            <section class="section section-light text-center">
                <div class="container">
                    <div style="max-width: 600px; margin: 40px auto;">
                        <i class="fas fa-search-minus fa-4x" style="color: var(--wfk-accent-primary); margin-bottom:20px;"></i>
                        <h2>Oops! Recipe Not Found</h2>
                        <p class="lead">We're sorry, but the recipe you're looking for could not be found.</p>
                        <a href="recipes.php" class="btn btn-primary">Return to Recipe Collection</a>
                    </div>
                </div>
            </section>
        <?php endif; ?>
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
            <h2 id="modalTitle" class="text-center">Join <a href="index.php" class="logo">Food<span>Fusion</span></a></h2> 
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
        // Specific JS for Recipe Single Page
        document.addEventListener('DOMContentLoaded', function() {
            const recipeId = <?php echo $recipe ? json_encode((int)$recipe['id']) : 'null'; ?>;
            if (!recipeId) return;

            const saveToFavoritesBtn = document.getElementById('saveToFavoritesBtn');
            const favoritesIcon = saveToFavoritesBtn ? saveToFavoritesBtn.querySelector('i') : null;
            const commentsContainer = document.getElementById('commentsListContainer');
            const newCommentForm = document.getElementById('newCommentForm');
            const feedbackEl = document.getElementById('commentFormFeedback');
            const commentCountSpan = document.getElementById('commentCount');
            
            let isFavoritedByUser = false;

              // --- Toast Notification Function (re-included for self-containment) ---
        function showToast(message, type = 'info') {
            const existingToast = document.querySelector('.toast-notification');
            if (existingToast) existingToast.remove();
            
            const toast = document.createElement('div');
            toast.className = `toast-notification ${type}`;
            let iconClass = 'fas fa-info-circle';
            if (type === 'liked') iconClass = 'fas fa-heart';
            if (type === 'unliked') iconClass = 'far fa-heart';
            toast.innerHTML = `<i class="${iconClass}"></i> ${message}`;
            document.body.appendChild(toast);

            setTimeout(() => toast.classList.add('show'), 100);
            setTimeout(() => {
                toast.classList.remove('show');
                toast.addEventListener('transitionend', () => toast.remove());
            }, 3000);
        }
        
        // --- Favorites Button Functionality ---
        async function checkInitialFavoriteStatus() {
            try {
                const response = await fetch(`php_api/check_favorite_status.php?recipe_id=${recipeId}`);
                const data = await response.json();
                if (data.success) {
                    isFavoritedByUser = data.favorited;
                    updateFavoriteButtonUI();
                }
            } catch (error) {
                console.error("Could not check favorite status:", error);
            }
        }

        function updateFavoriteButtonUI() {
            if (!saveToFavoritesBtn || !favoritesIcon) return;
            if (isFavoritedByUser) {
                favoritesIcon.classList.remove('far'); // Outline
                favoritesIcon.classList.add('fas');   // Solid
                saveToFavoritesBtn.innerHTML = `<i class="fas fa-heart" style="margin-right: 8px;"></i> Saved to Favorites`;
            } else {
                favoritesIcon.classList.remove('fas');
                favoritesIcon.classList.add('far');
                saveToFavoritesBtn.innerHTML = `<i class="far fa-heart" style="margin-right: 8px;"></i> Save to Favorites`;
            }
        }

        if (saveToFavoritesBtn) {
            saveToFavoritesBtn.addEventListener('click', async function() {
                const authResponse = await fetch('php_api/auth_status.php');
                const authData = await authResponse.json();

                if (!authData.loggedIn) {
                    alert("Please login to save recipes to your favorites.");
                    if(typeof openModal === 'function') openModal('login');
                    return;
                }

                saveToFavoritesBtn.disabled = true;
                const formData = new FormData();
                formData.append('recipe_id', recipeId);

                try {
                    const response = await fetch('php_processing/toggle_recipe_favorite.php', {
                        method: 'POST',
                        body: formData
                    });
                    const result = await response.json();

                    if (result.success) {
                        isFavoritedByUser = result.favorited;
                        updateFavoriteButtonUI();
                        if (isFavoritedByUser) {
                            showToast('Recipe saved to your favorites!', 'liked');
                        } else {
                            showToast('Recipe removed from favorites.', 'unliked');
                        }
                    } else {
                        alert(result.message);
                    }
                } catch (error) {
                    console.error("Error toggling favorite:", error);
                    alert("An error occurred. Please try again.");
                } finally {
                    saveToFavoritesBtn.disabled = false;
                }
            });
        }

            function escapeHTML(str) {
                if (str === null || str === undefined) return '';
                return str.toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
            }

            function createCommentHTML(comment) {
                const commentDiv = document.createElement('div');
                commentDiv.style.borderBottom = '1px solid var(--wfk-border)';
                commentDiv.style.padding = '15px 0';

                const ratingStars = comment.rating ? '<span style="color:var(--wfk-accent-highlight); font-size:0.9em; white-space:nowrap;">' + '★'.repeat(comment.rating) + '☆'.repeat(5 - comment.rating) + '</span>' : '';
                const commentDate = new Date(comment.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
                const userFullName = `${escapeHTML(comment.first_name)} ${escapeHTML(comment.last_name)}`;

                commentDiv.innerHTML = `
                    <div style="display:flex; align-items:flex-start; gap:15px;">
                        <img src="${escapeHTML(comment.avatar_url)}" alt="${userFullName}'s Avatar" style="width:45px; height:45px; border-radius:50%;">
                        <div style="flex-grow:1;">
                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                                <strong style="font-family:var(--font-heading);">${userFullName}</strong>
                                ${ratingStars}
                            </div>
                            <small style="color:var(--wfk-text-secondary); font-size:0.8em;">Posted on ${commentDate}</small>
                            <p style="margin-top:10px; font-size:0.95rem; white-space: pre-wrap; word-wrap: break-word;">${escapeHTML(comment.comment_text)}</p>
                        </div>
                    </div>
                `;
                return commentDiv;
            }

            async function fetchComments() {
                try {
                    const response = await fetch(`php_api/get_comments.php?recipe_id=${recipeId}`);
                    const data = await response.json();
                    
                    commentsContainer.innerHTML = ''; // Clear loading message

                    if (data.success && data.comments && data.comments.length > 0) {
                        if (commentCountSpan) commentCountSpan.textContent = data.comments.length;
                        data.comments.forEach(comment => {
                            commentsContainer.appendChild(createCommentHTML(comment));
                        });
                    } else {
                        if (commentCountSpan) commentCountSpan.textContent = 0;
                        commentsContainer.innerHTML = '<p style="text-align:center; padding: 20px; color:var(--wfk-text-secondary);">No reviews yet. Be the first to share your thoughts!</p>';
                    }
                } catch (error) {
                    console.error("Failed to fetch comments:", error);
                    commentsContainer.innerHTML = '<p style="text-align:center; padding: 20px; color:var(--wfk-error);">Could not load comments at this time.</p>';
                }
            }

            if (newCommentForm) {
                newCommentForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    const formData = new FormData(newCommentForm);
                    const submitBtn = newCommentForm.querySelector('button[type="submit"]');
                    const originalBtnText = submitBtn.textContent;
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Posting...';
                    if(feedbackEl) feedbackEl.style.display = 'none';

                    try {
                        const response = await fetch(newCommentForm.action, { method: 'POST', body: formData });
                        const result = await response.json();
                        
                        if(feedbackEl) {
                            feedbackEl.textContent = result.message;
                            feedbackEl.className = 'form-feedback ' + (result.success ? 'success' : 'error');
                            feedbackEl.style.display = 'block';
                        }
                        
                        if (result.success) {
                            newCommentForm.reset();
                            setTimeout(() => { if(feedbackEl) feedbackEl.style.display = 'none'; }, 3000);
                            fetchComments(); // Refresh the comments list immediately
                        }
                    } catch (error) {
                        console.error("Failed to submit comment:", error);
                        if(feedbackEl) {
                            feedbackEl.textContent = "An unexpected error occurred.";
                            feedbackEl.className = 'form-feedback error';
                            feedbackEl.style.display = 'block';
                        }
                    } finally {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalBtnText;
                    }
                });
            }
            
            // Initial Load
            fetchComments();
            checkInitialFavoriteStatus();
        });
    </script>
</body>
</html>