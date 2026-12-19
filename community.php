<?php
require_once 'php_includes/config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Cookbook - Share & Discover at FoodFusion</title>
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
                <h1>Community Cookbook</h1>
                <p class="lead">A place to share your treasured family recipes, innovative kitchen hacks, and inspiring culinary experiences with fellow food enthusiasts.</p>
            </div>
        </header>

        <section class="section section-light">
            <div class="container">
                <div class="community-actions text-center" style="margin-bottom: 50px;">
                    <p class="lead" style="font-size: 1.3rem; margin-bottom: 25px;">Ready to contribute?</p>
                    <a href="submit_recipe.php" class="btn btn-primary btn-large" id="submitRecipeLink">
                        <i class="fas fa-utensils" style="margin-right: 10px;"></i> Share a Recipe
                    </a>
                    <a href="submit_tip.php" class="btn btn-secondary btn-large" id="submitTipLink" style="margin-left: 20px;">
                        <i class="fas fa-lightbulb" style="margin-right: 10px;"></i> Share a Tip or Hack
                    </a>
                </div>

                <div class="community-feed-controls" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding: 15px; background-color:var(--wfk-bg-secondary); border-radius:var(--border-radius);">
                    <h3>Explore Community Posts</h3>
                    <div>
                        <label for="filterCommunityPosts" style="font-size:0.9em; margin-right:5px; color:var(--wfk-text-secondary);">Filter by:</label>
                        <select id="filterCommunityPosts" name="post_type" style="padding:8px 10px; border-radius:var(--border-radius); border:1px solid var(--wfk-border);">
                            <option value="">All Posts</option>
                            <option value="recipe">Recipes Only</option>
                            <option value="tip">Tips & Hacks</option>
                            <option value="experience">Experiences</option>
                        </select>
                    </div>
                </div>

                <div class="card-grid" id="communityPostsContainer" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
                    <p id="communityLoadingMessage" style="grid-column: 1 / -1; text-align:center; padding: 40px 0; font-size:1.2rem; color:var(--wfk-text-secondary);">
                        <i class="fas fa-spinner fa-spin fa-2x" style="color:var(--wfk-accent-primary); margin-bottom:15px; display:block;"></i>
                        Loading community contributions...
                    </p>
                </div>

                <div id="loadMoreContainer" style="text-align:center; margin-top:40px;">
                    <button class="btn btn-secondary btn-large" id="loadMorePostsBtn" style="display: none;">Load More Posts</button>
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
    document.addEventListener('DOMContentLoaded', function() {
        // --- Element Selectors ---
        const postsContainer = document.getElementById('communityPostsContainer');
        const loadingMessage = document.getElementById('communityLoadingMessage');
        const loadMoreBtn = document.getElementById('loadMorePostsBtn');
        const filterSelect = document.getElementById('filterCommunityPosts');

        // --- State Management ---
        let currentPage = 1;
        let totalPages = 1;
        let currentFilter = '';
        let isLoading = false;

        // --- Helper Functions ---
        function escapeHTML(str) {
            if (!str) return '';
            return str.toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#39;");
        }

        function createPostCardHTML(post) {
            const card = document.createElement('div');
            card.className = 'card';
            const postDate = new Date(post.created_at).toLocaleDateString('en-US', { month: 'long', day: 'numeric' });
            const userFullName = `${escapeHTML(post.first_name)} ${escapeHTML(post.last_name)}`;

            let imageHTML = '';
            if (post.image_url) {
                imageHTML = `<a href="community_post_single.php?id=${post.id}" class="card-image"><img src="${escapeHTML(post.image_url)}" alt="${escapeHTML(post.title)}"></a>`;
            }

            card.innerHTML = `
                <div style="padding:15px; display:flex; align-items:center; border-bottom:1px solid var(--wfk-border);">
                    <img src="${escapeHTML(post.avatar_url)}" alt="${userFullName}'s Avatar" style="width:50px; height:50px; border-radius:50%; margin-right:15px;">
                    <div>
                        <h4 style="margin-bottom:0; font-size:1rem;">${userFullName}</h4>
                        <span style="font-size:0.8em; color:var(--wfk-text-secondary);">Shared a ${escapeHTML(post.post_type)} - ${postDate}</span>
                    </div>
                </div>
                ${imageHTML}
                <div class="card-content">
                    <h3><a href="community_post_single.php?id=${post.id}" style="color:inherit;">${escapeHTML(post.title)}</a></h3>
                    <p>${escapeHTML(post.content_snippet)}</p>
                    <div class="card-footer" style="display:flex; justify-content:space-between; align-items:center;">
                        <a href="community_post_single.php?id=${post.id}" class="btn btn-sm btn-outline-primary">Read & Discuss</a>
                        <span style="font-size:0.85em; color:var(--wfk-text-secondary);"><i class="far fa-thumbs-up" style="margin-right:5px;"></i> ${post.like_count}</span>
                    </div>
                </div>
            `;
            return card;
        }

        // --- Main Data Fetching Function ---
        // A better fetchPosts function for community.php
async function fetchPosts(page = 1, filter = '', append = false) {
    if (isLoading) return;
    isLoading = true;

    if (!append && postsContainer) {
        postsContainer.innerHTML = ''; // Clear previous results
        if (loadingMessage) loadingMessage.style.display = 'block';
    }
    if (loadMoreBtn) loadMoreBtn.textContent = 'Loading...';
    
    const queryParams = new URLSearchParams({ page: page, post_type: filter });
    const apiUrl = `php_api/get_community_posts.php?${queryParams.toString()}`;

    try {
        const response = await fetch(apiUrl);
        const data = await response.json(); // Try to parse as JSON

        if (loadingMessage) loadingMessage.style.display = 'none';

        if (response.ok && data.success) {
            // SUCCESS CASE
            if (data.posts && data.posts.length > 0) {
                data.posts.forEach(post => {
                    postsContainer.appendChild(createPostCardHTML(post));
                });
            } else if (!append) {
                postsContainer.innerHTML = '<p style="grid-column: 1/-1; text-align:center; padding: 30px 0;">No posts found. Be the first to contribute!</p>';
            }

            currentPage = data.pagination.currentPage;
            totalPages = data.pagination.totalPages;

            if (currentPage < totalPages) {
                if (loadMoreBtn) loadMoreBtn.style.display = 'inline-block';
            } else {
                if (loadMoreBtn) loadMoreBtn.style.display = 'none';
            }
        } else {
            // ERROR CASE (e.g., success:false from PHP, or HTTP error)
            // The 'data' object will contain our custom error message from json_response()
            const errorMessage = data.message || 'An unknown error occurred.';
            const errorDetails = data.error_details ? ` Details: ${data.error_details}` : '';
            throw new Error(errorMessage + errorDetails);
        }
    } catch (error) {
        // CATCHES NETWORK ERRORS OR ERRORS THROWN FROM ABOVE
        console.error("Fetch/Process Error:", error);
        if (postsContainer && !append) {
            postsContainer.innerHTML = `<p style="grid-column: 1/-1; text-align:center; padding: 30px 0; color:var(--wfk-error); font-family:monospace;">${error.message}</p>`;
        }
    } finally {
        isLoading = false;
        if (loadMoreBtn) loadMoreBtn.textContent = 'Load More Posts';
    }
}

        // --- Event Listeners ---
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', () => {
                if (!isLoading && currentPage < totalPages) {
                    fetchPosts(currentPage + 1, currentFilter, true);
                }
            });
        }

        if (filterSelect) {
            filterSelect.addEventListener('change', () => {
                currentPage = 1;
                totalPages = 1; // Reset pagination state
                currentFilter = filterSelect.value;
                fetchPosts(currentPage, currentFilter, false);
            });
        }

        // --- Initial Load ---
        fetchPosts(1, '');
    });
    </script>
</body>
</html>