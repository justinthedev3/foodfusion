<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details - FoodFusion</title>
    <link rel="stylesheet" href="style.css">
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
    <main id="eventDetailPage">
        <section class="event-hero" id="eventHero">
            <div class="container">
                <p class="event-hero-meta" id="eventMeta"></p>
                <h1 id="eventTitleHero">Loading Event...</h1>
            </div>
        </section>
        <div class="event-page-wrapper">
            <div class="container">
                <div class="event-details-layout" id="eventDetailContent">
                    <div class="event-main-content">
                        <div class="event-tabs">
                            <button class="tab-button active" data-tab="tab-about">About</button>
                            <button class="tab-button" data-tab="tab-host">The Host</button>
                            <button class="tab-button" data-tab="tab-share">Share</button>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane active" id="tab-about">
                                <h3>Event Description</h3>
                                <p id="eventDescription"></p>
                                <h3>What to Expect</h3>
                                <p id="eventInclusions">All necessary ingredients and materials, a take-home recipe card, and light refreshments will be provided. For online classes, a detailed ingredient and equipment list will be sent one week prior to the event. Get ready for a fun, interactive, and delicious experience!</p>
                            </div>
                            <div class="tab-pane" id="tab-host">
                                <h3>Meet Your Host</h3>
                                <div class="organizer-profile">
                                    <img src="images/team1.jpg" alt="Event Organizer" id="organizerImage">
                                    <div>
                                        <h4 class="organizer-name" id="organizerName"></h4>
                                        <p class="organizer-bio" id="organizerBio">A passionate expert from the FoodFusion team, dedicated to sharing their love for culinary arts and helping you succeed in the kitchen. With years of experience, they make complex techniques approachable and fun.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="tab-share">
                                <h3>Share With Friends</h3>
                                <p>Know someone who would love this event? Share the details and cook together!</p>
                                <div class="social-share">
                                    <a href="#" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i> Facebook</a><br><br>
                                    <a href="#" aria-label="Share on Twitter"><i class="fab fa-twitter"></i> Twitter</a><br><br>
                                    <a href="#" aria-label="Share on Pinterest"><i class="fab fa-pinterest-p"></i> Pinterest</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <aside class="event-sidebar">
                        <div class="info-box">
                            <div class="info-box-header">
                                <p class="price" id="eventPrice"></p>
                            </div>
                            <div class="info-box-body">
                                <ul>
                                    <li><i class="fas fa-calendar-alt"></i><strong id="eventDate"></strong></li>
                                    <li><i class="fas fa-clock"></i><strong id="eventTime"></strong></li>
                                    <li><i id="locationIcon" class="fas fa-map-marker-alt"></i><strong id="eventLocation"></strong></li>
                                </ul>
                                <a href="#" class="btn" id="registerButton">Register Now</a>
                            </div>
                        </div>
                    </aside>
                </div>
                 <div id="eventNotFound" style="display: none;">
                    <h2>Event Not Found</h2>
                    <p>We're sorry, but the event you are looking for does not exist or may have been moved.</p>
                    <a href="events.php" class="btn">View All Events</a>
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
 
    <script src="script.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const allEventsData = {
        '1': { id: 1, title: 'Handmade Pasta Perfection Workshop', slug: 'handmade-pasta-perfection-workshop', description: 'Join Chef Isabella Rossi and learn the art of making fresh pasta from scratch! This hands-on workshop covers dough making, shaping various pasta types (tagliatelle, ravioli), and creating simple, delicious sauces. Suitable for all skill levels.', event_date_start: '2025-11-18 14:00:00', event_date_end: '2025-11-18 17:00:00', location_type: 'physical', location_details: 'FoodFusion Culinary Studio, Foodie City', image_url: 'images/event7.jpg', price: 75.00, organizer_name: 'Chef Isabella Rossi' },
        '2': { id: 2, title: 'Artisan Sourdough Baking at Home', slug: 'artisan-sourdough-baking-at-home', description: 'Unlock the secrets to baking beautiful, crusty sourdough bread in your own kitchen. This comprehensive online masterclass covers starter maintenance, dough handling, shaping, and baking techniques.', event_date_start: '2025-11-26 10:00:00', event_date_end: '2025-11-26 13:00:00', location_type: 'online', location_details: 'Live Online via Zoom', image_url: 'images/event1.jpg', price: 49.00, organizer_name: 'FoodFusion Academy' },
        '3': { id: 3, title: 'Artisan Bread Baking', slug: 'artisan-bread-baking-carousel', description: 'Unlock the secrets of perfect sourdough and other artisan breads with our expert baker. A deep dive into fermentation, shaping, and achieving that perfect crust and crumb.', event_date_start: '2025-12-02 10:00:00', event_date_end: '2025-12-02 14:00:00', location_type: 'physical', location_details: 'The Grand Bakery Hall, Downtown Foodie City', image_url: 'https://images.unsplash.com/photo-1649675602947-81a41c1ba4af?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', price: 95.00, organizer_name: 'Master Baker John Dough' },
        '4': { id: 4, title: 'Essential Knife Skills Workshop', slug: 'essential-knife-skills-workshop-carousel', description: 'Chop, dice, and julienne like a pro! This workshop covers all the fundamental knife techniques for safety and efficiency in the kitchen. Perfect for beginners and those looking to refine their skills.', event_date_start: '2025-12-09 14:00:00', event_date_end: '2025-12-09 16:30:00', location_type: 'physical', location_details: 'FoodFusion Demo Kitchen A', image_url: 'images/event2.jpg', price: 60.00, organizer_name: 'Chef Slice Masterson' },
        '5': { id: 5, title: 'Flavors of Thailand', slug: 'flavors-of-thailand-online-carousel', description: 'Join us live online to cook a delicious three-course Thai meal together from your own kitchen. We will explore classic dishes like Green Curry, Pad Thai, and Mango Sticky Rice.', event_date_start: '2025-12-16 18:00:00', event_date_end: '2025-12-16 20:30:00', location_type: 'online', location_details: 'Live Online via Zoom', image_url: 'images/event3.jpg', price: 35.00, organizer_name: 'Chef Pim Techamuanvivit' },
        '6': { id: 6, title: 'Japanese Cooking Online', slug: 'japanese-cooking-online-carousel', description: 'Join us live online to cook a delicious five-course Japanese meal. Learn the art of sushi, tempura, and more from the comfort of your home kitchen.', event_date_start: '2025-12-20 18:00:00', event_date_end: '2025-12-20 21:00:00', location_type: 'online', location_details: 'Interactive Zoom Session', image_url: 'images/event4.jpg', price: 40.00, organizer_name: 'Chef Kenji Tanaka' },
        '6': { id: 7, title: 'Flavors of Ghana', slug: 'flavors-of-ghana-online-carousel', description: 'Explore the rich and vibrant flavors of Ghanaian cuisine in this interactive online cook-along. We will prepare Banku, Jollof Rice, and Kelewele.', event_date_start: '2025-12-24 18:00:00', event_date_end: '2025-12-24 20:30:00', location_type: 'online', location_details: 'Live Online via Zoom', image_url: 'images/event5.jpg', price: 30.00, organizer_name: 'Chef Ama Badu' },
        '8': { id: 8, title: 'Holiday Baking Fest', slug: 'holiday-baking-fest-carousel', description: 'Get into the festive spirit with our holiday baking extravaganza! Learn to make classic holiday cookies, a stunning Yule log, and other delightful seasonal treats. Fun for the whole family!', event_date_start: '2025-12-22 13:00:00', event_date_end: '2025-12-22 17:00:00', location_type: 'physical', location_details: 'Community Hall B, Festive Square', image_url: 'images/event6.jpg', price: 50.00, organizer_name: 'The FoodFusion Bakers' }
    };
    function populatePage(event) {
        document.title = `${event.title} - FoodFusion`;
        document.getElementById('eventHero').style.backgroundImage = `url('${event.image_url}')`;
        document.getElementById('eventTitleHero').textContent = event.title;
        document.getElementById('eventMeta').textContent = `${event.location_type.toUpperCase()} EVENT • HOSTED BY ${event.organizer_name}`;
        document.getElementById('eventDescription').textContent = event.description;
        document.getElementById('organizerName').textContent = event.organizer_name;
        const startDate = new Date(event.event_date_start);
        const endDate = new Date(event.event_date_end);
        const dateOptions = { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' };
        document.getElementById('eventDate').textContent = startDate.toLocaleDateString('en-US', dateOptions);
        const timeOptions = { hour: 'numeric', minute: '2-digit', hour12: true };
        document.getElementById('eventTime').textContent = `${startDate.toLocaleTimeString('en-US', timeOptions)} - ${endDate.toLocaleTimeString('en-US', timeOptions)}`;
        document.getElementById('eventLocation').textContent = event.location_details;
        document.getElementById('locationIcon').className = event.location_type === 'online' ? 'fas fa-video' : 'fas fa-map-marker-alt';
        document.getElementById('eventPrice').textContent = event.price > 0 ? `$${event.price.toFixed(2)}` : 'Free';
    }
    function setupTabs() {
        const tabContainer = document.querySelector('.event-tabs');
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabPanes = document.querySelectorAll('.tab-pane');
        tabContainer.addEventListener('click', function(e) {
            const clickedButton = e.target.closest('.tab-button');
            if (!clickedButton) return;
            tabButtons.forEach(button => button.classList.remove('active'));
            clickedButton.classList.add('active');
            const targetTab = clickedButton.dataset.tab;
            tabPanes.forEach(pane => {
                if (pane.id === targetTab) {
                    pane.classList.add('active');
                } else {
                    pane.classList.remove('active');
                }
            });
        });
    }
    function displayNotFound() {
        document.getElementById('eventDetailPage').innerHTML = `<div class="container" id="eventNotFound" style="display: block; text-align: center; padding: 5rem 0;"><h2>Event Not Found</h2><p>We're sorry, but the event you are looking for does not exist or may have been moved.</p><a href="events.php" class="btn">View All Events</a></div>`;
    }
    const urlParams = new URLSearchParams(window.location.search);
    const eventId = urlParams.get('id');
    const eventData = allEventsData[eventId];
    if (eventData) {
        populatePage(eventData);
        populateRelatedEvents(eventId);
        setupTabs();
    } else {
        displayNotFound();
    }
});
</script>
</body>
</html>