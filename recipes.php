<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Treasury - Find Your Next Favorite Dish | FoodFusion</title>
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
                <h1>Our Recipe Treasury</h1>
                <p class="lead">Embark on a culinary adventure with our curated collection of recipes from every corner of the world. Filter by cuisine, diet, or difficulty to find your next favorite dish.</p>
            </div>
        </header>
        <section class="section section-light">
            <div class="container">
                <div class="recipes-layout">
                    <aside class="filters-sidebar" style="background: var(--color-bg-secondary); padding: 25px; border-radius: var(--border-radius); box-shadow: var(--box-shadow-subtle); position: sticky; top: calc(var(--header-height) + 20px);">
                        <h3><i class="fas fa-filter" style="margin-right:10px; color:var(--color-accent-secondary);"></i>Refine Your Search</h3>
                        <form id="recipeFilterForm"> 
                            <div class="form-group">
                                <label for="searchRecipe">Keyword Search</label>
                                <input type="text" id="searchRecipe" name="searchRecipe" placeholder="e.g., chicken, pasta, vegan">
                            </div>
                            <div class="form-group">
                                <label for="cuisineTypeFilter">Cuisine</label>
                                <select id="cuisineTypeFilter" name="cuisineType">
                                    <option value="">All Cuisines</option>
                                    <option value="1">Italian</option> 
                                    <option value="2">Mexican</option>
                                    <option value="3">Indian</option>
                                    <option value="4">Chinese</option>
                                    <option value="5">Thai</option>
                                    <option value="6">American</option>
                                    <option value="7">Mediterranean</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="dietaryPrefFilter">Dietary Needs</label>
                                <select id="dietaryPrefFilter" name="dietaryPref">
                                    <option value="">Any</option>
                                    <option value="1">Vegetarian</option> 
                                    <option value="2">Vegan</option>
                                    <option value="3">Gluten-Free</option>
                                    <option value="4">Dairy-Free</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="difficultyFilter">Difficulty Level</label>
                                <select id="difficultyFilter" name="difficulty">
                                    <option value="">Any</option>
                                    <option value="1">Easy (Beginner)</option> 
                                    <option value="2">Medium (Intermediate)</option>
                                    <option value="3">Hard (Advanced)</option>
                                </select>
                            </div>
                             <div class="form-group">
                                <label for="maxPrepTimeFilter">Max Prep Time (minutes)</label>
                                <input type="range" id="maxPrepTimeFilter" name="maxPrepTime" min="5" max="120" step="5" value="60" style="width:100%;">
                                <output for="maxPrepTimeFilter" id="prepTimeOutput" style="display:block; text-align:center; margin-top:5px; font-family:var(--font-subheading);">60 minutes</output>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block" id="applyFiltersBtn">
                                <i class="fas fa-search" style="margin-right:8px;"></i> Apply Filters
                            </button>
                            <button type="reset" class="btn btn-outline-primary btn-block" id="resetFiltersBtn" style="margin-top:10px; border-color:var(--color-text-secondary); color:var(--color-text-secondary);">Reset Filters</button>
                        </form>
                    </aside>
                    <div class="recipe-grid-main">
                        <div style="display:flex; justify-content: space-between; align-items:center; margin-bottom: 25px; padding-bottom:15px; border-bottom:1px solid var(--color-border);">
                            <h3 id="recipesResultCount" style="margin-bottom:0; font-size:1.3rem;">Showing all recipes...</h3>
                            <div>
                                <label for="sortByRecipes" style="font-size:0.9em; margin-right:8px; color:var(--color-text-secondary); font-family:var(--font-subheading);">Sort by:</label>
                                <select id="sortByRecipes" name="sortBy" style="padding:10px 12px; border-radius:var(--border-radius); border:1px solid var(--color-border); font-family:var(--font-body); background-color:var(--color-white);">
                                    <option value="newest">Newest First</option>
                                    <option value="popular">Most Popular</option>
                                    <option value="rating">Highest Rated</option>
                                    <option value="title_asc">Title (A-Z)</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-grid" id="recipeGridContainer">
                            <p id="recipesLoadingMessage" style="grid-column: 1 / -1; text-align:center; padding: 50px 0; font-size:1.2rem; color:var(--color-text-secondary);">
                                <i class="fas fa-spinner fa-spin fa-2x" style="color:var(--color-accent-primary); margin-bottom:15px; display:block;"></i>
                                Loading delicious recipes...
                            </p>
                        </div>
                        <div id="paginationControlsRecipes" style="text-align:center; margin-top:40px;">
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
        document.addEventListener('DOMContentLoaded', function() {
            const recipeFilterForm = document.getElementById('recipeFilterForm');
            const recipeGridContainer = document.getElementById('recipeGridContainer');
            const recipesLoadingMessage = document.getElementById('recipesLoadingMessage');
            const recipesResultCount = document.getElementById('recipesResultCount');
            const paginationControlsRecipes = document.getElementById('paginationControlsRecipes');
            const sortByRecipesSelect = document.getElementById('sortByRecipes');
            const maxPrepTimeFilter = document.getElementById('maxPrepTimeFilter');
            const prepTimeOutput = document.getElementById('prepTimeOutput');
            let currentPage = 1;
            let currentFilters = {};
            let currentSortBy = 'newest';
            if (maxPrepTimeFilter && prepTimeOutput) {
                maxPrepTimeFilter.addEventListener('input', function() {
                    prepTimeOutput.textContent = this.value + ' minutes';
                });
            }
            async function fetchAndDisplayRecipes(page = 1, filters = {}, sortBy = 'newest') {
                if(recipesLoadingMessage) recipesLoadingMessage.style.display = 'block';
                if(recipeGridContainer) recipeGridContainer.innerHTML = ''; // Clear previous results before loading message appears
                // Construct query parameters
                const queryParams = new URLSearchParams({
                    page: page,
                    sort_by: sortBy,
                    ...filters // Spread filter object
                });
                // Add search keyword if present
                const searchKeyword = document.getElementById('searchRecipe')?.value;
                if(searchKeyword && searchKeyword.trim() !== '') queryParams.append('search', searchKeyword.trim());
                try {
                    // Replace with your actual API endpoint
                    const response = await fetch(`php_api/get_recipes.php?${queryParams.toString()}`);
                    const data = await response.json();
                    if(recipesLoadingMessage) recipesLoadingMessage.style.display = 'none';
                    if (data.success && data.recipes && data.recipes.length > 0) {
                        if(recipesResultCount) recipesResultCount.textContent = `Showing ${data.offset + 1}-${data.offset + data.recipes.length} of ${data.total_recipes} recipes`;
                        data.recipes.forEach(recipe => {
                            const card = createRecipeCard(recipe);
                            if(recipeGridContainer) recipeGridContainer.appendChild(card);
                        });
                        renderPagination(data.total_pages, data.current_page);
                    } else if (data.recipes && data.recipes.length === 0) {
                         if(recipesResultCount) recipesResultCount.textContent = 'No recipes found matching your criteria.';
                         if(recipeGridContainer) recipeGridContainer.innerHTML = '<p style="grid-column: 1 / -1; text-align:center; padding: 30px 0;">No recipes found. Try adjusting your filters!</p>';
                         renderPagination(0,1); // Clear pagination
                    } else {
                        throw new Error(data.message || 'Failed to load recipes.');
                    }
                } catch (error) {
                    console.error("Error fetching recipes:", error);
                    if(recipesLoadingMessage) recipesLoadingMessage.style.display = 'none';
                    if(recipesResultCount) recipesResultCount.textContent = 'Error loading recipes.';
                    if(recipeGridContainer) recipeGridContainer.innerHTML = `<p style="grid-column: 1 / -1; text-align:center; padding: 30px 0;">Could not load recipes. Please try again later. Error: ${error.message}</p>`;
                }
            }
            function createRecipeCard(recipe) {
                const card = document.createElement('div');
                card.className = 'card';
                // Using Font Awesome icons in card-meta
                const ratingStars = recipe.average_rating ? '★'.repeat(Math.round(recipe.average_rating)) + '☆'.repeat(5 - Math.round(recipe.average_rating)) : 'Not rated';
                const ratingCount = recipe.rating_count || 0;
                card.innerHTML = `
                    <div class="card-image">
                        <a href="recipe_single.php?id=${recipe.id}">
                            <img src="${recipe.image_url || 'https://via.placeholder.com/400x250/E8EAE3/2F3E46?text=Food'}" alt="${recipe.title}">
                        </a>
                    </div>
                    <div class="card-content">
                        <span class="card-meta" style="display:block; margin-bottom:10px; font-size:0.8em;">
                            ${recipe.cuisine_name ? `<i class="fas fa-tag"></i> ${recipe.cuisine_name} | ` : ''}
                            <i class="fas fa-clock"></i> ${recipe.prep_time_minutes + recipe.cook_time_minutes} mins |
                            <i class="fas fa-tachometer-alt"></i> ${recipe.difficulty_name || 'N/A'}
                        </span>
                        <h3><a href="recipe_single.php?id=${recipe.id}" style="color:var(--color-text-primary);">${recipe.title}</a></h3>
                        <p>${(recipe.description || 'Delicious recipe to try.').substring(0, 100)}...</p>
                        <div class="card-footer" style="display:flex; justify-content:space-between; align-items:center;">
                            <a href="recipe_single.php?id=${recipe.id}" class="btn btn-sm btn-outline-primary">View Recipe</a>
                            <span style="font-size:0.9em; color:var(--color-accent-highlight);">
                                <i class="fas fa-star"></i> ${recipe.average_rating ? parseFloat(recipe.average_rating).toFixed(1) : '-'} (${ratingCount})
                            </span>
                        </div>
                    </div>
                `;
                return card;
            }
            function renderPagination(totalPages, currentPage) {
                if (!paginationControlsRecipes) return;
                paginationControlsRecipes.innerHTML = ''; // Clear existing
                if (totalPages <= 1) return; // No pagination if only one page or less
                const ul = document.createElement('ul');
                ul.className = 'pagination'; // Add a class for styling if needed
                ul.style.listStyle = 'none';
                ul.style.display = 'flex';
                ul.style.justifyContent = 'center';
                ul.style.padding = '0';
                // Previous Button
                const prevLi = document.createElement('li');
                const prevBtn = document.createElement('button');
                prevBtn.innerHTML = '« Prev';
                prevBtn.className = 'btn btn-sm btn-secondary';
                prevBtn.style.margin = '0 5px';
                prevBtn.disabled = currentPage === 1;
                prevBtn.addEventListener('click', () => fetchAndDisplayRecipes(currentPage - 1, currentFilters, currentSortBy));
                prevLi.appendChild(prevBtn);
                ul.appendChild(prevLi);
                // Page Numbers (simplified - show a few pages around current)
                let startPage = Math.max(1, currentPage - 2);
                let endPage = Math.min(totalPages, currentPage + 2);
                if (startPage > 1) {
                    const firstLi = document.createElement('li');
                    const firstBtn = document.createElement('button');
                    firstBtn.textContent = '1';
                    firstBtn.className = 'btn btn-sm btn-outline-primary';
                    firstBtn.style.margin = '0 5px';
                    firstBtn.addEventListener('click', () => fetchAndDisplayRecipes(1, currentFilters, currentSortBy));
                    firstLi.appendChild(firstBtn);
                    ul.appendChild(firstLi);
                    if (startPage > 2) {
                        const dotsLi = document.createElement('li');
                        dotsLi.innerHTML = '<span style="padding: 0 10px;">...</span>';
                        ul.appendChild(dotsLi);
                    }
                }
                for (let i = startPage; i <= endPage; i++) {
                    const pageLi = document.createElement('li');
                    const pageBtn = document.createElement('button');
                    pageBtn.textContent = i;
                    pageBtn.className = (i === currentPage) ? 'btn btn-sm btn-primary' : 'btn btn-sm btn-outline-primary';
                    pageBtn.style.margin = '0 5px';
                    pageBtn.disabled = i === currentPage;
                    pageBtn.addEventListener('click', () => fetchAndDisplayRecipes(i, currentFilters, currentSortBy));
                    pageLi.appendChild(pageBtn);
                    ul.appendChild(pageLi);
                }
                 if (endPage < totalPages) {
                    if (endPage < totalPages - 1) {
                         const dotsLi = document.createElement('li');
                         dotsLi.innerHTML = '<span style="padding: 0 10px;">...</span>';
                         ul.appendChild(dotsLi);
                    }
                    const lastLi = document.createElement('li');
                    const lastBtn = document.createElement('button');
                    lastBtn.textContent = totalPages;
                    lastBtn.className = 'btn btn-sm btn-outline-primary';
                    lastBtn.style.margin = '0 5px';
                    lastBtn.addEventListener('click', () => fetchAndDisplayRecipes(totalPages, currentFilters, currentSortBy));
                    lastLi.appendChild(lastBtn);
                    ul.appendChild(lastLi);
                }
                // Next Button
                const nextLi = document.createElement('li');
                const nextBtn = document.createElement('button');
                nextBtn.innerHTML = 'Next »';
                nextBtn.className = 'btn btn-sm btn-secondary';
                nextBtn.style.margin = '0 5px';
                nextBtn.disabled = currentPage === totalPages;
                nextBtn.addEventListener('click', () => fetchAndDisplayRecipes(currentPage + 1, currentFilters, currentSortBy));
                nextLi.appendChild(nextBtn);
                ul.appendChild(nextLi);
                paginationControlsRecipes.appendChild(ul);
            }
            if (recipeFilterForm) {
                recipeFilterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(recipeFilterForm);
                    currentFilters = {};
                    formData.forEach((value, key) => {
                        if (value) currentFilters[key] = value;
                    });
                    currentPage = 1; // Reset to first page on new filter
                    fetchAndDisplayRecipes(currentPage, currentFilters, currentSortBy);
                });
                const resetFiltersBtn = document.getElementById('resetFiltersBtn');
                if(resetFiltersBtn) {
                    resetFiltersBtn.addEventListener('click', function() {
                        recipeFilterForm.reset();
                        if (prepTimeOutput) prepTimeOutput.textContent = maxPrepTimeFilter.value + ' minutes'; // Reset range output
                        currentFilters = {};
                        currentPage = 1;
                        fetchAndDisplayRecipes(currentPage, currentFilters, currentSortBy);
                    });
                }
            }
            if (sortByRecipesSelect) {
                sortByRecipesSelect.addEventListener('change', function() {
                    currentSortBy = this.value;
                    currentPage = 1; // Reset to first page on sort change
                    fetchAndDisplayRecipes(currentPage, currentFilters, currentSortBy);
                });
            }
            // Initial load of recipes
            fetchAndDisplayRecipes(currentPage, currentFilters, currentSortBy);
        });
    </script>
</body>
</html>