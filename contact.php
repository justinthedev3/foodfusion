<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact FoodFusion - Get In Touch</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@400;500;600&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
     <link rel="icon" href="assets/images/logo.png" type="image/png">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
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
                <h1>We'd Love to Hear From You</h1>
                <p class="lead">Whether you have a question, a recipe request, feedback on our platform, or just want to say hello, please don't hesitate to reach out.</p>
            </div>
        </header>
        <section class="section section-light">
            <div class="container">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 50px; align-items: flex-start;">
                    <div class="form-container" style="box-shadow: var(--box-shadow-subtle);">
                        <h2>Send Us a Message</h2>
                        <div id="contactFormFeedback" class="form-feedback" style="display:none;"></div>
                        <form id="contactForm" action="php_processing/contact_process.php" method="POST">
                            <div class="form-group">
                                <label for="contactName">Your Full Name <span style="color:var(--color-accent-primary);">*</span></label>
                                <input type="text" id="contactName" name="contactName" required placeholder="e.g., Jane Doe">
                            </div>
                            <div class="form-group">
                                <label for="contactEmail">Your Email Address <span style="color:var(--color-accent-primary);">*</span></label>
                                <input type="email" id="contactEmail" name="contactEmail" required placeholder="e.g., jane.doe@example.com">
                            </div>
                            <div class="form-group">
                                <label for="contactSubject">Subject <span style="color:var(--color-accent-primary);">*</span></label>
                                <input type="text" id="contactSubject" name="contactSubject" required placeholder="e.g., Recipe Question, Feedback">
                            </div>
                            <div class="form-group">
                                <label for="contactMessage">Your Message <span style="color:var(--color-accent-primary);">*</span></label>
                                <textarea id="contactMessage" name="contactMessage" rows="7" required placeholder="Write your message here..."></textarea>
                            </div>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-primary btn-large" id="submitContactFormBtn">
                                    <i class="fas fa-paper-plane" style="margin-right:10px;"></i> Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="contact-info-panel" style="padding-top: 20px;">
                        <h3>Other Ways to Connect</h3>
                        <p>We're always happy to connect with our community. Here are a few other ways you can reach us or stay updated:</p>
                        <ul style="list-style:none; padding-left:0;">
                            <li style="display:flex; align-items:center; margin-bottom:20px;">
                                <i class="fas fa-envelope fa-2x" style="color:var(--color-accent-secondary); margin-right:20px; width:30px; text-align:center;"></i>
                                <div>
                                    <strong style="font-family:var(--font-subheading);">Email Us Directly:</strong><br>
                                    <a href="mailto:hello@foodfusion.com">hello@foodfusion.com</a>
                                </div>
                            </li>
                            <li style="display:flex; align-items:center; margin-bottom:20px;">
                                <i class="fas fa-share-alt fa-2x" style="color:var(--color-accent-secondary); margin-right:20px; width:30px; text-align:center;"></i>
                                <div>
                                    <strong style="font-family:var(--font-subheading);">Follow Us on Social Media:</strong><br>
                                    <div class="footer-social-links" style="margin-bottom:0; margin-top:5px;">
                                        <a href="#" aria-label="Facebook" style="color:var(--color-accent-secondary);"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#" aria-label="Instagram" style="color:var(--color-accent-secondary);"><i class="fab fa-instagram"></i></a>
                                        <a href="#" aria-label="Pinterest" style="color:var(--color-accent-secondary);"><i class="fab fa-pinterest-p"></i></a>
                                    </div>
                                </div>
                            </li>
                            <li style="display:flex; align-items:center; margin-bottom:20px;">
                                <i class="fas fa-map-marker-alt fa-2x" style="color:var(--color-accent-secondary); margin-right:20px; width:30px; text-align:center;"></i>
                                <div>
                                    <strong style="font-family:var(--font-subheading);">Our (Conceptual) Office:</strong><br>
                                    123 Culinary Lane, Foodie City, FC 54321
                                </div>
                            </li>
                        </ul>
                       <div class="map-placeholder" style="border-radius:var(--border-radius); overflow:hidden; border: 1px solid var(--color-border);">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.1422937950147!2d-73.98731968482795!3d40.75889497932644!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25855c6480299%3A0x55194ec5a1ae072e!2sTimes%20Square!5e0!3m2!1sen!2sus!4v1612000000000!5m2!1sen!2sus" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    </div>
                </div>
            </div>
        </section>
            <section class="section section-medium">
                <div class="container">
                    <div class="section-title">
                        <h2>Frequently Asked Questions</h2>
                        <p class="subtitle">Have a quick question? You might find your answer here.</p>
                    </div>
                    <div class="faq-accordion">
                        <div class="faq-item" style="margin-bottom:15px; border:1px solid var(--color-border); border-radius:var(--border-radius);">
                            <button class="faq-question" style="width:100%; text-align:left; padding:15px 20px; background:var(--color-white); border:none; font-family:var(--font-subheading); font-size:1.1rem; cursor:pointer; display:flex; justify-content:space-between; align-items:center;">
                                How do I submit my own recipe?
                                <i class="fas fa-chevron-down" style="transition: transform 0.3s ease;"></i>
                            </button>
                            <div class="faq-answer" style="padding:0 20px; max-height:0; overflow:hidden; transition:max-height 0.4s ease-out, padding 0.4s ease-out; background:var(--color-white); border-top:1px solid var(--color-bg-secondary);">
                                <p style="padding-top:15px;">You can submit your recipe through our <a href="community.php">Community Cookbook</a> page! Just click on the "Share Your Recipe" button and fill out the form. Make sure you're logged in first.</p>
                            </div>
                        </div>
                        <div class="faq-item" style="margin-bottom:15px; border:1px solid var(--color-border); border-radius:var(--border-radius);">
                            <button class="faq-question" style="width:100%; text-align:left; padding:15px 20px; background:var(--color-white); border:none; font-family:var(--font-subheading); font-size:1.1rem; cursor:pointer; display:flex; justify-content:space-between; align-items:center;">
                                Can I use FoodFusion recipes for my blog/commercial use?
                                <i class="fas fa-chevron-down" style="transition: transform 0.3s ease;"></i>
                            </button>
                            <div class="faq-answer" style="padding:0 20px; max-height:0; overflow:hidden; transition:max-height 0.4s ease-out, padding 0.4s ease-out; background:var(--color-white); border-top:1px solid var(--color-bg-secondary);">
                                <p style="padding-top:15px;">All content on FoodFusion, including recipes and images, is protected by copyright. For any commercial use or extensive republication, please contact us for licensing inquiries. Sharing links to our recipes is always welcome!</p>
                            </div>
                        </div>
                        <div class="faq-item" style="margin-bottom:15px; border:1px solid var(--color-border); border-radius:var(--border-radius);">
                            <button class="faq-question" style="width:100%; text-align:left; padding:15px 20px; background:var(--color-white); border:none; font-family:var(--font-subheading); font-size:1.1rem; cursor:pointer; display:flex; justify-content:space-between; align-items:center;">
                                How is my personal data handled?
                                <i class="fas fa-chevron-down" style="transition: transform 0.3s ease;"></i>
                            </button>
                            <div class="faq-answer" style="padding:0 20px; max-height:0; overflow:hidden; transition:max-height 0.4s ease-out, padding 0.4s ease-out; background:var(--color-white); border-top:1px solid var(--color-bg-secondary);">
                                <p style="padding-top:15px;">We take your privacy very seriously. Please review our <a href="privacy_policy.php">Privacy Policy</a> for detailed information on how we collect, use, and protect your personal data.</p>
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
        // Simple FAQ Accordion
        document.querySelectorAll('.faq-question').forEach(button => {
            button.addEventListener('click', () => {
                const answer = button.nextElementSibling;
                const icon = button.querySelector('i');
                button.classList.toggle('active');
                if (button.classList.contains('active')) {
                    answer.style.maxHeight = answer.scrollHeight + "px";
                    answer.style.paddingTop = "15px";
                    answer.style.paddingBottom = "15px";
                    if(icon) icon.style.transform = 'rotate(180deg)';
                } else {
                    answer.style.maxHeight = 0;
                    answer.style.paddingTop = "0";
                    answer.style.paddingBottom = "0";
                    if(icon) icon.style.transform = 'rotate(0deg)';
                }
            });
        });
    </script>
</body>
</html>