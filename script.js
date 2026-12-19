document.addEventListener('DOMContentLoaded', function() {

    const header = document.querySelector('.main-header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    const mobileNavToggle = document.querySelector('.mobile-nav-toggle');
    const navLinks = document.querySelector('.main-nav .nav-links');
    const mainNav = document.querySelector('.main-nav');
    const navAuth = document.querySelector('.main-nav .nav-auth');

    let mobileAuthWrapper = null;

    function relocateAuthForViewport() {
        if (!navAuth || !navLinks || !mainNav) return;

        if (window.innerWidth <= 1024) {
            if (!mobileAuthWrapper) {
                mobileAuthWrapper = document.createElement('li');
                mobileAuthWrapper.className = 'mobile-auth-item';
            }
            if (!mobileAuthWrapper.contains(navAuth)) {
                mobileAuthWrapper.appendChild(navAuth);
                navLinks.appendChild(mobileAuthWrapper);
            }
        } else {
            if (mobileAuthWrapper && mobileAuthWrapper.contains(navAuth)) {
                if (mobileNavToggle && mobileNavToggle.parentNode === mainNav) {
                    mainNav.insertBefore(navAuth, mobileNavToggle);
                } else {
                    mainNav.appendChild(navAuth);
                }
                mobileAuthWrapper.remove();
            }
        }
    }

    relocateAuthForViewport();
    window.addEventListener('resize', relocateAuthForViewport);

    if (mobileNavToggle && navLinks && mainNav) {
        mobileNavToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            mobileNavToggle.classList.toggle('active');
            mainNav.classList.toggle('nav-open');
        });
    }

    function setActiveNavLink() {
        const currentPage = window.location.pathname.split("/").pop() || "index.php";
        const navLinksAnchors = document.querySelectorAll('.main-nav .nav-links a');
        navLinksAnchors.forEach(link => {
            const href = link.getAttribute('href') || '';
            const linkPage = href.split("/").pop();
            if (linkPage === currentPage) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }
    setActiveNavLink();

    const navLoginBtn = document.getElementById('navLoginBtn');
    const navRegisterBtn = document.getElementById('navRegisterBtn');
    const navUserProfileDiv = document.getElementById('navUserProfile');
    const navUserAvatarImg = document.getElementById('navUserAvatar');
    const navUserNameSpan = document.getElementById('navUserName');
    const navLogoutBtn = document.getElementById('navLogoutBtn');

    const modalOverlay = document.getElementById('joinUsModalOverlay');
    const openModalButtons = document.querySelectorAll('.open-join-modal');
    const closeModalBtn = document.getElementById('closeJoinModalBtn');
    const modalForm = document.getElementById('modalForm');
    const modalTitleEl = document.getElementById('modalTitle');
    const modalSubmitButtonEl = document.getElementById('modalSubmitButton');
    const switchToLoginLink = document.getElementById('switchToLogin');
    const switchToRegisterLink = document.getElementById('switchToRegister');

    function setupModalFor(type) {
        if (!modalForm || !modalTitleEl || !modalSubmitButtonEl) return;
        const registerSpecificFields = modalForm.querySelectorAll('[data-form-type="register"]');
        const commonFields = modalForm.querySelectorAll('[data-form-type="common"]');
        const registerFooterText = document.getElementById('registerFooterText');
        const loginFooterText = document.getElementById('loginFooterText');

        registerSpecificFields.forEach(el => el.style.display = (type === 'register') ? '' : 'none');
        commonFields.forEach(el => el.style.display = '');

        if (type === 'register') {
            modalTitleEl.innerHTML = 'Join <a href="index.php" class="logo" style="font-size:inherit; display:inline; vertical-align:baseline;">Food<span>Fusion</span></a>';
            modalSubmitButtonEl.textContent = 'Create Account';
            modalForm.action = modalForm.dataset.registerAction || 'php_processing/register_process.php';
            if (registerFooterText) registerFooterText.style.display = '';
            if (loginFooterText) loginFooterText.style.display = 'none';
        } else if (type === 'login') {
            modalTitleEl.innerHTML = 'Login to <a href="index.php" class="logo" style="font-size:inherit; display:inline; vertical-align:baseline;">Food<span>Fusion</span></a>';
            modalSubmitButtonEl.textContent = 'Login';
            modalForm.action = modalForm.dataset.loginAction || 'php_processing/login_process.php';
            if (registerFooterText) registerFooterText.style.display = 'none';
            if (loginFooterText) loginFooterText.style.display = '';
        }
        modalForm.reset();
        const existingFeedback = modalForm.querySelector('.form-feedback');
        if (existingFeedback) existingFeedback.remove();
    }

    function openModal(modalType = 'register') {
        if (modalOverlay) {
            setupModalFor(modalType);
            modalOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal() {
        if (modalOverlay) {
            modalOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    window.openModal = openModal;
    window.closeModal = closeModal;

    openModalButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            const type = e.currentTarget.dataset.modalType || 'register';
            openModal(type);
        });
    });

    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if (modalOverlay) modalOverlay.addEventListener('click', (event) => {
        if (event.target === modalOverlay) closeModal();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modalOverlay && modalOverlay.classList.contains('active')) closeModal();
    });
    if (switchToLoginLink) switchToLoginLink.addEventListener('click', (e) => { e.preventDefault(); setupModalFor('login'); });
    if (switchToRegisterLink) switchToRegisterLink.addEventListener('click', (e) => { e.preventDefault(); setupModalFor('register'); });

    async function fetchAuthStatus() {
        try {
            const response = await fetch('php_api/auth_status.php', { credentials: 'include' });
            if (!response.ok) {
                return { loggedIn: false };
            }
            return await response.json();
        } catch (error) {
            return { loggedIn: false };
        }
    }

    function updateNavBasedOnAuth(isLoggedIn, userInfo = null) {
        if (isLoggedIn && userInfo) {
            if (navLoginBtn) navLoginBtn.style.display = 'none';
            if (navRegisterBtn) navRegisterBtn.style.display = 'none';
            if (navUserProfileDiv) navUserProfileDiv.style.display = 'flex';
            if (navUserAvatarImg) navUserAvatarImg.src = userInfo.avatarUrl || 'assets/images/avatars/default_avatar.jpg';
            if (navUserNameSpan) navUserNameSpan.textContent = userInfo.username || userInfo.firstName || 'User';
            if (navLogoutBtn) navLogoutBtn.style.display = 'inline-block';
        } else {
            if (navLoginBtn) navLoginBtn.style.display = 'inline-block';
            if (navRegisterBtn) navRegisterBtn.style.display = 'inline-block';
            if (navUserProfileDiv) navUserProfileDiv.style.display = 'none';
            if (navLogoutBtn) navLogoutBtn.style.display = 'none';
        }
    }

    window.fetchAuthStatus = fetchAuthStatus;
    window.updateNavBasedOnAuth = updateNavBasedOnAuth;

    const logoutConfirmModal = document.getElementById('logoutConfirmModal');
    const closeLogoutModalBtn = document.getElementById('closeLogoutModalBtn');
    const cancelLogoutBtn = document.getElementById('cancelLogoutBtn');
    const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');

    async function handleLogout() {
        try {
            const response = await fetch('php_processing/logout_process.php', {
                method: 'POST',
                credentials: 'include'
            });

            const responseText = await response.text();
            let result = null;
            try {
                result = JSON.parse(responseText);
            } catch (e) {
                result = null;
            }

            if (!response.ok || !result || !result.success) {
                throw new Error((result && result.message) || 'Logout failed. Please try again.');
            }

            updateNavBasedOnAuth(false);
            window.location.href = result.redirect_url || 'index.php';
        } catch (error) {
            alert(error.message || 'An error occurred during logout.');
        }
    }

    function openLogoutModal() {
        if (logoutConfirmModal) {
            logoutConfirmModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        } else {
            handleLogout();
        }
    }

    function closeLogoutModal() {
        if (logoutConfirmModal) {
            logoutConfirmModal.classList.remove('active');
            if (!document.querySelector('.modal-overlay.active')) {
                document.body.style.overflow = '';
            }
        }
    }

    if (navLogoutBtn) {
        navLogoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            openLogoutModal();
        });
    }

    if (confirmLogoutBtn) {
        confirmLogoutBtn.addEventListener('click', () => {
            closeLogoutModal();
            handleLogout();
        });
    }

    if (cancelLogoutBtn) cancelLogoutBtn.addEventListener('click', closeLogoutModal);
    if (closeLogoutModalBtn) closeLogoutModalBtn.addEventListener('click', closeLogoutModal);
    if (logoutConfirmModal) {
        logoutConfirmModal.addEventListener('click', (event) => {
            if (event.target === logoutConfirmModal) closeLogoutModal();
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && logoutConfirmModal && logoutConfirmModal.classList.contains('active')) {
            closeLogoutModal();
        }
    });

    if (navUserProfileDiv) navUserProfileDiv.addEventListener('click', () => { window.location.href = 'profile.php'; });

    if (modalForm) {
        modalForm.addEventListener('submit', async function(event) {
            event.preventDefault();
            const formData = new FormData(modalForm);
            const submitButton = modalForm.querySelector('button[type="submit"]');
            const originalButtonText = submitButton.textContent;
            const actionUrl = modalForm.action;

            submitButton.disabled = true;
            submitButton.textContent = 'Processing...';
            const existingFeedback = modalForm.querySelector('.form-feedback');
            if (existingFeedback) existingFeedback.remove();

            try {
                const response = await fetch(actionUrl, {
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
                    throw new Error('Server returned an unexpected response. Please try again.');
                }

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Authentication failed. Please try again.');
                }

                const feedbackElement = document.createElement('div');
                feedbackElement.className = 'form-feedback success';
                feedbackElement.textContent = result.message;
                modalForm.prepend(feedbackElement);

                modalForm.reset();

                if (result.loggedInUserInfo && typeof updateNavBasedOnAuth === 'function') {
                    updateNavBasedOnAuth(true, result.loggedInUserInfo);
                }

                setTimeout(() => {
                    closeModal();
                    if (result.redirect_url) {
                        window.location.href = result.redirect_url;
                    }
                }, 1500);

            } catch (error) {
                const feedbackElement = document.createElement('div');
                feedbackElement.className = 'form-feedback error';
                feedbackElement.textContent = error.message;
                modalForm.prepend(feedbackElement);
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
        });
    }

    const cookieConsentBanner = document.getElementById('cookieConsentBanner');
    const acceptCookiesBtn = document.getElementById('acceptCookiesBtn');
    if (!localStorage.getItem('foodFusionCookieConsent') && cookieConsentBanner) {
        setTimeout(() => cookieConsentBanner.classList.add('show'), 1500);
    } else if (cookieConsentBanner) {
        cookieConsentBanner.style.display = 'none';
    }
    if (acceptCookiesBtn && cookieConsentBanner) {
        acceptCookiesBtn.addEventListener('click', () => {
            localStorage.setItem('foodFusionCookieConsent', 'true');
            cookieConsentBanner.classList.remove('show');
            setTimeout(() => cookieConsentBanner.style.display = 'none', 600);
        });
    }

    const currentYearSpan = document.getElementById('currentYear');
    if (currentYearSpan) currentYearSpan.textContent = new Date().getFullYear();

    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', async function(event) {
            event.preventDefault();
            const formData = new FormData(contactForm);
            const feedbackElement = document.getElementById('contactFormFeedback');
            const submitButton = contactForm.querySelector('button[type="submit"]');
            const originalButtonHTML = submitButton.innerHTML;

            submitButton.disabled = true;
            submitButton.textContent = 'Sending...';
            if (feedbackElement) feedbackElement.style.display = 'none';

            try {
                const response = await fetch(contactForm.action, {
                    method: 'POST',
                    body: formData,
                    credentials: 'include'
                });
                const responseText = await response.text();
                let data = null;
                try {
                    data = JSON.parse(responseText);
                } catch (e) {
                    data = null;
                }

                if (!data) {
                    throw new Error('Server returned an unexpected response.');
                }
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Failed to send message.');
                }

                if (feedbackElement) {
                    feedbackElement.textContent = data.message;
                    feedbackElement.className = 'form-feedback success';
                    feedbackElement.style.display = 'block';
                }
                contactForm.reset();
            } catch (error) {
                if (feedbackElement) {
                    feedbackElement.textContent = error.message;
                    feedbackElement.className = 'form-feedback error';
                    feedbackElement.style.display = 'block';
                }
            } finally {
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonHTML;
            }
        });
    }

    const desktopSwiperContainer = document.querySelector('.event-swiper-desktop');
    const mobileSwiperContainer = document.querySelector('.event-swiper-mobile');
    const desktopSwiperWrapper = document.getElementById('events-swiper-wrapper-desktop');
    const mobileSwiperWrapper = document.getElementById('events-swiper-wrapper-mobile');
    let desktopSwiperInstance = null;
    let mobileSwiperInstance = null;

    const track = document.querySelector('.carousel-track');
    if (track) {
        const slides = Array.from(track.children);
        const nextButton = document.querySelector('.carousel-container .next-btn');
        const prevButton = document.querySelector('.carousel-container .prev-btn');

        if (slides.length > 0) {
            let slideWidth = slides[0].getBoundingClientRect().width;
            let currentIndex = 0;
            const totalSlides = slides.length;

            const updateSlideWidth = () => {
                if (track.offsetParent === null) return;
                slideWidth = slides[0].getBoundingClientRect().width;
                if (slideWidth === 0 && slides.length > 0) {
                    for (let i = 0; i < slides.length; i++) {
                        if (slides[i].getBoundingClientRect().width > 0) {
                            slideWidth = slides[i].getBoundingClientRect().width;
                            break;
                        }
                    }
                }
                track.style.transform = 'translateX(-' + slideWidth * currentIndex + 'px)';
            };

            const moveToSlide = (targetIndex) => {
                if (slideWidth === 0) updateSlideWidth();
                if (slideWidth === 0) return;
                track.style.transform = 'translateX(-' + slideWidth * targetIndex + 'px)';
                currentIndex = targetIndex;
            };

            if (nextButton) {
                nextButton.addEventListener('click', () => {
                    const nextIndex = (currentIndex + 1) % totalSlides;
                    moveToSlide(nextIndex);
                });
            }

            if (prevButton) {
                prevButton.addEventListener('click', () => {
                    const prevIndex = (currentIndex - 1 + totalSlides) % totalSlides;
                    moveToSlide(prevIndex);
                });
            }

            let autoPlayInterval = null;
            const startAutoPlay = () => {
                if (autoPlayInterval) clearInterval(autoPlayInterval);
                if (totalSlides > 1) {
                    autoPlayInterval = setInterval(() => {
                        const nextIndex = (currentIndex + 1) % totalSlides;
                        moveToSlide(nextIndex);
                    }, 5000);
                }
            };

            if (track.parentElement) {
                track.parentElement.addEventListener('mouseenter', () => {
                    if (autoPlayInterval) clearInterval(autoPlayInterval);
                });
                track.parentElement.addEventListener('mouseleave', startAutoPlay);
            }

            window.addEventListener('resize', () => {
                updateSlideWidth();
                moveToSlide(currentIndex);
            });

            updateSlideWidth();
            startAutoPlay();
        } else {
            if (nextButton) nextButton.style.display = 'none';
            if (prevButton) prevButton.style.display = 'none';
        }
    }

    const eventsData = [
        { id: 'event1', title: 'Artisan Bread Baking', date: 'Dec 2nd, 2025 - 10 AM', description: 'Unlock secrets of sourdough.', image_url: 'images/event1.jpg', type: 'Masterclass', registration_url: 'event_detail.php?id=3' },
        { id: 'event2', title: 'Essential Knife Skills', date: 'Dec 9th, 2025 - 2 PM', description: 'Chop, dice, and julienne like a pro!', image_url: 'images/event2.jpg', type: 'Workshop', registration_url: 'event_detail.php?id=4' },
        { id: 'event3', title: 'Flavors of Thailand', date: 'Dec 16th, 2025 - 6 PM', description: 'Cook a delicious three-course Thai meal.', image_url: 'images/event3.jpg', type: 'Online Cook-Along', registration_url: 'event_detail.php?id=5' },
        { id: 'event5', title: 'Flavors of Ghana', date: 'Dec 24th, 2025 - 6 PM', description: 'Join us live online to cook a delicious three-course Ghanaian meal.', image_url: 'images/event5.jpg', type: 'Online Cook-Along', registration_url: 'event_detail.php?id=7' },
        { id: 'event6', title: 'Holiday Baking Fest', date: 'Dec 20th, 2025 - 1 PM', description: 'Get into the festive spirit!', image_url: 'images/event6.jpg', type: 'Special Event', registration_url: 'event_detail.php?id=8' }
    ];

    function createEventSlideHTML(event) {
        let displayDateSlide = "Date N/A";
        let displayTimeSlide = "";
        if (event.date) {
            const parts = event.date.split(' - ');
            displayDateSlide = parts[0] || "Date N/A";
            displayTimeSlide = parts[1] || "";
        }

        return `
            <div class="swiper-slide">
                <div class="event-slide-card">
                    <img src="${event.image_url || 'https://via.placeholder.com/600x400/E8EAE3/2F3E46?text=Event'}" alt="${event.title}">
                    <div class="event-slide-content">
                        <span class="event-slide-type">${event.type || 'Special Event'}</span>
                        <h3>${event.title}</h3>
                        <p class="event-slide-date"><i class="fas fa-calendar-alt"></i> ${displayDateSlide} ${displayTimeSlide ? ' - ' + displayTimeSlide : ''}</p>
                        <p class="event-slide-description">${(event.description || 'Exciting upcoming event.').substring(0, 100)}...</p>
                        <a href="${event.registration_url}" class="btn btn-sm btn-primary" style="background-color: var(--color-accent-highlight); color: var(--color-text-primary);">Learn More</a>
                    </div>
                </div>
            </div>
        `;
    }

    let slidesPopulated = false;
    function populateAllSwiperSlides() {
        if (slidesPopulated || !desktopSwiperWrapper || !mobileSwiperWrapper) return;

        desktopSwiperWrapper.innerHTML = '';
        mobileSwiperWrapper.innerHTML = '';

        if (eventsData && eventsData.length > 0) {
            eventsData.forEach(event => {
                const slideHTML = createEventSlideHTML(event);
                desktopSwiperWrapper.insertAdjacentHTML('beforeend', slideHTML);
                mobileSwiperWrapper.insertAdjacentHTML('beforeend', slideHTML);
            });
        } else {
            const noEventsMsg = '<div class="swiper-slide" style="width:100%; text-align:center; align-items:center;"><p style="color:var(--color-white); padding:20px;">No upcoming events found.</p></div>';
            desktopSwiperWrapper.innerHTML = noEventsMsg;
            mobileSwiperWrapper.innerHTML = noEventsMsg;
        }
        slidesPopulated = true;
    }

    function initDesktopSwiper() {
        if (desktopSwiperInstance) desktopSwiperInstance.destroy(true, true);
        if (!desktopSwiperContainer || desktopSwiperWrapper.children.length === 0) return;
        desktopSwiperInstance = new Swiper('.event-swiper-desktop', {
            direction: 'horizontal',
            slidesPerView: 1,
            spaceBetween: 20,
            loop: desktopSwiperWrapper.children.length > 3,
            grabCursor: true,
            autoplay: { delay: 5500, disableOnInteraction: false },
            pagination: { el: '.event-swiper-desktop-pagination', clickable: true },
            navigation: { nextEl: '.event-swiper-desktop-button-next', prevEl: '.event-swiper-desktop-button-prev' },
            breakpoints: { 768: { slidesPerView: 2, spaceBetween: 30 }, 1024: { slidesPerView: 3, spaceBetween: 30 } }
        });
    }

    function initMobileSwiper() {
        if (mobileSwiperInstance) mobileSwiperInstance.destroy(true, true);
        if (!mobileSwiperContainer || mobileSwiperWrapper.children.length === 0) return;
        mobileSwiperInstance = new Swiper('.event-swiper-mobile', {
            direction: 'vertical',
            slidesPerView: 1,
            spaceBetween: 25,
            loop: mobileSwiperWrapper.children.length > 1,
            grabCursor: true,
            pagination: { el: '.event-swiper-mobile-pagination', clickable: true }
        });
    }

    function handleSwiperInitialization() {
        const screenWidth = window.innerWidth;
        if (screenWidth < 768) {
            if (desktopSwiperInstance && !desktopSwiperInstance.destroyed) { desktopSwiperInstance.destroy(true, true); desktopSwiperInstance = null; }
            if (desktopSwiperContainer) desktopSwiperContainer.style.display = 'none';
            if (mobileSwiperContainer) mobileSwiperContainer.style.display = 'block';
            if (!mobileSwiperInstance || mobileSwiperInstance.destroyed) initMobileSwiper();
        } else {
            if (mobileSwiperInstance && !mobileSwiperInstance.destroyed) { mobileSwiperInstance.destroy(true, true); mobileSwiperInstance = null; }
            if (mobileSwiperContainer) mobileSwiperContainer.style.display = 'none';
            if (desktopSwiperContainer) desktopSwiperContainer.style.display = 'block';
            if (!desktopSwiperInstance || desktopSwiperInstance.destroyed) initDesktopSwiper();
        }
    }

    if (desktopSwiperContainer && mobileSwiperContainer && typeof Swiper !== 'undefined') {
        populateAllSwiperSlides();
        handleSwiperInitialization();
        let resizeTimeoutSwiper;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeoutSwiper);
            resizeTimeoutSwiper = setTimeout(handleSwiperInitialization, 250);
        });
    }

    async function initializePage() {
        const authData = await fetchAuthStatus();
        updateNavBasedOnAuth(authData.loggedIn, authData.userInfo);
    }
    initializePage();

});