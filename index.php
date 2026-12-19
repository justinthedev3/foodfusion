<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - Ignite Your Culinary Passion</title>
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
        <section class="hero" style="background-image: url('images/hero-bg.jpg');">
            <div class="hero-content">
                <h1>Ignite Your Culinary Passion</h1>
                <p class="lead">Discover thousands of recipes, share your creations, and connect with a vibrant community of food lovers from around the globe.</p>
                <a href="recipes.php" class="btn btn-primary btn-large">Explore Recipes</a>
                <a href="community.php" class="btn btn-outline-primary btn-large" style="margin-left: 15px; border-color: var(--color-white); color: var(--color-white);">Join Community</a>
            </div>
        </section>
        <section class="section section-light">
            <div class="container">
                <div class="section-title">
                    <h2>Welcome to FoodFusion</h2>
                    <p class="subtitle">Your ultimate destination for culinary inspiration and creativity. We believe that cooking is an art form, a way to express love, and a journey of discovery.</p>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; align-items: center;">
                    <div>
                        <img src="images/mission.jpg" alt="Cooking Preparation" style="border-radius: var(--border-radius); box-shadow: var(--box-shadow-pronounced);">
                    </div>
                    <div>
                        <h3>Our Mission</h3>
                        <p>To empower home cooks of all levels to create delicious, wholesome meals with confidence. We provide reliable recipes, expert tips, and a supportive space to share your passion for food.</p>
                        <h3>What You'll Find</h3>
                        <ul>
                            <li>A diverse collection of recipes from global cuisines.</li>
                            <li>Step-by-step tutorials and cooking techniques.</li>
                            <li>A collaborative community cookbook where you can contribute.</li>
                            <li>Inspiring culinary trends and kitchen hacks.</li>
                        </ul>
                        <a href="about.php" class="btn btn-secondary">Learn More About Us</a>
                    </div>
                </div>
            </div>
        </section>
        <section class="section section-medium">
            <div class="container">
                <div class="section-title">
                    <h2>Hot Off The Stove</h2>
                    <p class="subtitle">Check out our latest and greatest featured recipes, handpicked for you.</p>
                </div>
                <div class="card-grid" id="featured-recipes-feed">
                    <div class="card">
                        <div class="card-image">
                            <img src="assets/images/tomato_pasta.jpg" alt="Spicy Tomato Pasta">
                        </div>
                        <div class="card-content">
                            <span class="card-meta">Italian | 30 mins | Easy</span>
                            <h3>Spicy Arrabiata Pasta</h3>
                            <p>A fiery and flavorful classic Italian pasta dish that's surprisingly easy to make and perfect for a weeknight kick.</p>
                            <div class="card-footer">
                                <a href="recipe_single.php?id=1" class="btn btn-sm btn-outline-primary">View Recipe</a>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-image">
                            <img src="assets/images/summer_salad.jpg" alt="Fresh Summer Salad">
                        </div>
                        <div class="card-content">
                             <span class="card-meta">Salad | 15 mins | Very Easy</span>
                            <h3>Vibrant Summer Quinoa Salad</h3>
                            <p>A refreshing and nutritious salad packed with fresh vegetables, protein-rich quinoa, and a zesty lemon vinaigrette.</p>
                             <div class="card-footer">
                                <a href="recipe_single.php?id=2" class="btn btn-sm btn-outline-primary">View Recipe</a>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-image">
                            <img src="assets/images/choco_avocado_mousse.jpg" alt="Chocolate Avocado Mousse">
                        </div>
                        <div class="card-content">
                            <span class="card-meta">Dessert | 20 mins | Easy</span>
                            <h3>Decadent Chocolate Avocado Mousse</h3>
                            <p>A surprisingly healthy and incredibly creamy chocolate mousse made with ripe avocados. You won't believe it's guilt-free!</p>
                            <div class="card-footer">
                                <a href="recipe_single.php?id=3" class="btn btn-sm btn-outline-primary">View Recipe</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="carousel-container">
            <div class="carousel-track">
                <div class="carousel-slide">
                    <img src="images\event1.jpg" alt="Image 1">
                    <div class="carousel-caption">
                        <span class="event-type">Masterclass</span>
                        <h3>Artisan Bread Baking</h3>
                        <p class="event-date"><i class="fas fa-calendar-alt"></i> Dec 2nd, 2025 - 10 AM</p>
                        <p class="event-description">Unlock the secrets of perfect sourdough and other artisan breads.</p>
                        <br>
                        <a href="event_detail.php?id=3" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                    </div>
                </div>
                <div class="carousel-slide">
                    <img src="images/event2.jpg" alt="Image 2">
                    <div class="carousel-caption">
                        <span class="event-type">Workshop</span>
                                    <h3>Essential Knife Skills</h3>
                                    <p class="event-date"><i class="fas fa-calendar-alt"></i> Dec 9th, 2025 - 2 PM</p>
                                    <p class="event-description">Chop, dice, and julienne like a pro! Covers fundamental techniques.</p>
                                    <a href="event_detail.php?id=4" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                    </div>
                </div>
                <div class="carousel-slide">
                    <img src="images/event3.jpg" alt="Image 3">
                    <div class="carousel-caption">
                        <h3>Flavors of Thailand</h3>
                        <p class="event-date"><i class="fas fa-calendar-alt"></i> Dec 16th, 2025 - 6 PM</p>
                        <p class="event-description">Join us live online to cook a delicious three-course Thai meal.</p>
                        <a href="event_detail.php?id=5" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                    </div>
                </div>
        
                <div class="carousel-slide">
                    <img src="images/event5.jpg" alt="Image 5">
                    <div class="carousel-caption">
                        <h3>Flavors of Ghana</h3>
                        <p class="event-date"><i class="fas fa-calendar-alt"></i> Dec 24th, 2025 - 6 PM</p>
                        <p class="event-description">Join us live online to cook a delicious three-course Ghanaian meal.</p>
                        <a href="event_detail.php?id=6" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                    </div>
                </div>
                <div class="carousel-slide">
                    <img src="images/event6.jpg" alt="Image 6">
                    <div class="carousel-caption">
                    <h3>Holiday Baking Fest</h3>
                     <p class="event-date"><i class="fas fa-calendar-alt"></i> Dec 20th, 2025 - 1 PM</p>
                     <p class="event-description">Get into the festive spirit with our holiday baking extravaganza!</p>
                    <a href="event_detail.php?id=8" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                    </div>
                </div>
            </div>
            <button class="carousel-btn prev-btn"><</button>
            <button class="carousel-btn next-btn">></button>
        </div>
                <div class="text-center" style="margin-top: 20px;">
                    <a href="events.php" class="btn btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">View All Events</a>
                </div>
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
</body>
</html>
