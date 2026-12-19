<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Culinary Resources - Tools & Tutorials from FoodFusion</title>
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
                <h1>Your Culinary Toolkit</h1>
                <p class="lead">Elevate your cooking skills with our collection of downloadable recipe cards, insightful tutorials, instructional videos, and essential kitchen hacks.</p>
            </div>
        </header>
        <section class="section section-light">
            <div class="container">
                <div class="resource-category" style="margin-bottom: 60px;">
                    <div class="section-title" style="text-align:left; margin-bottom:30px;">
                        <h2 style="font-size:2rem;"><i class="fas fa-file-download" style="margin-right:15px; color:var(--color-accent-primary);"></i>Downloadable Recipe Cards</h2>
                        <p class="subtitle" style="text-align:left; max-width:none;">Beautifully designed, printer-friendly recipe cards for your favorite dishes. Perfect for your personal cookbook.</p>
                    </div>
                    <div class="card-grid" id="recipeCardsListContainer">
                        <div class="card">
                            <div class="card-image"><img src="images/resource1.jpg" alt="Chocolate Cake Recipe Card"></div>
                            <div class="card-content">
                                <h3>Ultimate Chocolate Fudge Cake</h3>
                                <p>A detailed recipe card for the most decadent chocolate fudge cake you'll ever bake. Includes tips for perfect frosting.</p>
                                <div class="card-footer">
                                    <a href="assets/downloads/chocolate_cake_recipe.pdf" download class="btn btn-sm btn-primary"><i class="fas fa-download" style="margin-right:8px;"></i> Download PDF</a>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-image"><img src="images/resource2.jpg" alt="Chicken Stir-fry Recipe Card"></div>
                            <div class="card-content">
                                <h3>Quick Chicken & Veggie Stir-fry</h3>
                                <p>A versatile and speedy stir-fry recipe card, perfect for busy weeknights. Easily adaptable to your favorite ingredients.</p>
                                 <div class="card-footer">
                                    <a href="assets/downloads/stir_fry_recipe.pdf" download class="btn btn-sm btn-primary"><i class="fas fa-download" style="margin-right:8px;"></i> Download PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="resource-category">
                    <div class="section-title" style="text-align:left; margin-bottom:30px;">
                        <h2 style="font-size:2rem;"><i class="fas fa-video" style="margin-right:15px; color:var(--color-accent-primary);"></i>Cooking Tutorials & Techniques</h2>
                        <p class="subtitle" style="text-align:left; max-width:none;">Master new skills with our video tutorials and in-depth guides on various cooking techniques and essential kitchen hacks.</p>
                    </div>
                    <div class="card-grid" id="tutorialsListContainer">
                        <div class="card">
                            <div class="card-image">
                                <img src="images/resource3.jpg" alt="Knife Skills Tutorial">
                            </div>
                            <div class="card-content">
                                <h3>Mastering Basic Knife Skills</h3>
                                <p>Learn essential cutting techniques like dicing, mincing, and julienning to improve your speed and safety in the kitchen.</p>
                                <div class="card-footer">
                                    <a href="#" class="btn btn-sm btn-secondary watch-video-btn" data-video-url="https://www.youtube.com/embed/G-Fg7l7G1zw"><i class="fas fa-play-circle" style="margin-right:8px;"></i> Watch Tutorial</a>
                                </div>
                            </div>
                        </div>
                         <div class="card">
                            <div class="card-image"><img src="images/resource4.jpg" alt="Sourdough Guide"></div>
                            <div class="card-content">
                                <h3>Ultimate Guide to Sourdough Baking</h3>
                                <p>An in-depth written guide covering everything from creating your starter to baking the perfect artisan loaf.</p>
                                 <div class="card-footer">
                                    <a href="assets/downloads/sourdough.pdf" class="btn btn-sm btn-outline-primary"><i class="fas fa-book-open" style="margin-right:8px;"></i> Read Guide</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="modal-overlay" id="videoPlayerModal" style="background-color: rgba(0,0,0,0.85);">
            <div class="modal-content" style="max-width: 900px; padding: 20px; background-color:var(--color-black);">
                <button class="modal-close-btn" id="closeVideoModalBtn" style="color:var(--color-white); top:5px; right:10px;">×</button>
                <div class="video-player-wrapper" style="position: relative; padding-bottom: 56.25%; /* 16:9 */ height: 0;">
                    <iframe id="youtubeVideoPlayer" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
                        src="" title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen></iframe>
                </div>
            </div>
        </div>
            <div class="container" style="text-align: center;">
                <h1>Learn & Grow: Sustainable Kitchen Practices</h1>
                <p class="lead">Explore resources on making your kitchen more eco-friendly, understanding renewable energy in a culinary context, and adopting sustainable cooking habits.</p>
            </div>
        <section class="section section-light">
            <div class="container">
                <div class="resource-category" style="margin-bottom: 60px;">
                    <div class="section-title" style="text-align:left; margin-bottom:30px;">
                        <h2 style="font-size:2rem;"><i class="fas fa-solar-panel" style="margin-right:15px; color:var(--color-accent-primary);"></i>Renewable Energy & Your Kitchen</h2>
                        <p class="subtitle" style="text-align:left; max-width:none;">Understand the basics of renewable energy and how it can power a more sustainable culinary lifestyle.</p>
                    </div>
                    <div class="card-grid" id="renewableEnergyResourcesContainer">
                        <div class="card">
                            <div class="card-image"><img src="images/edu1.jpg" alt="Solar Panels on Roof"></div>
                            <div class="card-content">
                                <h3>Infographic: Powering Your Kitchen Sustainably</h3>
                                <p>A visual guide to understanding solar, wind, and other renewable sources and their application in home kitchens.</p>
                                <div class="card-footer">
                                    <a href="assets/downloads/renewable_kitchen_infographic.pdf" download class="btn btn-sm btn-primary"><i class="fas fa-download" style="margin-right:8px;"></i> Download Infographic</a>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                             <div class="card-image">
                                <img src="images/edu2.jpg" alt="Energy Efficient Appliances">
                            </div>
                            <div class="card-content">
                                <h3>Video: Choosing Energy-Efficient Appliances</h3>
                                <p>Learn how to select kitchen appliances that reduce energy consumption and lower your carbon footprint without sacrificing performance.</p>
                                 <div class="card-footer">
                                    <a href="#" class="btn btn-sm btn-secondary watch-video-btn" data-video-url="https://www.youtube.com/embed/yckN7Sqlq9Y"><i class="fas fa-play-circle" style="margin-right:8px;"></i> Watch Video</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="resource-category">
                    <div class="section-title" style="text-align:left; margin-bottom:30px;">
                        <h2 style="font-size:2rem;"><i class="fas fa-leaf" style="margin-right:15px; color:var(--color-accent-primary);"></i>Sustainable Cooking Habits</h2>
                        <p class="subtitle" style="text-align:left; max-width:none;">Practical tips and guides for reducing waste, conserving resources, and making more environmentally conscious choices in your daily cooking.</p>
                    </div>
                    <div class="card-grid" id="sustainableCookingResourcesContainer">
                        <div class="card">
                            <div class="card-image"><img src="images/edu3.jpg" alt="Composting Kitchen Scraps"></div>
                            <div class="card-content">
                                <h3>Guide: Zero-Waste Kitchen Strategies</h3>
                                <p>Actionable steps to minimize food waste, from smart shopping and storage to creative use of scraps and composting.</p>
                                 <div class="card-footer">
                                    <a href="https://www.burkett.com/blog/post/strategies-to-achieve-a-zero-waste-kitchen" class="btn btn-sm btn-outline-primary"><i class="fas fa-book-open" style="margin-right:8px;"></i> Read Guide</a>
                                </div>
                            </div>
                        </div>
                         <div class="card">
                            <div class="card-image"><img src="images/edu4.jpg" alt="Local Farmer's Market"></div>
                            <div class="card-content">
                                <h3>The Benefits of Seasonal & Local Eating</h3>
                                <p>Discover how choosing seasonal produce from local sources can benefit your health, the environment, and your community.</p>
                                 <div class="card-footer">
                                    <a href="https://www.topnoshmeals.com.au/blog/benefits-of-eating-local-and-seasonal-foods/" class="btn btn-sm btn-outline-primary"><i class="fas fa-book-open" style="margin-right:8px;"></i> Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="modal-overlay" id="videoPlayerModalEdu" style="background-color: rgba(0,0,0,0.85);">
            <div class="modal-content" style="max-width: 900px; padding: 20px; background-color:var(--color-black);">
                <button class="modal-close-btn" id="closeVideoModalBtnEdu" style="color:var(--color-white); top:5px; right:10px;">×</button>
                <div class="video-player-wrapper" style="position: relative; padding-bottom: 56.25%; height: 0;">
                    <iframe id="youtubeVideoPlayerEdu" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
                        src="" title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen></iframe>
                </div>
            </div>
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
            const videoPlayerModal = document.getElementById('videoPlayerModal');
            const youtubeVideoPlayer = document.getElementById('youtubeVideoPlayer');
            const closeVideoModalBtn = document.getElementById('closeVideoModalBtn');
            const watchVideoBtns = document.querySelectorAll('.watch-video-btn');
            watchVideoBtns.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const videoUrl = this.dataset.videoUrl;
                    if (videoPlayerModal && youtubeVideoPlayer && videoUrl) {
                        youtubeVideoPlayer.src = videoUrl + "?autoplay=1"; 
                        videoPlayerModal.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    }
                });
            });
            function closeVideoPlayerModal() {
                if (videoPlayerModal && youtubeVideoPlayer) {
                    youtubeVideoPlayer.src = ""; 
                    videoPlayerModal.classList.remove('active');
                    document.body.style.overflow = '';
                }
            }
            if (closeVideoModalBtn) {
                closeVideoModalBtn.addEventListener('click', closeVideoPlayerModal);
            }
            if (videoPlayerModal) {
                videoPlayerModal.addEventListener('click', function(e) {
                    if (e.target === videoPlayerModal) { 
                        closeVideoPlayerModal();
                    }
                });
            }
             document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && videoPlayerModal && videoPlayerModal.classList.contains('active')) {
                    closeVideoPlayerModal();
                }
            });
        });
    </script>
</body>
</html>