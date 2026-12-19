-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: fdb1029.awardspace.net
-- Generation Time: Dec 19, 2026 at 02:08 PM
-- Server version: 8.0.32
-- PHP Version: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `4809676_foodfusiondb`
--
CREATE DATABASE IF NOT EXISTS `foodfusion_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `foodfusion_db`;

-- --------------------------------------------------------

--
-- Table structure for table `community_posts`
--

CREATE TABLE IF NOT EXISTS `community_posts` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `post_type` enum('recipe','tip','experience','question') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'experience',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tags` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT '1',
  `like_count` int UNSIGNED DEFAULT '0',
  `comment_count` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `community_posts`
--

INSERT INTO `community_posts` (`id`, `user_id`, `post_type`, `title`, `slug`, `content`, `image_url`, `category`, `tags`, `is_approved`, `like_count`, `comment_count`, `created_at`, `updated_at`) VALUES
(1, 2, 'recipe', 'Grandma\'s Secret Lasagna Bolognese', 'grandmas-secret-lasagna-bolognese', 'This rich and cheesy lasagna has been a family favorite for generations. It takes some time, but it\'s perfect for gatherings and comforting nights in. The secret is in the slow-simmered bolognese sauce!\n\n**Ingredients:**\n- 1 lb ground beef\n- 1/2 lb ground pork\n- 1 large onion, chopped\n- 2 carrots, finely diced\n- 2 celery stalks, finely diced\n- 1 (28 oz) can crushed San Marzano tomatoes\n- 1 cup dry red wine\n- 1 cup whole milk\n- 1 lb lasagna noodles\n- 15 oz ricotta cheese\n- 1 large egg\n- 1/2 cup grated Parmesan cheese\n- 1 lb mozzarella cheese, shredded\n\n**Instructions:**\n1. Sauté onion, carrots, and celery until soft. Add ground meats and cook until browned. Drain fat.\n2. Deglaze with red wine. Add tomatoes and milk. Simmer sauce for at least 1.5 hours.\n3. Cook lasagna noodles according to package directions.\n4. Mix ricotta, egg, and Parmesan cheese in a bowl.\n5. Assemble the lasagna: sauce, noodles, ricotta mixture, mozzarella. Repeat layers.\n6. Bake at 375°F (190°C) for 45 minutes, covered for the first 25 minutes.', 'assets/images/community_lasagna.jpg', 'Italian Cuisine', 'pasta, comfort food, beef, family recipe', 1, 42, 0, '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(2, 1, 'tip', 'The Secret to Perfectly Fluffy Rice Every Time', 'secret-to-perfectly-fluffy-rice', 'Struggling with gummy or mushy rice? Here is the foolproof method for perfect, fluffy long-grain rice every single time.\n\n1. **RINSE YOUR RICE:** This is the most important step. Place your rice in a fine-mesh sieve and rinse it under cold water until the water runs clear. This removes excess surface starch that causes gumminess.\n\n2. **THE RIGHT RATIO:** For most long-grain white rice (like Basmati or Jasmine), use a 1:1.5 ratio of rice to water. That\'s 1 cup of rice to 1.5 cups of water.\n\n3. **COOKING PROCESS:** Combine rinsed rice and water in a saucepan with a tight-fitting lid. Add a pinch of salt. Bring to a rolling boil, then immediately reduce the heat to the absolute lowest setting. Cover and let it simmer for exactly 15 minutes. DO NOT LIFT THE LID.\n\n4. **REST:** After 15 minutes, turn off the heat but leave the pot on the burner, still covered, for another 10 minutes. This steaming step is crucial.\n\n5. **FLUFF & SERVE:** Finally, uncover the rice and gently fluff it with a fork to separate the grains. Enjoy your perfect rice!', NULL, 'Cooking Technique', 'rice, cooking basics, tip, hack', 1, 1, 0, '2026-11-29 20:37:06', '2026-11-29 21:21:24'),
(3, 2, 'experience', 'My Culinary Trip to a Farmer\'s Market in Provence', 'culinary-trip-provence-farmers-market', 'I just returned from a trip to the south of France, and the highlight was visiting the local farmer\'s market in a small village in Provence. The colors were just breathtaking! Piles of vibrant red tomatoes, fragrant melons, beautiful purple artichokes, and the most amazing selection of local cheeses and olives.\n\nWe bought fresh ingredients and spent the afternoon making a simple but incredible meal: a fresh tomato salad with basil from a pot on our windowsill, grilled fish seasoned with local herbs, and a crusty baguette. It was a powerful reminder that the best meals often come from the simplest, freshest ingredients. It has completely re-inspired my cooking!', 'assets/images/community_market.jpg', 'Travel & Food', 'experience, travel, france, fresh ingredients', 1, 78, 0, '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(4, 3, 'tip', 'Know your Ramen', 'know-your-ramen', 'Shin Ramyun (often called Shin instant ramen) is a popular South Korean instant noodle brand made by Nongshim since 1986, known for chewy noodles and a spicy, savory beef broth.\r\n\r\nPopular Varieties\r\n\r\n• Shin Ramyun Original: Classic spicy beef broth with chili, garlic, mushrooms, and vegetable flakes. Contains beef, wheat, and soy.\r\n• Shin Ramyun Black: Heartier, milder oxtail/bone-broth style with extra seasoning and larger vegetable/mushroom pieces.\r\n• Other Flavors & Formats: Available in cups, bowls, stir-fry/dry styles, non-fried (\"Light\"), and regional options like Kimchi, Gold, and Green.', 'assets/uploads/community_images/dd62db3e6891e287aa01f990.png', 'Other', NULL, 1, 0, 0, '2026-12-01 16:47:45', '2026-12-19 13:56:41'),
(5, 3, 'recipe', 'Shin Cup-Style Spicy Korean Ramyun Beef Noodle Soup', 'shin-cup-style-spicy-korean-ramyun-beef-noodle-soup', 'A luxurious, upgraded version of the classic Korean-style spicy instant noodles.\n\nIngredients:\n1 (6-inch) piece kombu (sea kelp, see note)\r\n\r\n2 ounces niboshi or shaved katsuobushi (see note)\r\n\r\n12 scallions, divided\r\n\r\n2 tablespoons canola oil\r\n\r\n2 pounds beef short ribs or oxtails\r\n\r\n1 medium onion, split in half\r\n\r\n1 (3-inch) knob ginger, cut into 3 slices\r\n\r\n8 cloves garlic, divided\r\n\r\n2 tablespoons gochujang (see note), plus more to taste\r\n\r\n1 tablespoon doubanjiang (see note)\r\n\r\n1 1/2 quarts homemade or store-bought low-sodium chicken stock\r\n\r\n1 tablespoon gochugaru, plus more to taste (see note)\r\n\r\n1 (8-ounce) jar cabbage kimchi, with its juices\r\n\r\n1 tablespoon soy sauce\r\n\r\nKosher salt and freshly ground black pepper\r\n\r\n8 ounces hon-shimeji or sliced shiitake mushrooms\r\n\r\n4 to 6 servings ramen-style noodles\r\n\r\n4 to 6 soft boiled eggs\n\nInstructions:\nCover kombu with 1 quart cold water. Bring to a boil over medium-high heat. Immediately reduce heat to low and add niboshi or katsuobushi. Let steep for 15 minutes, then drain broth and discard solids. Set aside. While broth simmers, roughly chop 8 scallions and set aside. Finely slice remaining 4 scallions and refrigerate in a sealed container until ready to use.\r\n\r\nMaking dashi: a saucepan of boiled kombu, topped with katsuobushi.\r\n\r\nHeat 1 tablespoon oil in a heavy Dutch oven or stock pot over high heat until lightly smoking. Add as many short ribs as fit in a single layer and cook, turning occasionally, until browned on all sides, about 10 minutes total. Transfer to a large bowl and repeat until short ribs are all browned.\r\n\r\nShort ribs and aromatics getting browned and charred in a Dutch oven.\r\n\r\nAdd onion (cut side down) and ginger to pot and cook until well browned, about 5 minutes. Add 6 cloves garlic and roughly chopped scallions and cook, stirring, until lightly browned, about 3 minutes. Return short ribs to pot along with gochujang and doubanjiang. Stir to coat vegetables and beef in spice mixture, then add strained kombu broth and chicken broth, scraping up any browned bits from the bottom of the pot. Bring to a boil, reduce to a bare simmer, cover with the lid slightly cracked, and cook until beef easily separates from the bones, about 4 hours. For best results, allow to cool and transfer to refrigerator overnight.\r\n\r\nWhen ready to proceed, strain soup through a fine-mesh strainer (if refrigerated overnight, you\'ll have to reheat it slightly until it liquefies). Transfer liquid to a medium pot and skim off any excess fat. Pick out short ribs and transfer to a bowl. Discard remaining solids. When cool enough to handle, pick meat off of short rib bones and transfer to a cutting board. Discard bones. Roughly chop meat and set aside.\r\n\r\nThe broth is poured through a fine mesh strainer and into a bowl.\r\n\r\nAdd gochugaru to broth. Place a fine-mesh strainer over the pot and strain kimchi juice into the broth. Finely mince remaining garlic with a garlic press or a microplane and stir into broth. Add soy sauce. Season broth to taste with salt, pepper, and extra gochugaru and gochujang if a spicier flavor is desired. Bring to a simmer and keep warm.\r\n\r\nHeat remaining tablespoon oil in a medium skillet over medium-high heat until shimmering. Add mushrooms and cook until lightly browned, about 4 minutes. Add chopped short rib and cook, tossing occasionally, until crisped in spots and well browned, about 5 minutes longer. Remove from heat and set aside.\r\n\r\nShredded short rib meat being sautéed in a skillet with hon shimeji mushrooms.\r\n\r\nCook ramen noodles according to package instructions. Divide into individual pre-heated serving bowls. Top with broth, followed by crisped beef and mushrooms, sliced scallions, kimchi, and a soft boiled egg split in half. Serve immediately.\n\nChef\'s Notes:\nAll Asian ingredients can be found in Asian specialty markets or ordered onilne. Kombu is dried sea kelp. Katsuobushi is dried, smoked bonito. Niboshi are dried anchovies. Gochujang is a Korean chile bean paste. Doubanjiang is a Chinese chile-bean sauce. Gochugaru is Korean red pepper flakes.', 'assets/uploads/recipe_images/c5342b17afe27ba3290b4ca9.png', 'Community Recipe', NULL, 1, 0, 0, '2026-12-01 16:52:18', '2026-12-19 13:56:57');

-- --------------------------------------------------------

--
-- Table structure for table `community_post_comments`
--

CREATE TABLE IF NOT EXISTS `community_post_comments` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `post_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `comment_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_approved` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `post_id` (`post_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `community_post_comments`
--

INSERT INTO `community_post_comments` (`id`, `post_id`, `user_id`, `comment_text`, `is_approved`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'This looks amazing, Jane! I can almost taste it. Thanks for sharing your family recipe with the community!', 1, '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(2, 1, 2, 'You\'re welcome! Let me know if you try it!', 1, '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(3, 2, 2, 'This is the BEST tip for rice I have ever seen. I\'ve struggled with gummy rice for years, and this method worked perfectly on the first try. Thank you!', 1, '2026-11-29 20:37:06', '2026-11-29 20:37:06');

-- --------------------------------------------------------

--
-- Table structure for table `community_post_likes`
--

CREATE TABLE IF NOT EXISTS `community_post_likes` (
  `user_id` int UNSIGNED NOT NULL,
  `post_id` int UNSIGNED NOT NULL,
  `liked_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`post_id`),
  KEY `post_id` (`post_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `community_post_likes`
--

INSERT INTO `community_post_likes` (`user_id`, `post_id`, `liked_at`) VALUES
(3, 2, '2026-11-29 21:21:24');

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE IF NOT EXISTS `contact_submissions` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cuisines`
--

CREATE TABLE IF NOT EXISTS `cuisines` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cuisines`
--

INSERT INTO `cuisines` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Italian', 'italian', 'Classic and beloved dishes from Italy, known for pasta, pizza, and rich sauces.'),
(2, 'Mexican', 'mexican', 'Vibrant and flavorful cuisine featuring chilies, corn, beans, and spices.'),
(3, 'Indian', 'indian', 'Diverse and aromatic dishes characterized by complex spice blends and regional specialties.'),
(4, 'Chinese', 'chinese', 'A rich culinary tradition with a vast array of regional cooking styles and techniques.'),
(5, 'American', 'american', 'Comfort food classics, grilling favorites, and diverse regional dishes from the USA.'),
(6, 'French', 'french', 'Elegant and refined cuisine known for its techniques, sauces, pastries, and wine pairings.'),
(7, 'Japanese', 'japanese', 'Cuisine emphasizing seasonal ingredients, presentation, and balance, featuring sushi, ramen, and tempura.'),
(8, 'Mediterranean', 'mediterranean', 'Healthy and fresh cuisine emphasizing olive oil, vegetables, legumes, and lean proteins.'),
(9, 'Thai', 'thai', 'A harmonious blend of sweet, sour, salty, bitter, and spicy flavors.'),
(10, 'Greek', 'greek', 'Characterized by the use of olive oil, vegetables, herbs, grains, fish, and meats like lamb.'),
(11, 'Spanish', 'spanish', 'Known for tapas, paella, cured meats, and a diverse range of regional dishes.'),
(12, 'Korean', 'korean', 'Featuring bold flavors like gochujang and kimchi, with an emphasis on grilled meats and fermented foods.'),
(13, 'Vietnamese', 'vietnamese', 'Fresh and aromatic cuisine known for pho, banh mi, and a balance of fresh herbs.'),
(14, 'Turkish', 'turkish', 'A rich and diverse blend of Central Asian, Middle Eastern, and Balkan cuisines.'),
(15, 'Lebanese', 'lebanese', 'A staple of Middle Eastern cuisine known for mezze, grilled meats, and fresh salads like tabbouleh.'),
(16, 'Moroccan', 'moroccan', 'Aromatic and spicy cuisine featuring tagines, couscous, and complex spice blends like Ras el hanout.'),
(17, 'Caribbean', 'caribbean', 'A fusion of African, Creole, Cajun, Amerindian, European, and Latin American influences.'),
(18, 'African', 'african', 'A vast continent with diverse culinary traditions, often featuring stews, grains, and vibrant spices.'),
(19, 'British', 'british', 'Traditional dishes such as Sunday roast, fish and chips, and savory pies.'),
(20, 'German', 'german', 'Hearty cuisine featuring sausages, schnitzel, potatoes, and various breads.'),
(21, 'Russian', 'russian', 'Known for dishes like borscht, pelmeni, and blini, often featuring root vegetables and dairy.'),
(22, 'Brazilian', 'brazilian', 'A vibrant mix of European, African, and Amerindian influences, famous for feijoada and churrasco.'),
(23, 'Argentinian', 'argentinian', 'World-renowned for its high-quality beef, grilled meats (asado), and chimichurri sauce.'),
(24, 'Peruvian', 'peruvian', 'A diverse cuisine with influences from indigenous, Spanish, African, and Asian immigrants, known for ceviche.'),
(25, 'Australian', 'australian', 'Modern Australian cuisine, or \"Mod Oz,\" emphasizes fusion cooking with fresh, local ingredients.'),
(26, 'Canadian', 'canadian', 'Known for regional specialties, poutine, maple syrup, and diverse immigrant-influenced cuisines.'),
(27, 'Other', 'other', 'For recipes that don\'t fit into a specific category or represent a fusion of multiple cuisines.');

-- --------------------------------------------------------

--
-- Table structure for table `culinary_resources`
--

CREATE TABLE IF NOT EXISTS `culinary_resources` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `resource_type` enum('recipe_card','guide','video_tutorial','infographic','worksheet') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `file_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_embed_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dietary_preferences`
--

CREATE TABLE IF NOT EXISTS `dietary_preferences` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dietary_preferences`
--

INSERT INTO `dietary_preferences` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Vegetarian', 'vegetarian', 'Recipes that do not include meat or fish.'),
(2, 'Vegan', 'vegan', 'Recipes that exclude all animal products, including dairy, eggs, and honey.'),
(3, 'Gluten-Free', 'gluten-free', 'Recipes suitable for individuals avoiding gluten.'),
(4, 'Dairy-Free', 'dairy-free', 'Recipes that do not contain milk or milk-derived products.');

-- --------------------------------------------------------

--
-- Table structure for table `difficulties`
--

CREATE TABLE IF NOT EXISTS `difficulties` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level_order` tinyint UNSIGNED DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `difficulties`
--

INSERT INTO `difficulties` (`id`, `name`, `level_order`) VALUES
(1, 'Easy', 1),
(2, 'Medium', 2),
(3, 'Hard', 3);

-- --------------------------------------------------------

--
-- Table structure for table `educational_resources`
--

CREATE TABLE IF NOT EXISTS `educational_resources` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `resource_type` enum('article','infographic','video','downloadable_guide') COLLATE utf8mb4_unicode_ci NOT NULL,
  `topic` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `content_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_embed_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE IF NOT EXISTS `events` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_date_start` datetime NOT NULL,
  `event_date_end` datetime DEFAULT NULL,
  `location_type` enum('online','physical') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'online',
  `location_details` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(10,2) DEFAULT '0.00',
  `registration_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organizer_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT 'FoodFusion Team',
  `is_published` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `slug`, `description`, `event_date_start`, `event_date_end`, `location_type`, `location_details`, `image_url`, `price`, `registration_url`, `organizer_name`, `is_published`, `created_at`) VALUES
(1, 'Handmade Pasta Perfection Workshop', 'handmade-pasta-perfection-workshop', 'Join Chef Isabella Rossi and learn the art of making fresh pasta from scratch! This hands-on workshop covers dough making, shaping various pasta types (tagliatelle, ravioli), and creating simple, delicious sauces. Suitable for all skill levels.', '2025-11-18 14:00:00', '2025-11-18 17:00:00', 'physical', 'FoodFusion Culinary Studio, Foodie City / Online via Zoom', 'https://images.unsplash.com/photo-1447279506476-3faec8071eee?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8bWFraW5nJTIwcGFzdGF8ZW58MHx8MHx8fDA%3D', 75.00, 'event_detail.php?id=1', 'Chef Isabella Rossi', 1, '2026-11-29 20:37:06'),
(2, 'Artisan Sourdough Baking at Home', 'artisan-sourdough-baking-at-home', 'Unlock the secrets to baking beautiful, crusty sourdough bread in your own kitchen. This comprehensive online masterclass covers starter maintenance, dough handling, shaping, and baking techniques.', '2025-11-26 10:00:00', '2025-11-26 13:00:00', 'online', 'Live Online via Zoom (Recording available)', 'https://images.unsplash.com/photo-1649675602947-81a41c1ba4af?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 49.00, 'event_detail.php?id=2', 'FoodFusion Academy', 1, '2026-11-29 20:37:06'),
(3, 'Artisan Bread Baking', 'artisan-bread-baking-carousel', 'Unlock the secrets of perfect sourdough and other artisan breads with our expert baker. A deep dive into fermentation, shaping, and achieving that perfect crust and crumb.', '2025-12-02 10:00:00', '2025-12-02 14:00:00', 'physical', 'The Grand Bakery Hall, Downtown Foodie City', 'https://images.unsplash.com/flagged/photo-1561668038-2742fcef75d7?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 95.00, 'event_detail.php?id=3', 'Master Baker John Dough', 1, '2026-11-29 20:37:06'),
(4, 'Essential Knife Skills Workshop', 'essential-knife-skills-workshop-carousel', 'Chop, dice, and julienne like a pro! This workshop covers all the fundamental knife techniques for safety and efficiency in the kitchen. Perfect for beginners and those looking to refine their skills.', '2025-12-09 14:00:00', '2025-12-09 16:30:00', 'physical', 'FoodFusion Demo Kitchen A', 'https://images.unsplash.com/photo-1596663651065-2610b2bee786?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 60.00, 'event_detail.php?id=4', 'Chef Slice Masterson', 1, '2026-11-29 20:37:06'),
(5, 'Flavors of Thailand - Online Cook-Along', 'flavors-of-thailand-online-carousel', 'Join us live online to cook a delicious three-course Thai meal together from your own kitchen. We will explore classic dishes like Green Curry, Pad Thai, and Mango Sticky Rice.', '2025-12-16 18:00:00', '2025-12-16 20:30:00', 'online', 'Zoom Link - Sent upon registration', 'https://images.unsplash.com/photo-1616278842935-f36557148755?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 35.00, 'event_detail.php?id=5', 'Chef Pim Techamuanvivit (Guest Chef)', 1, '2026-11-29 20:37:06'),
(6, 'Flavors of Ghana - Online Cook-Along', 'flavors-of-ghana-online-carousel', 'Explore the rich and vibrant flavors of Ghanaian cuisine in this interactive online cook-along. We will prepare Banku, Jollof Rice, and Kelewele.', '2025-12-24 18:00:00', '2025-12-24 20:30:00', 'online', 'Zoom Link - After Sign-up', 'https://images.unsplash.com/photo-1665332195309-9d75071138f0?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 30.00, 'event_detail.php?id=6', 'Chef Ama Badu', 1, '2026-11-29 20:37:06'),
(7, 'Holiday Baking Fest', 'holiday-baking-fest-carousel', 'Get into the festive spirit with our holiday baking extravaganza! Learn to make classic holiday cookies, a stunning Yule log, and other delightful seasonal treats. Fun for the whole family!', '2025-12-22 13:00:00', '2025-12-22 17:00:00', 'physical', 'Community Hall B, Festive Square', 'https://images.unsplash.com/photo-1704224315025-7b870feb978e?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 50.00, 'event_detail.php?id=8', 'The FoodFusion Bakers', 1, '2026-11-29 20:37:06');

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE IF NOT EXISTS `recipes` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `ingredients_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `instructions_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `prep_time_minutes` int UNSIGNED DEFAULT NULL,
  `cook_time_minutes` int UNSIGNED DEFAULT NULL,
  `servings` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cuisine_id` int UNSIGNED DEFAULT NULL,
  `difficulty_id` int UNSIGNED DEFAULT NULL,
  `average_rating` decimal(3,2) DEFAULT '0.00',
  `rating_count` int UNSIGNED DEFAULT '0',
  `is_featured` tinyint(1) DEFAULT '0',
  `is_published` tinyint(1) DEFAULT '1',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `nutrition_info` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `user_id` (`user_id`),
  KEY `cuisine_id` (`cuisine_id`),
  KEY `difficulty_id` (`difficulty_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`id`, `user_id`, `title`, `slug`, `description`, `ingredients_text`, `instructions_text`, `prep_time_minutes`, `cook_time_minutes`, `servings`, `image_url`, `cuisine_id`, `difficulty_id`, `average_rating`, `rating_count`, `is_featured`, `is_published`, `notes`, `nutrition_info`, `created_at`, `updated_at`) VALUES
(1, 1, 'Spicy Arrabiata Pasta', 'spicy-arrabiata-pasta', 'A fiery and flavorful classic Italian pasta dish that\'s surprisingly easy to make and perfect for a weeknight kick.', '1 lb spaghetti or penne\n1 (28 ounce) can crushed San Marzano tomatoes\n4 cloves garlic, thinly sliced\n1/2 to 1 teaspoon red pepper flakes (or to taste)\n1/4 cup extra virgin olive oil\nFresh basil leaves, torn, for garnish\nFreshly grated Pecorino Romano or Parmesan cheese, for serving\nSalt to taste', '1. Cook pasta according to package directions until al dente. Reserve about 1 cup of pasta water before draining.\n2. While pasta cooks, heat olive oil in a large skillet over medium heat. Add sliced garlic and red pepper flakes. Cook for 1-2 minutes, until garlic is fragrant and lightly golden (do not burn).\n3. Pour in the crushed tomatoes. Season with salt. Bring to a simmer, then reduce heat and let it cook for 15-20 minutes, stirring occasionally, until the sauce has thickened slightly.\n4. Add the cooked pasta to the sauce. Toss to coat. If the sauce is too thick, add a little reserved pasta water until desired consistency is reached.\n5. Serve immediately, garnished with fresh basil and a generous sprinkle of grated cheese.', 10, 20, '4 servings', 'assets/images/tomato_pasta.jpg', 1, 1, 4.67, 3, 1, 1, 'Adjust red pepper flakes to your spice preference. Using high-quality San Marzano tomatoes makes a big difference in flavor.', 'Approx. 450 calories per serving.', '2026-11-29 20:37:06', '2026-11-29 21:20:54'),
(2, 1, 'Vibrant Summer Quinoa Salad', 'vibrant-summer-quinoa-salad', 'A refreshing and nutritious salad packed with fresh vegetables, protein-rich quinoa, and a zesty lemon vinaigrette.', '1 cup quinoa, rinsed\n2 cups water or vegetable broth\n1 red bell pepper, diced\n1 cucumber, diced\n1/2 cup cherry tomatoes, halved\n1/4 cup red onion, finely chopped\n1/4 cup fresh parsley, chopped\n1/4 cup crumbled feta cheese (optional)\nFor the Vinaigrette:\n1/4 cup extra virgin olive oil\n2 tablespoons lemon juice\n1 teaspoon Dijon mustard\n1 clove garlic, minced\nSalt and pepper to taste', '1. Cook quinoa: In a medium saucepan, combine rinsed quinoa and water/broth. Bring to a boil, then reduce heat to low, cover, and simmer for 15 minutes, or until water is absorbed and quinoa is fluffy. Remove from heat and let stand, covered, for 5 minutes. Fluff with a fork.\n2. Prepare vegetables: While quinoa cooks, chop all your vegetables.\n3. Make vinaigrette: In a small bowl, whisk together olive oil, lemon juice, Dijon mustard, minced garlic, salt, and pepper.\n4. Assemble salad: In a large bowl, combine cooked quinoa, diced bell pepper, cucumber, cherry tomatoes, red onion, and parsley. \n5. Pour vinaigrette over the salad and toss gently to combine. \n6. If using, gently fold in the feta cheese.\n7. Chill for at least 15 minutes before serving to allow flavors to meld, or serve immediately.', 15, 15, '4-6 servings', 'assets/images/summer_salad.jpg', 9, 1, 4.90, 98, 1, 1, 'Great for meal prep! Keeps well in the fridge for a few days. Add avocado slices just before serving if desired for extra creaminess.', 'Approx. 350 calories per serving (without feta).', '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(3, 1, 'Decadent Chocolate Avocado Mousse', 'decadent-chocolate-avocado-mousse', 'A surprisingly healthy and incredibly creamy chocolate mousse made with ripe avocados. You won\'t believe it\'s guilt-free!', '2 large ripe avocados, pitted and peeled\n1/4 cup unsweetened cocoa powder (or cacao powder)\n1/4 cup maple syrup (or agave or honey, adjust to taste)\n1/4 cup unsweetened almond milk (or other milk)\n1 teaspoon vanilla extract\nPinch of salt\nOptional toppings: fresh berries, chocolate shavings, mint leaves', '1. Combine avocados, cocoa powder, maple syrup, almond milk, vanilla extract, and salt in a high-speed blender or food processor.\n2. Blend until completely smooth and creamy. Scrape down the sides as needed to ensure everything is incorporated.\n3. Taste and adjust sweetness if necessary by adding a little more maple syrup.\n4. Divide the mousse among small bowls or ramekins.\n5. Chill in the refrigerator for at least 30 minutes to an hour to allow it to firm up.\n6. Garnish with your favorite toppings before serving, if desired.', 15, 0, '4 servings', 'assets/images/choco_avocado_mousse.jpg', 8, 1, 4.60, 72, 1, 1, 'Ensure your avocados are perfectly ripe (soft to the touch) for the creamiest texture. For a richer chocolate flavor, use dark cocoa powder or add a tablespoon of melted dark chocolate.', 'Approx. 250 calories per serving (varies with sweetener).', '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(4, 1, 'Classic American Cheeseburger', 'classic-american-cheeseburger', 'A juicy, all-American classic cheeseburger with all the fixings. Perfect for grilling or stovetop.', '1.5 lbs ground beef (80/20 recommended)\n4 burger buns\n4 slices cheddar cheese (or your favorite)\nLettuce leaves\nTomato slices\nOnion slices (red or white)\nPickle slices\nKetchup, mustard, mayonnaise (to taste)\nSalt and freshly ground black pepper', '1. Divide ground beef into 4 equal portions (6 oz each). Gently form into patties about 3/4-inch thick. Make a slight indent in the center of each patty to prevent bulging during cooking.\n2. Season patties generously with salt and pepper on both sides.\n3. Preheat grill to medium-high or a cast-iron skillet over medium-high heat.\n4. Cook burgers for 4-5 minutes per side for medium, or to desired doneness. Avoid pressing down on the patties while cooking.\n5. During the last minute of cooking, place a slice of cheese on each patty to melt.\n6. While burgers cook, toast the buns lightly on the grill or in the skillet.\n7. Assemble burgers: Spread desired condiments on buns. Layer with lettuce, tomato, onion, the cooked cheeseburger patty, and pickles. Serve immediately.', 15, 10, '4 servings', 'assets/images/cheeseburger.jpg', 5, 1, 4.80, 205, 1, 1, 'For an extra juicy burger, don\'t overwork the meat when forming patties. A little pink in the middle is perfect for many, but cook to your preference.', 'Approx. 600-700 calories per serving (with bun and cheese).', '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(5, 1, 'Quick Chicken Tacos', 'quick-chicken-tacos', 'Flavorful and fast chicken tacos perfect for a busy weeknight. Customizable with your favorite toppings!', '1 lb boneless, skinless chicken breasts, cut into small pieces\n1 tablespoon olive oil\n1 packet (1 oz) taco seasoning\n1/4 cup water\n12 small corn or flour tortillas\nToppings: shredded lettuce, diced tomatoes, shredded cheese, salsa, sour cream, guacamole, cilantro', '1. Heat olive oil in a large skillet over medium-high heat.\n2. Add chicken pieces and cook until browned and cooked through, about 5-7 minutes.\n3. Stir in taco seasoning and water. Bring to a simmer and cook for another 2-3 minutes, or until sauce has thickened slightly.\n4. Warm tortillas according to package directions (microwave, skillet, or oven).\n5. Assemble tacos: Fill each warm tortilla with the seasoned chicken and your desired toppings.\n6. Serve immediately.', 10, 15, '4 servings (makes 12 tacos)', 'assets/images/chicken_tacos.jpg', 2, 1, 4.30, 88, 0, 1, 'For extra flavor, marinate the chicken in lime juice and a bit of the taco seasoning for 15-30 minutes before cooking. Warm tortillas make a big difference!', 'Approx. 150-200 calories per taco (chicken only, before toppings).', '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(6, 1, 'Lemon Herb Roasted Chicken', 'lemon-herb-roasted-chicken', 'A succulent and flavorful whole roasted chicken, infused with lemon, garlic, and fresh herbs. Perfect for a Sunday dinner.', '1 (3-4 lb) whole chicken\n1 lemon, halved\n4 cloves garlic, smashed\n2 sprigs fresh rosemary\n2 sprigs fresh thyme\n2 tablespoons olive oil\nSalt and freshly ground black pepper to taste\nOptional: 1 onion, quartered, and 2 carrots, chopped (for roasting pan)', '1. Preheat oven to 400°F (200°C).\n2. Remove giblets from chicken cavity and pat the chicken dry with paper towels.\n3. Season the cavity generously with salt and pepper. Stuff with lemon halves, smashed garlic, rosemary, and thyme sprigs.\n4. Rub the outside of the chicken with olive oil. Season generously with salt and pepper.\n5. If using, scatter onion and carrots in the bottom of a roasting pan. Place the chicken on top (or directly on a roasting rack in the pan).\n6. Roast for 1 hour and 15 minutes to 1 hour and 30 minutes, or until a meat thermometer inserted into the thickest part of the thigh registers 165°F (74°C) and juices run clear.\n7. Let the chicken rest for 10-15 minutes before carving. This allows the juices to redistribute, resulting in a more tender chicken.\n8. Carve and serve with pan juices.', 15, 80, '4-6 servings', 'assets/images/roasted_chicken.jpg', 5, 2, 4.85, 150, 1, 1, 'For extra crispy skin, you can increase the oven temperature to 425°F (220°C) for the last 15-20 minutes of roasting. Basting occasionally with pan juices also helps.', 'Approx. 400 calories per serving (based on 4oz chicken).', '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(7, 1, 'Fluffy Buttermilk Pancakes', 'fluffy-buttermilk-pancakes', 'Classic, light, and fluffy buttermilk pancakes that are a breakfast staple. Easy to make and always a hit!', '1 1/2 cups all-purpose flour\n2 tablespoons granulated sugar\n2 teaspoons baking powder\n1/2 teaspoon baking soda\n1/2 teaspoon salt\n1 1/4 cups buttermilk\n1 large egg\n2 tablespoons unsalted butter, melted, plus more for greasing\nMaple syrup and fresh berries, for serving', '1. In a large bowl, whisk together flour, sugar, baking powder, baking soda, and salt.\n2. In a separate medium bowl, whisk together buttermilk, egg, and melted butter.\n3. Pour the wet ingredients into the dry ingredients and stir gently until just combined. Do not overmix; a few lumps are okay.\n4. Heat a lightly oiled griddle or non-stick frying pan over medium heat.\n5. For each pancake, pour about 1/4 cup of batter onto the hot griddle. Cook for 2-3 minutes per side, or until golden brown and bubbles appear on the surface before flipping.\n6. Serve immediately with maple syrup, fresh berries, or your favorite pancake toppings.', 10, 15, '4 servings (makes about 8-10 pancakes)', 'assets/images/pancakes.jpg', 7, 1, 4.75, 210, 0, 1, 'If you don\'t have buttermilk, you can make a substitute: add 1 tablespoon of lemon juice or white vinegar to 1 1/4 cups of regular milk and let it sit for 5 minutes before using. For extra fluffy pancakes, ensure your baking powder is fresh.', 'Approx. 250 calories per 2 pancakes (without syrup/toppings).', '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(8, 3, 'Shin Cup-Style Spicy Korean Ramyun Beef Noodle Soup', 'shin-cup-style-spicy-korean-ramyun-beef-noodle-soup', 'A luxurious, upgraded version of the classic Korean-style spicy instant noodles.', '1 (6-inch) piece kombu (sea kelp, see note)\r\n\r\n2 ounces niboshi or shaved katsuobushi (see note)\r\n\r\n12 scallions, divided\r\n\r\n2 tablespoons canola oil\r\n\r\n2 pounds beef short ribs or oxtails\r\n\r\n1 medium onion, split in half\r\n\r\n1 (3-inch) knob ginger, cut into 3 slices\r\n\r\n8 cloves garlic, divided\r\n\r\n2 tablespoons gochujang (see note), plus more to taste\r\n\r\n1 tablespoon doubanjiang (see note)\r\n\r\n1 1/2 quarts homemade or store-bought low-sodium chicken stock\r\n\r\n1 tablespoon gochugaru, plus more to taste (see note)\r\n\r\n1 (8-ounce) jar cabbage kimchi, with its juices\r\n\r\n1 tablespoon soy sauce\r\n\r\nKosher salt and freshly ground black pepper\r\n\r\n8 ounces hon-shimeji or sliced shiitake mushrooms\r\n\r\n4 to 6 servings ramen-style noodles\r\n\r\n4 to 6 soft boiled eggs', 'Cover kombu with 1 quart cold water. Bring to a boil over medium-high heat. Immediately reduce heat to low and add niboshi or katsuobushi. Let steep for 15 minutes, then drain broth and discard solids. Set aside. While broth simmers, roughly chop 8 scallions and set aside. Finely slice remaining 4 scallions and refrigerate in a sealed container until ready to use.\r\n\r\nMaking dashi: a saucepan of boiled kombu, topped with katsuobushi.\r\n\r\nHeat 1 tablespoon oil in a heavy Dutch oven or stock pot over high heat until lightly smoking. Add as many short ribs as fit in a single layer and cook, turning occasionally, until browned on all sides, about 10 minutes total. Transfer to a large bowl and repeat until short ribs are all browned.\r\n\r\nShort ribs and aromatics getting browned and charred in a Dutch oven.\r\n\r\nAdd onion (cut side down) and ginger to pot and cook until well browned, about 5 minutes. Add 6 cloves garlic and roughly chopped scallions and cook, stirring, until lightly browned, about 3 minutes. Return short ribs to pot along with gochujang and doubanjiang. Stir to coat vegetables and beef in spice mixture, then add strained kombu broth and chicken broth, scraping up any browned bits from the bottom of the pot. Bring to a boil, reduce to a bare simmer, cover with the lid slightly cracked, and cook until beef easily separates from the bones, about 4 hours. For best results, allow to cool and transfer to refrigerator overnight.\r\n\r\nWhen ready to proceed, strain soup through a fine-mesh strainer (if refrigerated overnight, you\'ll have to reheat it slightly until it liquefies). Transfer liquid to a medium pot and skim off any excess fat. Pick out short ribs and transfer to a bowl. Discard remaining solids. When cool enough to handle, pick meat off of short rib bones and transfer to a cutting board. Discard bones. Roughly chop meat and set aside.\r\n\r\nThe broth is poured through a fine mesh strainer and into a bowl.\r\n\r\nAdd gochugaru to broth. Place a fine-mesh strainer over the pot and strain kimchi juice into the broth. Finely mince remaining garlic with a garlic press or a microplane and stir into broth. Add soy sauce. Season broth to taste with salt, pepper, and extra gochugaru and gochujang if a spicier flavor is desired. Bring to a simmer and keep warm.\r\n\r\nHeat remaining tablespoon oil in a medium skillet over medium-high heat until shimmering. Add mushrooms and cook until lightly browned, about 4 minutes. Add chopped short rib and cook, tossing occasionally, until crisped in spots and well browned, about 5 minutes longer. Remove from heat and set aside.\r\n\r\nShredded short rib meat being sautéed in a skillet with hon shimeji mushrooms.\r\n\r\nCook ramen noodles according to package instructions. Divide into individual pre-heated serving bowls. Top with broth, followed by crisped beef and mushrooms, sliced scallions, kimchi, and a soft boiled egg split in half. Serve immediately.', 30, 318, '4 to 6 servings', 'assets/uploads/recipe_images/c5342b17afe27ba3290b4ca9.png', NULL, NULL, 0.00, 0, 0, 1, 'All Asian ingredients can be found in Asian specialty markets or ordered onilne. Kombu is dried sea kelp. Katsuobushi is dried, smoked bonito. Niboshi are dried anchovies. Gochujang is a Korean chile bean paste. Doubanjiang is a Chinese chile-bean sauce. Gochugaru is Korean red pepper flakes.', NULL, '2026-12-01 16:52:18', '2026-12-19 13:55:39');

-- --------------------------------------------------------

--
-- Table structure for table `recipe_comments`
--

CREATE TABLE IF NOT EXISTS `recipe_comments` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `recipe_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `rating` tinyint UNSIGNED DEFAULT NULL,
  `comment_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_approved` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `recipe_id` (`recipe_id`),
  KEY `user_id` (`user_id`)
) ;

--
-- Dumping data for table `recipe_comments`
--

INSERT INTO `recipe_comments` (`id`, `recipe_id`, `user_id`, `rating`, `comment_text`, `is_approved`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 5, 'Made this for dinner tonight and it was a huge hit! The spice level was perfect. I added some sautéed mushrooms for extra flavor. Definitely making this again!', 1, '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(2, 1, 1, 4, 'A very solid and quick weeknight pasta dish. Using quality San Marzano tomatoes is key, as suggested.', 1, '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(3, 3, 2, 5, 'I was so skeptical about this, but it\'s absolutely incredible! So creamy and rich, you would never guess it\'s made from avocados. My kids loved it too!', 1, '2026-11-29 20:37:06', '2026-11-29 20:37:06'),
(4, 1, 3, 5, 'Taste\'s Good', 1, '2026-11-29 21:20:54', '2026-11-29 21:20:54');

-- --------------------------------------------------------

--
-- Table structure for table `recipe_dietary_prefs_junction`
--

CREATE TABLE IF NOT EXISTS `recipe_dietary_prefs_junction` (
  `recipe_id` int UNSIGNED NOT NULL,
  `dietary_preference_id` int UNSIGNED NOT NULL,
  PRIMARY KEY (`recipe_id`,`dietary_preference_id`),
  KEY `dietary_preference_id` (`dietary_preference_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recipe_dietary_prefs_junction`
--

INSERT INTO `recipe_dietary_prefs_junction` (`recipe_id`, `dietary_preference_id`) VALUES
(2, 1),
(3, 1),
(3, 2),
(2, 3),
(3, 3),
(3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'assets/images/avatars/default_avatar.jpg',
  `bio` text COLLATE utf8mb4_unicode_ci,
  `location` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  `failed_login_attempts` tinyint UNSIGNED DEFAULT '0',
  `lockout_until` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT '0',
  `profile_customized_once` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `username`, `email`, `password_hash`, `avatar_url`, `bio`, `location`, `website_url`, `created_at`, `updated_at`, `last_login`, `failed_login_attempts`, `lockout_until`, `is_admin`, `profile_customized_once`) VALUES
(1, 'Admin', 'FoodFusion', NULL, 'admin@foodfusion.com', '$2y$10$YinsR.E50A3.RzLp7iSIAerLpkXzLAS8yXggQLafXz5t0cDx4rbN.', 'assets/uploads/user_avatars/foodfusion_admin.png', NULL, NULL, NULL, '2026-11-29 20:37:06', '2026-11-29 20:37:06', NULL, 0, NULL, 1, 0),
(2, 'Jane', 'Cook', NULL, 'jane.cook@example.com', '$2y$10$YinsR.E50A3.RzLp7iSIAerLpkXzLAS8yXggQLafXz5t0cDx4rbN.', 'assets/uploads/user_avatars/jane_cook.jpg', NULL, NULL, NULL, '2026-11-29 20:37:06', '2026-12-19 13:58:09', NULL, 0, NULL, 0, 0),
(3, 'Justin', 'Boakye-Yiadom', 'Luffy_luvs_Food123', 'justinthedev3@gmail.com', '$argon2id$v=19$m=65536,t=4,p=1$UjJTUUdxL1pDTzFBNDEycA$R37R57w7CzPlkXdtHI5Zu2/IMna0/WshOdfkI7xzDv0', 'assets/uploads/avatars/img_6b0c8dccf19d41.11065751.jpg', 'I love Food, That is all', 'Ghana', NULL, '2026-11-29 20:37:51', '2026-12-19 14:02:14', '2026-12-01 14:47:48', 3, '2026-12-19 13:57:01', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_favorites`
--

CREATE TABLE IF NOT EXISTS `user_favorites` (
  `user_id` int UNSIGNED NOT NULL,
  `recipe_id` int UNSIGNED NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`recipe_id`),
  KEY `recipe_id` (`recipe_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `community_posts`
--
ALTER TABLE `community_posts`
  ADD CONSTRAINT `community_posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `community_post_comments`
--
ALTER TABLE `community_post_comments`
  ADD CONSTRAINT `community_post_comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `community_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `community_post_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `community_post_likes`
--
ALTER TABLE `community_post_likes`
  ADD CONSTRAINT `community_post_likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `community_post_likes_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `community_posts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `recipes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `recipes_ibfk_2` FOREIGN KEY (`cuisine_id`) REFERENCES `cuisines` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `recipes_ibfk_3` FOREIGN KEY (`difficulty_id`) REFERENCES `difficulties` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `recipe_comments`
--
ALTER TABLE `recipe_comments`
  ADD CONSTRAINT `recipe_comments_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recipe_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recipe_dietary_prefs_junction`
--
ALTER TABLE `recipe_dietary_prefs_junction`
  ADD CONSTRAINT `recipe_dietary_prefs_junction_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recipe_dietary_prefs_junction_ibfk_2` FOREIGN KEY (`dietary_preference_id`) REFERENCES `dietary_preferences` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_favorites`
--
ALTER TABLE `user_favorites`
  ADD CONSTRAINT `user_favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_favorites_ibfk_2` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
