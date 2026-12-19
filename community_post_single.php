<?php
require_once 'php_includes/config.php';

$post_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$post = null;
$page_title = "Community Post Not Found";

// Use our function to check login status before we render the page
$isUserLoggedIn = is_logged_in();

if ($post_id) {
    try {
        $sql = "SELECT p.*, 
                       u.first_name as author_first_name,
                       u.last_name as author_last_name,
                       u.avatar_url as author_avatar_url
                FROM community_posts p
                JOIN users u ON p.user_id = u.id
                WHERE p.id = :post_id AND p.is_approved = TRUE";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':post_id', $post_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($post) {
            $page_title = escape_html($post['title']);
        }

    } catch (PDOException $e) {
        error_log("Error fetching community post (ID: $post_id): " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - FoodFusion Community</title>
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
        <?php if ($post): ?>

            <header class="page-header">
                <div class="container">
                    <h1><?php echo escape_html($post['title']); ?></h1>
                    <p class="lead">A contribution from our wonderful community.</p>
                </div>
            </header>

            <section class="section section-light">
                <div class="container">
                    <article style="max-width: 800px; margin: 0 auto; background: var(--wfk-white); padding: 30px 40px; border-radius: var(--border-radius-large); box-shadow: var(--shadow-strong);">
                        
                        <div class="post-meta-info" style="margin-bottom: 25px; display:flex; align-items:center; flex-wrap:wrap; gap:15px; padding-bottom:20px; border-bottom:1px solid var(--wfk-border);">
                            <img src="<?php echo escape_html($post['author_avatar_url'] ?? 'assets/images/avatars/default_avatar.jpg'); ?>" alt="<?php echo escape_html($post['author_first_name']); ?>'s Avatar" style="width: 60px; height: 60px; border-radius: 50%;">
                            <div>
                                <h3 style="margin-bottom: 0; font-size: 1.1rem; color: var(--wfk-text-primary);">Shared by <?php echo escape_html($post['author_first_name'] . ' ' . $post['author_last_name']); ?></h3>
                                <span style="font-size:0.9em; color:var(--wfk-text-secondary);"><?php echo date("F j, Y", strtotime($post['created_at'])); ?></span>
                            </div>
                            <span class="post-type-badge" style="margin-left:auto; background-color:var(--wfk-accent-secondary); color: var(--wfk-white); padding: 5px 12px; border-radius:var(--border-radius); font-size:0.8em; font-family:var(--font-heading); text-transform:uppercase;">
                                <?php echo escape_html(ucfirst($post['post_type'])); ?>
                            </span>
                        </div>

                        <?php if (!empty($post['image_url'])): ?>
                        <div class="post-main-image-container" style="margin-bottom: 30px;">
                             <img src="<?php echo escape_html($post['image_url']); ?>" alt="<?php echo escape_html($post['title']); ?>" style="width: 100%; border-radius: var(--border-radius);">
                        </div>
                        <?php endif; ?>

                        <div class="post-content-area" style="line-height: 1.8; font-size: 1.05rem; white-space: pre-wrap; word-wrap: break-word;">
                            <?php echo escape_html($post['content']); ?>
                        </div>

                        <div class="post-actions" style="margin-top: 30px; padding-top:20px; border-top: 1px solid var(--wfk-border); text-align:right;">
                            <button class="btn btn-sm btn-outline-primary" id="likePostBtn"><i class="far fa-thumbs-up" style="margin-right: 5px;"></i> Like (<?php echo $post['like_count']; ?>)</button>
                            <button class="btn btn-sm btn-secondary" id="sharePostBtn" style="margin-left:10px;"><i class="fas fa-share-alt" style="margin-right: 5px;"></i> Share</button>
                        </div>
                    </article>
                        
                    <div class="comments-section" style="max-width: 800px; margin: 60px auto 0; padding-top:40px; border-top: 2px solid var(--wfk-accent-primary);">
                        <h2>Community Discussion (<span id="commentCount">0</span>)</h2>
                        
                        <div id="commentFormWrapper" class="form-container" style="margin-top:20px; padding:30px; background-color: var(--wfk-bg-secondary); box-shadow:none;">
                            <?php if ($isUserLoggedIn): ?>
                                <h3>Join the Conversation</h3>
                                <div id="commentFormFeedback" class="form-feedback" style="display:none;"></div>
                                <form id="newCommentForm" action="php_processing/submit_community_comment.php" method="POST">
                                    <input type="hidden" name="post_id" value="<?php echo escape_html($post['id']); ?>">
                                    <div class="form-group">
                                        <label for="commentText">Your Comment</label>
                                        <textarea name="comment_text" id="commentText" rows="4" required placeholder="Share your thoughts..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Post Comment</button>
                                </form>
                            <?php else: ?>
                                <p id="loginToCommentPrompt" style="text-align:center; margin: 0;">
                                    Please <a href="#" class="open-join-modal" data-modal-type="login">login</a> or <a href="#" class="open-join-modal" data-modal-type="register">register</a> to join the discussion.
                                </p>
                            <?php endif; ?>
                        </div>
                        
                        <div id="commentsListContainer" style="margin-top: 30px;">
                            <p style="text-align:center; padding: 20px; color:var(--wfk-text-secondary);"><i class="fas fa-spinner fa-spin"></i> Loading discussion...</p>
                        </div>
                    </div>

                </div>
            </section>

        <?php else: ?>

            <section class="section section-light text-center">
                <div class="container">
                    <div style="max-width: 600px; margin: 40px auto;">
                        <i class="fas fa-exclamation-circle fa-4x" style="color: var(--wfk-accent-primary); margin-bottom:20px;"></i>
                        <h2>Oops! Post Not Found</h2>
                        <p class="lead">We're sorry, but the community post you're looking for could not be found. It may have been removed or is pending approval.</p>
                        <a href="community.php" class="btn btn-primary">Return to the Community Cookbook</a>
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
                    <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                  </div>
              </div>
            <p class="footer-copyright">© <span id="currentYear"></span> FoodFusion. All Rights Reserved. Crafted with <span style="color: var(--wfk-accent-primary);"><i class="fas fa-heart"></i></span>.</p>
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
        <p>We use cookies to enhance your browsing experience and analyze our traffic. By clicking "Accept", you consent to our use of cookies. <a href="#">Read our Cookie Policy</a>.</p>
        <button class="btn btn-sm" id="acceptCookiesBtn" style="background-color: var(--wfk-accent-secondary);">Accept</button>
    </div>

    <script src="script.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const postId = <?php echo $post ? json_encode((int)$post['id']) : 'null'; ?>;
        if (!postId) return;
        const likeBtn = document.getElementById('likePostBtn');
        const likeCountSpan = document.getElementById('likeCount');
        const likeIcon = likeBtn ? likeBtn.querySelector('i') : null;
        const shareBtn = document.getElementById('sharePostBtn');
        const commentsContainer = document.getElementById('commentsListContainer');
        const newCommentForm = document.getElementById('newCommentForm');
        const feedbackEl = document.getElementById('commentFormFeedback');
        const commentCountSpan = document.getElementById('commentCount');

        let isLikedByUser = false;
            // --- NEW: Toast Notification Function ---
             function showToast(message, type = 'info') {
                       // Remove any existing toast
                       const existingToast = document.querySelector('.toast-notification');
                       if (existingToast) {
                           existingToast.remove();
                       }
                   
                       // Create the toast element
                       const toast = document.createElement('div');
                       toast.className = `toast-notification ${type}`; // e.g., 'liked', 'unliked'

                       let iconClass = 'fas fa-info-circle'; // Default icon
                       if (type === 'liked') {
                           iconClass = 'fas fa-heart';
                       } else if (type === 'unliked') {
                           iconClass = 'far fa-heart';
                       }

                       toast.innerHTML = `<i class="${iconClass}"></i> ${message}`;
                       document.body.appendChild(toast);
                   
                       // Animate it in
                       setTimeout(() => {
                           toast.classList.add('show');
                       }, 100);
                   
                       // Automatically remove it after 3 seconds
                       setTimeout(() => {
                           toast.classList.remove('show');
                           // Remove from DOM after transition ends
                           toast.addEventListener('transitionend', () => toast.remove());
                       }, 3000);
                   }
        function escapeHTML(str) {
            if (str === null || str === undefined) return '';
            return str.toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        }

        function createCommentHTML(comment) {
            const commentDiv = document.createElement('div');
            commentDiv.style.borderBottom = '1px solid var(--wfk-border)';
            commentDiv.style.padding = '15px 0';
            const commentDate = new Date(comment.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
            const userFullName = `${escapeHTML(comment.first_name)} ${escapeHTML(comment.last_name)}`;
            
            commentDiv.innerHTML = `
                <div style="display:flex; align-items:flex-start; gap:15px;">
                    <img src="${escapeHTML(comment.avatar_url)}" alt="${userFullName}'s Avatar" style="width:45px; height:45px; border-radius:50%;">
                    <div style="flex-grow:1;">
                        <strong style="font-family:var(--font-heading);">${userFullName}</strong>
                        <p style="margin-top:10px; font-size:0.95rem; white-space: pre-wrap; word-wrap: break-word;">${escapeHTML(comment.comment_text)}</p>
                        <small style="color:var(--wfk-text-secondary); font-size:0.8em;">Posted on ${commentDate}</small>
                    </div>
                </div>
            `;
            return commentDiv;
        }

        async function fetchComments() {
            try {
                const response = await fetch(`php_api/get_comments.php?post_id=${postId}`);
                const data = await response.json();
                
                if (commentsContainer) commentsContainer.innerHTML = '';

                if (data.success && data.comments && data.comments.length > 0) {
                    if (commentCountSpan) commentCountSpan.textContent = data.comments.length;
                    data.comments.forEach(comment => {
                        if (commentsContainer) commentsContainer.appendChild(createCommentHTML(comment));
                    });
                } else {
                    if (commentCountSpan) commentCountSpan.textContent = 0;
                    if (commentsContainer) commentsContainer.innerHTML = '<p style="text-align:center; padding: 20px; color:var(--wfk-text-secondary);">No comments yet. Be the first to join the discussion!</p>';
                }
            } catch (error) {
                console.error("Failed to fetch comments:", error);
                if (commentsContainer) commentsContainer.innerHTML = '<p style="text-align:center; padding: 20px; color:var(--wfk-error);">Could not load the discussion at this time.</p>';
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
                
                if (feedbackEl) {
                    feedbackEl.style.display = 'none';
                }

                try {
                    const response = await fetch(newCommentForm.action, { method: 'POST', body: formData });
                    if (!response.ok) throw new Error(`Server Error: ${response.status}`);
                    const result = await response.json();
                    
                    if (feedbackEl) {
                        feedbackEl.textContent = result.message;
                        feedbackEl.className = 'form-feedback ' + (result.success ? 'success' : 'error');
                        feedbackEl.style.display = 'block';
                    }
                    
                    if (result.success) {
                        newCommentForm.reset();
                        setTimeout(() => { if (feedbackEl) feedbackEl.style.display = 'none'; }, 3000);
                        fetchComments();
                    }
                } catch (error) {
                    console.error("Failed to submit comment:", error);
                    if (feedbackEl) {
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
           // --- Like Button Functionality ---
        async function checkInitialLikeStatus() {
            try {
                const response = await fetch(`php_api/check_like_status.php?post_id=${postId}`);
                const data = await response.json();
                if (data.success) {
                    isLikedByUser = data.liked;
                    updateLikeButtonUI();
                }
            } catch (error) {
                console.error("Could not check like status:", error);
            }
        }

        function updateLikeButtonUI() {
            if (!likeBtn || !likeIcon) return;
            if (isLikedByUser) {
                likeIcon.classList.remove('far'); // 'far' is for outline
                likeIcon.classList.add('fas'); // 'fas' is for solid
                likeBtn.style.color = 'var(--wfk-accent-primary)';
                likeBtn.style.borderColor = 'var(--wfk-accent-primary)';
            } else {
                likeIcon.classList.remove('fas');
                likeIcon.classList.add('far');
                likeBtn.style.color = ''; // Revert to default style
                likeBtn.style.borderColor = '';
            }
        }

        if (likeBtn) {
            likeBtn.addEventListener('click', async function() {
                const authResponse = await fetch('php_api/auth_status.php');
                const authData = await authResponse.json();

                if (!authData.loggedIn) {
                    alert("Please login to like this post.");
                    if(typeof openModal === 'function') openModal('login');
                    return;
                }

                likeBtn.disabled = true;
                const formData = new FormData();
                formData.append('post_id', postId);

                try {
                    const response = await fetch('php_processing/toggle_community_like.php', {
                        method: 'POST',
                        body: formData
                    });
                    const result = await response.json();

                    if (result.success) {
                        isLikedByUser = result.liked;
                        if (likeCountSpan) likeCountSpan.textContent = result.newLikeCount;
                        updateLikeButtonUI();
                     // Show the success toast message
                     if (result.liked) {
                            showToast('Post added to your likes!', 'liked');
                        } else {
                            showToast('Post removed from your likes.', 'unliked');
                        }
                        
                    } else {
                        // Show an error toast if backend fails gracefully
                        showToast(result.message || 'An error occurred.', 'error');
                    }
                } catch (error) {
                    console.error("Error toggling like:", error);
                    showToast('A network error occurred. Please try again.', 'error');
                } finally {
                    likeBtn.disabled = false;
                }
            });
        }
        
        // --- Share Button Functionality ---
        if(shareBtn) {
            shareBtn.addEventListener('click', function() {
                const postUrl = window.location.href;
                const postTitle = "<?php echo escape_html($page_title); ?>";

                if (navigator.share) {
                    navigator.share({
                        title: postTitle,
                        text: `Check out this post on FoodFusion: ${postTitle}`,
                        url: postUrl,
                    }).catch((error) => console.log('Error sharing', error));
                } else {
                    navigator.clipboard.writeText(postUrl).then(function() {
                        alert('Link copied to clipboard! Share it with your friends.');
                    }, function(err) {
                        alert('Could not copy link.');
                    });
                }
            });
        }

        // Initial Load of comments. The form's visibility is already handled by PHP.
        fetchComments();
        // Check initial like status
        checkInitialLikeStatus();
    });
    </script>

<!-- Add this minimal CSS to your main style.css file for better comment styling -->
<style>
    .comment-item {
        border-bottom: 1px solid var(--wfk-border);
        padding: 15px 0;
    }
    .comment-layout {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }
    .comment-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .comment-content {
        flex-grow: 1;
    }
    .comment-author {
        font-family: var(--font-heading);
        font-weight: 600;
    }
    .comment-text {
        margin-top: 5px;
        font-size: 0.95rem;
        white-space: pre-wrap;      /* Respects line breaks */
        word-wrap: break-word;      /* Breaks long words */
        color: var(--wfk-text-primary);
    }
    .comment-date {
        margin-top: 8px;
        color: var(--wfk-text-secondary);
        font-size: 0.8em;
        display: block;
    }
    .no-comments-message, .error-message {
        text-align: center;
        padding: 30px 20px;
        color: var(--wfk-text-secondary);
        background-color: var(--wfk-bg-secondary);
        border-radius: var(--border-radius);
    }
    .error-message {
        color: var(--wfk-error);
        border: 1px solid var(--wfk-error);
        background-color: #ffebee;
    }
</style>
</body>
</html>