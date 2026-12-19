<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Culinary Events - Workshops & Masterclasses | FoodFusion</title>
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
                <h1>Culinary Events & Workshops</h1>
                <p class="lead">Join us for exciting cooking masterclasses, interactive workshops, community cook-alongs, and special guest chef appearances. Enhance your skills and connect with fellow food lovers!</p>
            </div>
        </header>
        <section class="section section-light">
            <div class="container">
                <div class="event-filters" style="margin-bottom: 40px; padding: 20px; background-color: var(--color-bg-secondary); border-radius: var(--border-radius); display: flex; flex-wrap: wrap; gap: 20px; align-items: center;">
                    <h3 style="margin-right: 20px; margin-bottom: 0; font-size: 1.2rem;">Filter Events:</h3>
                    <div class="form-group" style="margin-bottom:0; flex-grow:1; min-width:180px;">
                        <label for="eventTypeFilter" class="sr-only">Event Type</label> 
                        <select id="eventTypeFilter" name="eventType" style="padding:10px; width:100%;">
                            <option value="">All Event Types</option>
                            <option value="workshop">Workshop</option>
                            <option value="masterclass">Masterclass</option>
                            <option value="cook-along">Cook-Along (Online)</option>
                            <option value="guest-chef">Guest Chef Special</option>
                            <option value="webinar">Webinar</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom:0; flex-grow:1; min-width:180px;">
                        <label for="eventDateFilter" class="sr-only">Date Range</label>
                        <input type="month" id="eventDateFilter" name="eventDate" style="padding:9px; width:100%;">
                    </div>
                    <button class="btn btn-primary" id="applyEventFiltersBtn" style="padding:10px 20px;">
                        <i class="fas fa-search" style="margin-right: 5px;"></i> Filter
                    </button>
                </div>
                <div id="eventsListingContainer">
                    <p id="eventsLoadingMessage" style="text-align:center; padding: 40px 0; font-size:1.2rem; color:var(--color-text-secondary);">
                        <i class="fas fa-spinner fa-spin fa-2x" style="color:var(--color-accent-primary); margin-bottom:15px; display:block;"></i>
                        Loading upcoming events...
                    </p>
                    <article class="event-card card" style="margin-bottom: 30px; display:flex; flex-direction:row; overflow:visible; box-shadow:var(--box-shadow-pronounced);">
                        <div class="event-card-image" style="flex: 0 0 300px; max-width:300px;">
                            <img src="https://images.unsplash.com/photo-1556910110-a5a63dfd53c5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=400&q=70" alt="Pasta Making Workshop" style="width:100%; height:100%; object-fit:cover; border-radius:var(--border-radius) 0 0 var(--border-radius);">
                        </div>
                        <div class="event-card-content card-content" style="flex-grow:1; display:flex; flex-direction:column;">
                            <div>
                                <span class="event-type-badge" style="background-color:var(--color-accent-highlight); color: var(--color-text-primary); padding: 4px 10px; border-radius:var(--border-radius); font-size:0.8em; font-family:var(--font-subheading); text-transform:uppercase; display:inline-block; margin-bottom:10px;">Workshop</span>
                                <h2 style="font-size:1.8rem; margin-bottom:8px;">Handmade Pasta Perfection Workshop</h2>
                                <p class="event-date-time" style="font-family:var(--font-subheading); color:var(--color-accent-secondary); font-weight:600; margin-bottom:15px;">
                                    <i class="fas fa-calendar-alt" style="margin-right:8px;"></i> Saturday, November 18, 2025<br>
                                    <i class="fas fa-clock" style="margin-right:8px;"></i> 2:00 PM - 5:00 PM (PST)
                                </p>
                                <p class="event-location" style="font-size:0.95em; margin-bottom:15px;">
                                    <i class="fas fa-map-marker-alt" style="margin-right:8px;"></i> FoodFusion Culinary Studio, Foodie City / Online via Zoom
                                </p>
                                <p class="event-description" style="font-size:0.95em; margin-bottom:auto;">
                                    Join Chef Isabella Rossi and learn the art of making fresh pasta from scratch! This hands-on workshop covers dough making, shaping various pasta types (tagliatelle, ravioli), and creating simple, delicious sauces. Suitable for all skill levels.
                                </p>
                            </div>
                            <div class="event-card-footer" style="margin-top:20px; padding-top:20px; border-top:1px solid var(--color-bg-secondary); display:flex; justify-content:space-between; align-items:center;">
                                <span class="event-price" style="font-size:1.2rem; font-family:var(--font-subheading); font-weight:600; color:var(--color-accent-primary);">$75 per person</span>
                                <a href="event_detail.php?id=1" class="btn btn-primary">
                                    <i class="fas fa-ticket-alt" style="margin-right:8px;"></i> Learn More & Register
                                </a>
                            </div>
                        </div>
                    </article>
                    <article class="event-card card" style="margin-bottom: 30px; display:flex; flex-direction:row; overflow:visible; box-shadow:var(--box-shadow-pronounced);">
                        <div class="event-card-image" style="flex: 0 0 300px; max-width:300px;">
                            <img src="https://images.unsplash.com/photo-1606103920205-089108a9be51?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=400&q=70" alt="Sourdough Masterclass" style="width:100%; height:100%; object-fit:cover; border-radius:var(--border-radius) 0 0 var(--border-radius);">
                        </div>
                        <div class="event-card-content card-content" style="flex-grow:1; display:flex; flex-direction:column;">
                           <div>
                                <span class="event-type-badge" style="background-color:var(--color-accent-highlight); color: var(--color-text-primary); padding: 4px 10px; border-radius:var(--border-radius); font-size:0.8em; font-family:var(--font-subheading); text-transform:uppercase; display:inline-block; margin-bottom:10px;">Online Masterclass</span>
                                <h2 style="font-size:1.8rem; margin-bottom:8px;">Artisan Sourdough Baking at Home</h2>
                                <p class="event-date-time" style="font-family:var(--font-subheading); color:var(--color-accent-secondary); font-weight:600; margin-bottom:15px;">
                                    <i class="fas fa-calendar-alt" style="margin-right:8px;"></i> Sunday, November 26, 2025 <br>
                                    <i class="fas fa-clock" style="margin-right:8px;"></i> 10:00 AM - 1:00 PM (EST)
                                </p>
                                <p class="event-location" style="font-size:0.95em; margin-bottom:15px;">
                                    <i class="fas fa-video" style="margin-right:8px;"></i> Live Online via Zoom (Recording available)
                                </p>
                                <p class="event-description" style="font-size:0.95em; margin-bottom:auto;">
                                   Unlock the secrets to baking beautiful, crusty sourdough bread in your own kitchen. This comprehensive online masterclass covers starter maintenance, dough handling, shaping, and baking techniques.
                                </p>
                            </div>
                            <div class="event-card-footer" style="margin-top:20px; padding-top:20px; border-top:1px solid var(--color-bg-secondary); display:flex; justify-content:space-between; align-items:center;">
                                <span class="event-price" style="font-size:1.2rem; font-family:var(--font-subheading); font-weight:600; color:var(--color-accent-primary);">$49 (Early Bird)</span>
                                <a href="event_detail.php?id=2" class="btn btn-primary">
                                    <i class="fas fa-ticket-alt" style="margin-right:8px;"></i> Book Your Spot
                                </a>
                            </div>
                        </div>
                        <div class="swiper event-swiper-desktop">
                            <div class="swiper-wrapper" id="events-swiper-wrapper-desktop">
                                <div class="swiper">
                                    <div class="event-card">
                                        <img src="https://images.unsplash.com/photo-1540420773420-28507b0aa902?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=70" alt="Artisan Bread Baking Class">
                                        <div class="event-content">
                                            <span class="event-type">Masterclass</span>
                                            <h3>Artisan Bread Baking</h3>
                                            <p class="event-date"><i class="fas fa-calendar-alt"></i> Dec 2nd, 2025 - 10 AM</p>
                                            <p class="event-description">Unlock the secrets of perfect sourdough and other artisan breads.</p>
                                            <a href="event_detail.php?id=3" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper">
                                    <div class="event-card">
                                        <img src="https://images.unsplash.com/photo-1627907222043-9c06d83defb1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=70" alt="Knife Skills Workshop">
                                        <div class="event-content">
                                            <span class="event-type">Workshop</span>
                                            <h3>Essential Knife Skills</h3>
                                            <p class="event-date"><i class="fas fa-calendar-alt"></i> Dec 9th, 2025 - 2 PM</p>
                                            <p class="event-description">Chop, dice, and julienne like a pro! Covers fundamental techniques.</p>
                                            <a href="event_detail.php?id=4" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper">
                                     <div class="event-card">
                                        <img src="https://images.unsplash.com/photo-1586511925558-a4c6376fe65f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=70" alt="Thai Cooking Online">
                                        <div class="event-content">
                                            <span class="event-type">Online Cook-Along</span>
                                            <h3>Flavors of Thailand</h3>
                                            <p class="event-date"><i class="fas fa-calendar-alt"></i> Dec 16th, 2025 - 6 PM</p>
                                            <p class="event-description">Join us live online to cook a delicious three-course Thai meal.</p>
                                            <a href="event_detail.php?id=5" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper">
                                     <div class="event-card">
                                        <img src="https://images.unsplash.com/photo-1586511925558-a4c6376fe65f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=70" alt="Japanese Cooking Online">
                                        <div class="event-content">
                                            <span class="event-type">Online Cook-Along</span>
                                            <h3>Flavors of Japan</h3>
                                            <p class="event-date"><i class="fas fa-calendar-alt"></i> Dec 20th, 2025 - 6 PM</p>
                                            <p class="event-description">Join us live online to cook a delicious five-course Japanese meal.</p>
                                            <a href="event_detail.php?id=7" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper">
                                     <div class="event-card">
                                        <img src="https://images.unsplash.com/photo-1586511925558-a4c6376fe65f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=70" alt="Ghanaian Cooking Online">
                                        <div class="event-content">
                                            <span class="event-type">Online Cook-Along</span>
                                            <h3>Flavors of Ghana</h3>
                                            <p class="event-date"><i class="fas fa-calendar-alt"></i> Dec 24th, 2025 - 6 PM</p>
                                            <p class="event-description">Join us live online to cook a delicious three-course Ghanaian meal.</p>
                                            <a href="event_detail.php?id=7" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                                 <div class="swiper">
                                    <div class="event-card">
                                        <img src="https://images.unsplash.com/photo-1518133269779-993997934133?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=70" alt="Holiday Baking Fest">
                                        <div class="event-content">
                                            <span class="event-type">Special Event</span>
                                            <h3>Holiday Baking Fest</h3>
                                            <p class="event-date"><i class="fas fa-calendar-alt"></i> Dec 20th, 2025 - 1 PM</p>
                                            <p class="event-description">Get into the festive spirit with our holiday baking extravaganza!</p>
                                            <a href="event_detail.php?id=8" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center" style="margin-top: 40px;">
                            <a href="events.php" class="btn btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">View All Events</a>
                        </div>
                    </div>        
                    </article>
                </div>
                <div id="eventPaginationControls" style="text-align:center; margin-top:40px;">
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
            const applyEventFiltersBtn = document.getElementById('applyEventFiltersBtn');
            const eventsListingContainer = document.getElementById('eventsListingContainer');
            const eventsLoadingMessage = document.getElementById('eventsLoadingMessage');
            async function fetchAndDisplayEvents(filters = {}) {
                if(eventsLoadingMessage) eventsLoadingMessage.style.display = 'block';
                if(eventsListingContainer) eventsListingContainer.innerHTML = ''; // Clear for loading message
                const queryParams = new URLSearchParams(filters);
                // Example: php_api/get_events.php?eventType=workshop&eventDate=2023-11
                try {
                    // Replace with your actual API endpoint for events
                    const response = await fetch(`php_api/get_events.php?${queryParams.toString()}`);
                    const data = await response.json();
                    if(eventsLoadingMessage) eventsLoadingMessage.style.display = 'none';
                    if(!eventsListingContainer) return;
                    eventsListingContainer.innerHTML = ''; // Clear actual container content
                    if (data.success && data.events && data.events.length > 0) {
                        data.events.forEach(event => {
                            const eventCard = createEventCard(event);
                            eventsListingContainer.appendChild(eventCard);
                        });
                        // Add pagination if data.totalPages exists
                    } else {
                        eventsListingContainer.innerHTML = '<p style="text-align:center; padding: 30px 0;">No upcoming events match your criteria. Please check back soon!</p>';
                    }
                } catch (error) {
                    console.error("Error fetching events:", error);
                     if(eventsLoadingMessage) eventsLoadingMessage.style.display = 'none';
                     if(eventsListingContainer) eventsListingContainer.innerHTML = `<p style="text-align:center; padding: 30px 0;">Could not load events. Please try again later. Error: ${error.message}</p>`;
                }
            }
            function createEventCard(event) {
                const article = document.createElement('article');
                article.className = 'event-card card';
                article.style.marginBottom = '30px';
                article.style.display = 'flex';
                article.style.flexDirection = 'row'; // Ensure it's row for new styling
                article.style.overflow = 'visible';
                article.style.boxShadow = 'var(--box-shadow-pronounced)';
                let formattedDate = "Date N/A";
                let formattedTime = "Time N/A";
                if (event.event_date_start_js) {
                    const eventDateObj = new Date(event.event_date_start_js);
                    if (!isNaN(eventDateObj.getTime())) {
                        formattedDate = eventDateObj.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
                        formattedTime = eventDateObj.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
                    } else {
                        formattedDate = "Invalid Date";
                        formattedTime = "Invalid Time";
                    }
                }
                article.innerHTML = `
                    <div class="event-card-image" style="flex: 0 0 300px; max-width:300px;">
                        <img src="${event.image_url || 'https://via.placeholder.com/400x270/E8EAE3/2F3E46?text=Event'}" alt="${event.title}" style="width:100%; height:100%; object-fit:cover; border-radius:var(--border-radius) 0 0 var(--border-radius);">
                    </div>
                    <div class="event-card-content card-content" style="flex-grow:1; display:flex; flex-direction:column;">
                        <div>
                            <span class="event-type-badge" style="background-color:var(--color-accent-highlight); color: var(--color-text-primary); padding: 4px 10px; border-radius:var(--border-radius); font-size:0.8em; font-family:var(--font-subheading); text-transform:uppercase; display:inline-block; margin-bottom:10px;">${event.type || 'Event'}</span>
                            <h2 style="font-size:1.8rem; margin-bottom:8px;">${event.title}</h2>
                            <p class="event-date-time" style="font-family:var(--font-subheading); color:var(--color-accent-secondary); font-weight:600; margin-bottom:15px;">
                                <i class="fas fa-calendar-alt" style="margin-right:8px;"></i> ${formattedDate} <br>
                                <i class="fas fa-clock" style="margin-right:8px;"></i> ${formattedTime}
                            </p>
                            <p class="event-location" style="font-size:0.95em; margin-bottom:15px;">
                                <i class="fas ${event.location_type === 'online' ? 'fa-video' : 'fa-map-marker-alt'}" style="margin-right:8px;"></i> ${event.location || 'Online'}
                            </p>
                            <p class="event-description" style="font-size:0.95em; margin-bottom:auto;">
                                ${(event.description || 'Join us for an exciting culinary event.').substring(0,200)}...
                            </p>
                        </div>
                        <div class="event-card-footer" style="margin-top:20px; padding-top:20px; border-top:1px solid var(--color-bg-secondary); display:flex; justify-content:space-between; align-items:center;">
                            <span class="event-price" style="font-size:1.2rem; font-family:var(--font-subheading); font-weight:600; color:var(--color-accent-primary);">${event.price ? '$' + event.price : 'Free'}</span>
                            <a href="${event.details_url || 'event_detail.php?id=' + event.id}" class="btn btn-primary">
                                <i class="fas fa-ticket-alt" style="margin-right:8px;"></i> ${event.price ? 'Register Now' : 'Learn More'}
                            </a>
                        </div>
                    </div>
                `;
                return article;
            }
            if (applyEventFiltersBtn) {
                applyEventFiltersBtn.addEventListener('click', function() {
                    const eventType = document.getElementById('eventTypeFilter').value;
                    const eventDate = document.getElementById('eventDateFilter').value; // YYYY-MM
                    const filters = {};
                    if(eventType) filters.eventType = eventType;
                    if(eventDate) filters.eventMonth = eventDate;
                    fetchAndDisplayEvents(filters);
                });
            }
            // Initial load of events
            fetchAndDisplayEvents();
        });
    </script>
</body>
</html>