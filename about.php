<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About FoodFusion - Our Story & Values</title>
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
                <h1>About FoodFusion</h1>
                <p class="lead">Discover the heart and soul behind your favorite culinary platform. Learn about our mission, our values, and the people who make FoodFusion possible.</p>
            </div>
        </header>
        <section class="section section-light">
            <div class="container">
                <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 50px; align-items: center;">
                    <div>
                        <img src="images/about-us.jpg" alt="Team collaborating on FoodFusion" style="border-radius: var(--border-radius); box-shadow: var(--box-shadow-pronounced);">
                    </div>
                    <div>
                        <h2>Our Culinary Philosophy</h2>
                        <p>At FoodFusion, we believe that cooking is a universal language that connects people, cultures, and traditions. It's more than just sustenance; it's an expression of creativity, a gesture of love, and a pathway to a healthier, more mindful lifestyle. Our platform is built on the idea that everyone, regardless of their skill level, can find joy and confidence in the kitchen.</p>
                        <p>We strive to demystify cooking, making it accessible and enjoyable for all. From quick weeknight dinners to elaborate festive feasts, FoodFusion is your trusted companion on a delicious journey of culinary exploration.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section section-medium">
            <div class="container">
                <div class="section-title">
                    <h2>Our Core Values</h2>
                    <p class="subtitle">These principles guide everything we do, from the recipes we share to the community we foster.</p>
                </div>
                <div class="card-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
                    <div class="card text-center" style="padding: 30px;">
                        <i class="fas fa-lightbulb fa-3x" style="color: var(--color-accent-highlight); margin-bottom: 15px;"></i>
                        <h3>Inspiration</h3>
                        <p>Igniting your creativity with diverse recipes, innovative techniques, and beautiful food stories.</p>
                    </div>
                    <div class="card text-center" style="padding: 30px;">
                        <i class="fas fa-users fa-3x" style="color: var(--color-accent-highlight); margin-bottom: 15px;"></i>
                        <h3>Community</h3>
                        <p>Building a supportive, inclusive, and engaging space for food lovers to connect, share, and learn together.</p>
                    </div>
                    <div class="card text-center" style="padding: 30px;">
                        <i class="fas fa-check-circle fa-3x" style="color: var(--color-accent-highlight); margin-bottom: 15px;"></i>
                        <h3>Quality</h3>
                        <p>Providing reliable, well-tested recipes and trustworthy culinary information from credible sources.</p>
                    </div>
                    <div class="card text-center" style="padding: 30px;">
                        <i class="fas fa-universal-access fa-3x" style="color: var(--color-accent-highlight); margin-bottom: 15px;"></i>
                        <h3>Accessibility</h3>
                        <p>Making cooking knowledge and resources easy to find, understand, and use for everyone, everywhere.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section section-light">
            <div class="container">
                <div class="section-title">
                    <h2>Meet the Team (Conceptual)</h2>
                    <p class="subtitle">The passionate individuals dedicated to bringing you the best FoodFusion experience.</p>
                </div>
                <div class="text-center">
                    <p>Imagine a section here with photos and brief bios of the key people behind FoodFusion. This would add a personal touch and build trust with your audience. For example:</p>
                    <div style="display: flex; justify-content: space-around; flex-wrap: wrap; margin-top: 30px;">
                        <div style="max-width: 200px; margin: 15px;">
                            <img src="images/team1.jpg" alt="Chef Ana" style="border-radius: 50%; margin-bottom: 10px; height: 150px; width: 150px;">
                            <h4>Chef Ana Silva</h4>
                            <p style="font-size: 0.9em;">Head of Recipe Development</p>
                        </div>
                        <div style="max-width: 200px; margin: 15px;">
                            <img src="images/team2.jpg" alt="Mark Lee" style="border-radius: 50%; margin-bottom: 10px; height: 150px; width: 150px;">
                            <h4>Mark Lee</h4>
                            <p style="font-size: 0.9em;">Lead Web Developer</p>
                        </div>
                        <div style="max-width: 200px; margin: 15px;">
                            <img src="images/team3.jpg" alt="Sarah Chen" style="border-radius: 50%; margin-bottom: 10px; height: 150px; width: 150px;">
                            <h4>Sarah Chen</h4>
                            <p style="font-size: 0.9em;">Community Manager</p>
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
</body>
</html>