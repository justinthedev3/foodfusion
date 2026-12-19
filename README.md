# FoodFusion

FoodFusion is a full-stack culinary web platform dedicated to promoting home cooking, recipe sharing, and culinary creativity. Built with **PHP, MySQL, HTML, CSS, and JavaScript**, it gives food enthusiasts a central hub to explore global recipes, contribute to a community cookbook, join upcoming cooking events, and access downloadable culinary and renewable energy kitchen resources.

> **Live Demo:** _Add your AwardSpace URL here (e.g., `https://food-fusion.infinityfreeapp.com` or your AwardSpace link)_

---

## Features

- **Homepage**
  - Responsive navigation bar (with hamburger menu for mobile, tablets, and 1024px laptops)
  - Introduction to FoodFusion's mission
  - "Join Us" / Login modal popup
  - Integrated featured recipes news feed loaded dynamically from MySQL
  - Interactive upcoming cooking events carousel (horizontal on desktop, vertical on mobile)
  - Cookie consent banner, social media links, and privacy/cookie policies
- **About Us**
  - FoodFusion's culinary philosophy, core values, and team overview
- **Recipe Collection & Single Recipe View**
  - Browse global recipes with filtering by cuisine type, dietary preference, cooking difficulty, and prep time
  - Detailed recipe view (`recipe_single.php?id=...`) with ingredients checklist, instructions, chef's notes, print button, ratings, and comments
  - Save/unsave favorite recipes
- **Community Cookbook**
  - Collaborative feed where logged-in members share recipes, cooking tips, and culinary experiences
  - "Load More" pagination and category filtering
  - Like/unlike toggle with toast notifications and comment discussions (`community_post_single.php?id=...`)
- **User Accounts & Security**
  - Registration, login, and logout backed by PHP sessions and `password_hash()` / `password_verify()`
  - Automatic **account lockout after 3 failed login attempts** (unlocks after 3 minutes)
  - Profile customization page (avatar upload, username, bio, location, website)
  - User dashboard (`profile.php`) showing profile editor, saved recipes, and user contributions
- **Contact Us**
  - Interactive contact form saving inquiries to the database
- **Culinary & Educational Resources**
  - Downloadable recipe cards, cooking tutorials, and instructional videos
  - Renewable energy & sustainable kitchen resources, infographics, and guides
- **Database & Web Service Layer**
  - Normalized MySQL schema (`foodfusion_db.sql`) with foreign keys and junction tables
  - JSON API endpoints (`php_api/`) and form processors (`php_processing/`)

---

## Tech Stack

- **Frontend:** HTML5, CSS3 (Flexbox & Grid, responsive breakpoints), Vanilla JavaScript (`fetch` API), SwiperJS, Font Awesome
- **Backend:** PHP 8+ (PDO prepared statements, session management)
- **Database:** MySQL / MariaDB
- **Local Server:** XAMPP (Apache + MySQL)

---

## Project Structure

```text
foodfusion/
├── index.php / index.html
├── about.php / about.html
├── recipes.php / recipes.html
├── recipe_single.php
├── community.php / community.html
├── community_post_single.php
├── submit_recipe.php / submit_recipe.html
├── submit_tip.php / submit_tip.html
├── events.php / events.html
├── event_detail.php
├── culinary_resources.php / culinary_resources.html
├── educational_resources.php / educational_resources.html
├── contact.php / contact.html
├── profile.php / profile.html
├── customize_profile.html
├── style.css
├── script.js
├── foodfusion_db.sql
├── assets/
│   ├── images/
│   └── uploads/
│       ├── avatars/
│       ├── user_avatars/
│       ├── recipe_images/
│       └── community_images/
├── images/
├── php_includes/
│   ├── config.example.php
│   └── functions.php
├── php_api/
│   ├── auth_status.php
│   ├── get_featured.php
│   ├── get_recipes.php
│   ├── get_community_posts.php
│   ├── get_comments.php
│   ├── get_user_profile.php
│   ├── get_user_favorites.php
│   ├── get_user_contributions.php
│   ├── check_like_status.php
│   └── check_favorite_status.php
└── php_processing/
    ├── register_process.php
    ├── login_process.php
    ├── logout_process.php
    ├── profile_update_process.php
    ├── recipe_submit_process.php
    ├── tip_submit_process.php
    ├── submit_recipe_comment.php
    ├── submit_community_comment.php
    ├── toggle_community_like.php
    ├── toggle_recipe_favorite.php
    └── contact_process.php
```

---

## Local Installation (XAMPP)

1. **Clone the repository** into your XAMPP `htdocs` folder:
   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/YOUR_USERNAME/foodfusion.git
   ```
2. **Start Apache and MySQL** in the XAMPP Control Panel.
3. **Import the database:**
   - Open `http://localhost/phpmyadmin`
   - Create a new database named **`foodfusion_db`**
   - Select `foodfusion_db`, click **Import**, choose `foodfusion_db.sql`, and click **Import / Go**.
4. **Configure database credentials:**
   - Copy `php_includes/config.example.php` and rename the copy to `php_includes/config.php`.
   - Update `DB_SERVER`, `DB_USERNAME`, `DB_PASSWORD`, and `DB_NAME` to match your local MySQL setup.
   - Set `$project_subdir = '/foodfusion';` if running under `http://localhost/foodfusion/`.
5. **Check upload folder permissions:**
   - Ensure `assets/uploads/` (and its subfolders) are writable by your web server.
6. **Run the app:**
   - Visit `http://localhost/foodfusion/` in your browser.

---

## Security Features

- **Prepared Statements (PDO)** across queries to protect against SQL injection
- **Password Hashing** with `password_hash()` and verification with `password_verify()`
- **Brute-Force Protection:** Accounts lock for **3 minutes** after **3 consecutive failed login attempts**
- **XSS Prevention:** Output escaping (`escape_html()` / `escapeHTML()`) on user-generated content
- **Secure Sessions:** `HttpOnly`, `SameSite=Lax`, and session ID regeneration on login
- **Validated File Uploads:** Checks file size, extension, and image MIME type via `getimagesize()` / `finfo`

---

## License

This project was created for educational and portfolio purposes.