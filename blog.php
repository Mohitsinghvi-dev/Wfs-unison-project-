<?php
// blog.php
session_start();
// Assuming 'header.php' and 'db.php' are correctly configured and available
include 'header.php'; // Includes the global header
include 'db.php';     // Includes the MySQL connection

// --- 1. Fetch Dynamic Blog Data (ONLY RECENT POSTED) ---

// Ensure $conn is available from db.php
$recent_res = $conn->query("SELECT * FROM blogs WHERE section_type='recent' ORDER BY created_at DESC");
$recent_blogs = [];
if ($recent_res) {
    while ($row = $recent_res->fetch_assoc()) {
        $recent_blogs[] = $row;
    }
}
$recent_count = count($recent_blogs); // Get the count for conditional logic

// Close the connection immediately after the query
$conn->close();

// --- 2. STATIC DATA (For Sections not fetched from DB, matching screenshot) ---
$static_articles = [
    ['title' => 'Why Unison Crest is the Best Real Estate Investment', 'img' => 'assets/blog1.png', 'cat' => 'REAL ESTATE', 'date' => '11 MARCH 2025', 'excerpt' => 'Unison Crest is strategically located offering an easy commute while the exclusivity...'],
    ['title' => 'The Evolution: A Masterpiece of Architecture & Design', 'img' => 'assets/blog2.png', 'cat' => 'ARCHITECTURE & DESIGN', 'date' => '12 MARCH 2025', 'excerpt' => 'The Evolution brings contemporary design and architectural excellence under one roof. See why...'],
    ['title' => 'The Ultima: A Lifestyle Beyond Just a Home', 'img' => 'assets/blog3.png', 'cat' => 'COMMUNITY LIVING', 'date' => '13 MARCH 2025', 'excerpt' => 'More than just a home, The Ultima offers an enriched community life...'],
    ['title' => 'How Smart Features Enhance Everyday Living Spaces', 'img' => 'assets/blog4.png', 'cat' => 'SMART HOME INNOVATION', 'date' => '10 MARCH 2025', 'excerpt' => 'Smart features are designed to enhance your comfort and security. Discover how...'],
];

// --- MODIFIED: MOST POPULAR DATA (Simulating 7 posts) ---
$static_popular_base = [
    ['title' => 'Unison Crest: High-End Living with The Ultima', 'img' => 'assets/antriksh/mstpop1.png', 'cat' => 'LUXURY', 'date' => '11 MARCH 2025', 'excerpt' => 'Unison Crest redefines luxury living with sophisticated and exceptionally designed...'],
    ['title' => 'The Evolution: Where Comfort Meets Comfort', 'img' => 'assets/antriksh/mstpop2.png', 'cat' => 'ARCHITECTURE', 'date' => '12 MARCH 2025', 'excerpt' => 'The Evolution Crest is designed for those who seek a perfect blend of opulence and high-end...'],
    ['title' => 'Antriksh: A Sanctuary of Urban Living', 'img' => 'assets/antriksh/mstpop3.png', 'cat' => 'REAL ESTATE', 'date' => '13 MARCH 2025', 'excerpt' => 'Antriksh is a sanctuary and a prime location. Explore a lifestyle that is both luxurious and...'],
    ['title' => 'Driving a Smart & Sustainable Future', 'img' => 'assets/antriksh/mstpop4.png', 'cat' => 'SUSTAINABLE HOME', 'date' => '14 MARCH 2025', 'excerpt' => 'Embracing eco-conscious cutting-edge technology with smart home features...'],
];

// Duplicate posts to reach 7 total (4 + 3)
$static_popular = array_merge(
    $static_popular_base,
    [
        ['title' => 'Investment Benefits of High-Rise Living', 'img' => 'assets/antriksh/mstpop5.png', 'cat' => 'INVESTMENT', 'date' => '15 MARCH 2025', 'excerpt' => 'Why modern high-rise apartments offer superior returns and rental appeal...'],
        ['title' => 'Designing Your Smart Home Interior', 'img' => 'assets/antriksh/mstpop6.png', 'cat' => 'SMART DESIGN', 'date' => '16 MARCH 2025', 'excerpt' => 'Integrating technology seamlessly into luxury interior design...'],
        ['title' => 'Urban Living vs. Suburban Luxury', 'img' => 'assets/antriksh/mstpop7.png', 'cat' => 'LUXURY', 'date' => '17 MARCH 2025', 'excerpt' => 'A comparison of the benefits and trade-offs of city-center luxury residences...'],
    ]
);
// --- END MODIFIED MOST POPULAR DATA ---

// NOTE: We keep all three main trending cards in the PHP array but will only display the first two in the grid
$static_trending_main = [
    ['title' => 'Antriksh: The Future of Luxury Living in Urban Spaces', 'img' => 'assets/trendi1.png', 'cat' => 'LUXURY LIVING', 'date' => '06.11.2025', 'excerpt' => 'Experience the perfect blend of sophistication and ultimate comfort in our thoughtfully designed luxury homes...'],
    ['title' => 'Unison Crest: Elevate Your Lifestyle with Elegant Design', 'img' => 'assets/trendi2.png', 'cat' => 'PREMIUM PROPERTY', 'date' => '06.11.2025', 'excerpt' => 'Unison Crest is more than just a home; it\'s a statement. Discover why our project is the choice for luxury homeowners...'],
];

$static_trending_sidebar = [
    ['title' => 'The Evolution: A Blend of Modern Design and Luxury', 'img' => 'assets/tdright1.png', 'date' => '06 NOV 2025'],
    ['title' => 'The Ultima: A Lifestyle Built Around Smart Systems and Community', 'img' => 'assets/tdright2.png', 'date' => '07 NOV 2025'],
    ['title' => 'Why Investing in High Rise Flats is the Smarter Choice Today', 'img' => 'assets/tdright3.png', 'date' => '08 NOV 2025'],
    ['title' => 'Experience the Convenience of Smart Homes at Antriksh', 'img' => 'assets/tdright4.png', 'date' => '09 NOV 2025'],
];

?>

<main class="page-main">

    <section class="project-hero" role="region" aria-label="Project Hero"
        style="background-image: url('assets/antriksh/blogbg.png');">
        <div class="overlay"></div>
        <div class="container hero-inner">
            <h1 style="font-size:3rem; font-weight: 700;">Blog</h1>
            <p class="project-breadcrumb"
                style="color:rgb(255 255 255); font-size:0.9rem; font-size: 1.25rem ; margin-bottom:5px;"><a
                    href="index.php">Home</a></p>
        </div>
    </section>

    <div class="blog-page-content">

        <div class="container blog-layout-wrapper">

            <div class="blog-section-header">
                <h3 class="section-title"><span class="diamond">◆</span> Recently Posted</h3>
            </div>

            <div class="<?= $recent_count === 1 ? 'single-recent-wrapper' : 'recent-grid-wrapper' ?>">

                <?php if ($recent_count > 0): ?>

                    <?php
                    $is_single_card = $recent_count === 1;
                    $first_blog = $recent_blogs[0];
                    ?>
                    <div class="recent-blog-card <?= $is_single_card ? 'single-horizontal-card' : '' ?>">
                        <div class="recent-img-wrapper">
                            <img src="<?php echo htmlspecialchars($first_blog['image_path']); ?>"
                                onerror="this.src='https://placehold.co/429x300/1F3557/ffffff?text=RECENT+POST'"
                                alt="<?php echo htmlspecialchars($first_blog['title']); ?>">
                        </div>
                        <div class="recent-content">
                            <div class="blog-meta">
                                <span class="category"><?php echo htmlspecialchars($first_blog['category']); ?></span>
                                <span class="separator">|</span>
                                <span class="date"><?php echo date("d F Y", strtotime($first_blog['created_at'])); ?></span>
                            </div>
                            <h2 class="recent-title"><?php echo htmlspecialchars($first_blog['title']); ?></h2>
                            <p class="excerpt recent-excerpt">
                                <?php echo htmlspecialchars(substr($first_blog['description'], 0, 150)); ?>...
                            </p>
                            <!-- <a href="#" class="read-more-link">READ MORE →</a> -->
                        </div>
                    </div>

                    <?php
                    if ($recent_count > 1):
                        for ($i = 1; $i < $recent_count; $i++):
                            $recent_blog = $recent_blogs[$i];
                            ?>
                            <div class="recent-blog-card">
                                <div class="recent-img-wrapper">
                                    <img src="<?php echo htmlspecialchars($recent_blog['image_path']); ?>"
                                        onerror="this.src='https://placehold.co/429x300/1F3557/ffffff?text=RECENT+POST'"
                                        alt="<?php echo htmlspecialchars($recent_blog['title']); ?>">
                                </div>
                                <div class="recent-content">
                                    <div class="blog-meta">
                                        <span class="category"><?php echo htmlspecialchars($recent_blog['category']); ?></span>
                                        <span class="separator">|</span>
                                        <span
                                            class="date"><?php echo date("d F Y", strtotime($recent_blog['created_at'])); ?></span>
                                    </div>
                                    <h2 class="recent-title"><?php echo htmlspecialchars($recent_blog['title']); ?></h2>
                                    <p class="excerpt recent-excerpt">
                                        <?php echo htmlspecialchars(substr($recent_blog['description'], 0, 150)); ?>...
                                    </p>
                                    <!-- <a href="#" class="read-more-link">READ MORE →</a> -->
                                </div>
                            </div>
                        <?php endfor; ?>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="recent-blog-card single-horizontal-card">
                        <div class="recent-img-wrapper">
                            <img src="assets/Antrikshblog.png" alt="Sample Luxury Post Image">
                        </div>
                        <div class="recent-content">
                            <div class="blog-meta">
                                <span class="date"
                                    style="font-size:.875rem;line-height: 1.25rem; font-weight: 700; color: #4B5563;">LUXURY
                                    LIVING </span>
                                <span class="separator">|</span>
                                <span style="font-size:.875rem;line-height: 1.25rem; font-weight: 700 color: #4B5563;"
                                    class="date">16 March 2023</span>
                            </div>
                            <h2 class="recent-title">Antriksh: Redefining Modern Luxury with Smart Living</h2>
                            <p class="excerpt recent-excerpt">Antriksh offers a perfect blend of futuristic design and
                                ultimate comfort. Discover how our advanced smart home features set a new benchmark in
                                luxury living...
                            </p>
                            <!-- <a href="#" class="read-more-link">READ MORE →</a> -->
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="other-articles-grid">
                <?php foreach ($static_articles as $post): ?>
                    <div class="article-card">
                        <div class="article-img-wrapper">
                            <img src="<?= $post['img'] ?>" onerror="this.src='https://placehold.co/200x150'"
                                alt="<?= htmlspecialchars($post['title']) ?>">
                        </div>
                        <div class="article-body">
                            <div class="article-meta">
                                <span class="category"><?= $post['cat'] ?></span>
                                <span class="separator">|</span>
                                <span class="date"><?= $post['date'] ?></span>
                            </div>
                            <h4><?= $post['title'] ?></h4>
                            <p><?= substr($post['excerpt'], 0, 80) ?>...
                            </p>
                            <!-- <a href="#" class="read-more-link">READ MORE</a> -->
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>


            <div class="blog-section-header spacing-top">
                <h3 class="section-title"><span class="diamond">◆</span> Most Popular</h3>
            </div>

            <div class="popular-grid">
                <?php foreach ($static_popular as $post): ?>
                    <div class="popular-card">
                        <div class="pop-img-wrapper">
                            <img src="<?= $post['img'] ?>" onerror="this.src='https://placehold.co/200x180'"
                                alt="<?= htmlspecialchars($post['title']) ?>">
                        </div>
                        <div class="pop-body">
                            <div class="pop-meta">
                                <?= $post['cat'] ?> • <?= $post['date'] ?>
                            </div>
                            <h4><?= $post['title'] ?></h4>
                            <p><?= substr($post['excerpt'], 0, 80) ?>...</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="blog-section-header spacing-top">
                <h3 class="section-title"><span class="diamond">◆</span> Trending Topics</h3>
            </div>

            <div class="trending-container-wrapper">

                <div class="trending-main-grid">
                    <?php
                    // Loop only through the first two items of the array
                    foreach (array_slice($static_trending_main, 0, 2) as $post): ?>
                        <div class="trending-main-card">
                            <div class="trend-main-img">
                                <img src="<?= $post['img'] ?>" onerror="this.src='https://placehold.co/250x180'"
                                    alt="<?= htmlspecialchars($post['title']) ?>">
                            </div>
                            <div class="trend-main-body">
                                <div class="trend-main-meta">
                                    <?= $post['date'] ?> • <?= $post['cat'] ?>
                                </div>
                                <h4><?= $post['title'] ?></h4>
                                <p><?= substr($post['excerpt'], 0, 100) ?>...</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="blog-sidebar-column">
                    <div class="sidebar-box">
                        <div class="trending-list-wrapper">
                            <?php foreach ($static_trending_sidebar as $post): ?>
                                <div class="trending-item">
                                    <div class="trend-thumb">
                                        <img src="<?= $post['img'] ?>" onerror="this.src='https://placehold.co/60x60'"
                                            alt="<?= htmlspecialchars($post['title']) ?>">
                                    </div>
                                    <div class="trend-details">
                                        <div class="trend-meta"><?= $post['date'] ?></div>
                                        <h5><a href="#"><?= $post['title'] ?></a></h5>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <section class="blog-newsletter">
        <div class="container">
            <h2>Stay Updated with Exclusive Real Estate Insights</h2>
            <p>Subscribe to our newsletter to receive the latest news, market trends, and project updates directly to
                your inbox.</p>
            <form class="newsletter-form">
                <input type="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe Now</button>
            </form>
        </div>
    </section>

</main>

<style>
    /* =========================================
    BLOG PAGE STYLES
    ========================================= */

    /* Hero */
    .blog-hero {
        background-image: url('assets/aboutpg1.webp');
        background-size: cover;
        background-position: center;
        height: 350px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
    }

    .blog-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1;
    }

    .blog-hero-inner {
        position: relative;
        z-index: 2;
    }

    .blog-hero-inner h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .blog-hero-inner p {
        font-size: 1.25rem;
    }

    .separator {
        margin: 0 5px;
        color: #ccc;
    }

    /* Container & Header Styles */
    .blog-page-content {
        padding: 60px 0 80px;
        /* NEW: Add horizontal padding for responsiveness */
        padding-left: 20px;
        padding-right: 20px;
    }

    .container {
        width: 100%;
        max-width: 1320px;
        /* SET MAX WIDTH TO 1320px AS REQUESTED */
        margin: 0 auto;
    }

    .blog-section-header {
        margin-bottom: 25px;
    }

    .section-title {
        font-size: 1.8rem;
        color: #2f4372;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .diamond {
        font-size: 1.5rem;
        color: #2f4372;
    }

    .spacing-top {
        margin-top: 50px;
    }

    /* === RECENT POSTS STYLES (Conditional Logic) === */

    /* Default card styling (used by all) */
    .recent-blog-card {
        background: #fff;
        overflow: hidden;
        border-radius: 8px;
        display: block;
        /* Default for grid/stacked */
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .blog-meta {
        font-size: 0.8rem;
        color: #999;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .blog-meta .category {
        color: #2f4372;
    }



    /* 1a. Multi-Post Container (Grid Layout) - $recent_count > 1 */
    .recent-grid-wrapper {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 20px;
        margin-bottom: 40px;
    }

    /* Grid/Stacked Card Styles */
    .recent-grid-wrapper .recent-img-wrapper {
        width: 100%;
        height: 300px;
        overflow: hidden;
    }

    .recent-grid-wrapper .recent-content {
        padding: 20px;
    }

    .recent-grid-wrapper .recent-content .recent-title,
    .recent-content h2 {
        font-size: 1.4rem;
        color: #1f3557;
        margin-bottom: 15px;
        line-height: 1.3;
        font-weight: 700;
    }

    .recent-grid-wrapper .recent-content .recent-excerpt,
    .recent-content .excerpt {
        font-size: 0.9rem;
        color: #555;
        line-height: 1.6;
        margin-bottom: 20px;
    }


    /* 1b. Single Post Container (Block Layout) - $recent_count === 1 */
    .single-recent-wrapper {
        display: block;
        margin-bottom: 40px;
    }

    /* --- HORIZONTAL SINGLE CARD OVERRIDES (FIXED IMAGE WIDTH) --- */
    .single-horizontal-card {
        display: flex;
        flex-direction: row;
        align-items: stretch;
        height: 300px;
        width: 100%;
        max-width: 1320px;
    }

    .single-horizontal-card .recent-img-wrapper {
        width: 429px;
        /* FIXED WIDTH AS REQUESTED */
        flex-shrink: 0;
        height: 300px;
        /* FIXED HEIGHT AS REQUESTED */
        max-height: 400px;
        border-radius: 8px 0 0 8px;
    }

    .single-horizontal-card .recent-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px 0 0 8px;
    }

    .single-horizontal-card .recent-content {
        /* Content takes remaining space, expanding fully */
        width: auto;
        flex-grow: 1;
        padding: 40px 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: left;
        /* Removed min-width to ensure maximal stretch */
    }

    /* Larger font size for the single card title */
    .single-horizontal-card .recent-content .recent-title,
    .single-horizontal-card .recent-content h2 {
        font-size: 1.8rem;
        margin-bottom: 15px;
    }

    .single-horizontal-card .recent-content .recent-excerpt,
    .single-horizontal-card .recent-content .excerpt {
        font-size: 1rem;
    }

    /* General Image Style */
    .recent-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }


    /* --- Other Articles Grid (4-Column Full Width) --- */
    .other-articles-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 60px;
    }

    .article-img-wrapper {
        height: 150px;
        overflow: hidden;
        border-radius: 4px;
        margin-bottom: 10px;
    }

    .article-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .article-meta {
        font-size: 0.65rem;
        color: #999;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .article-body h4 {
        font-size: 0.85rem;
        color: #1f3557;
        margin-bottom: 8px;
        line-height: 1.2;
        font-weight: 700;
    }

    .article-body p {
        font-size: 0.75rem;
        color: #666;
        line-height: 1.4;
        margin-bottom: 10px;
    }


    /* --- Most Popular Grid (4-Column Full Width) --- */
    .popular-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 60px;
    }

    .pop-img-wrapper {
        height: 180px;
        overflow: hidden;
        margin-bottom: 0;
    }

    .pop-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .pop-body {
        padding: 10px;
    }

    .pop-meta {
        font-size: 0.7rem;
        color: #999;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .pop-body h4 {
        font-size: 1rem;
        color: #1f3557;
        margin-bottom: 10px;
        line-height: 1.3;
        font-weight: 700;
    }

    .popular-card p {
        font-size: 0.85rem;
        color: #666;
        line-height: 1.5;
        margin-bottom: 0;
    }


    /* === TRENDING TOPICS MODIFICATION STYLES === */

    /* Wrapper to hold the 2-card grid and the sidebar list side-by-side */
    .trending-container-wrapper {
        display: grid;
        grid-template-columns: 65% 32%;
        /* 2-card grid (65%) | Sidebar List (32%) */
        gap: 40px;
        margin-bottom: 40px;
    }

    /* 4. Trending Main Grid (2-column layout) */
    .trending-main-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 0;
    }

    .trending-main-card {
        box-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
        background: #fff;
        border-radius: 4px;
        overflow: hidden;
    }

    .trend-main-img {
        height: 180px;
        overflow: hidden;
        margin-bottom: 0;
    }

    .trend-main-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .trend-main-body {
        padding: 15px;
    }

    .trend-main-meta {
        font-size: 0.7rem;
        color: #999;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .trend-main-body h4 {
        font-size: 0.95rem;
        color: #1f3557;
        margin-bottom: 10px;
        line-height: 1.4;
        font-weight: 700;
    }

    .trend-main-body p {
        font-size: 0.8rem;
        color: #666;
        line-height: 1.4;
    }


    /* 5. Sidebar Trending List (Positioned next to the grid) */
    .blog-sidebar-column {
        display: block;
        width: 100%;
        margin-bottom: 0;
    }

    .sidebar-box {
        max-width: none;
        width: 100%;
        background: #fff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .sidebar-title {
        font-size: 1.5rem;
        color: #2f4372;
        border-bottom: 2px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 20px;
        font-weight: 700;
    }

    .trending-list-wrapper {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .trending-item {
        display: flex;
        gap: 15px;
        align-items: flex-start;
        padding-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    .trending-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .trend-thumb {
        width: 60px;
        height: 60px;
        flex-shrink: 0;
        border-radius: 4px;
        overflow: hidden;
    }

    .trend-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .trend-details {
        display: flex;
        flex-direction: column;
    }

    .trend-meta {
        font-size: 0.7rem;
        color: #999;
        font-weight: 600;
        text-transform: uppercase;
    }

    .trend-details h5 {
        font-size: 0.9rem;
        color: #222;
        margin: 0;
        line-height: 1.3;
        font-weight: 700;
    }

    .trend-details h5 a {
        color: inherit;
        text-decoration: none;
    }


    /* --- Newsletter --- */
    .blog-newsletter {
        background-color: #233666;
        padding: 60px 20px;
        text-align: center;
        color: #fff;
    }

    .blog-newsletter h2 {
        font-size: 2rem;
        margin-bottom: 10px;
    }

    .blog-newsletter p {
        color: #ccd6ec;
        margin-bottom: 30px;
    }

    .newsletter-form {
        max-width: 500px;
        margin: 0 auto;
        display: flex;
        gap: 10px;
    }

    .newsletter-form input {
        flex: 1;
        padding: 12px 15px;
        border-radius: 4px;
        border: none;
        font-size: 1rem;
    }

    .newsletter-form button {
        background-color: #2F4372;
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.5);
        padding: 12px 25px;
        border-radius: 4px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s, color 0.3s;
    }

    .newsletter-form button:hover {
        background: #fff;
        color: #233666;
        border-color: #fff;
    }

    /* --- Responsive Overrides --- */
    @media (max-width: 1024px) {

        /* General Grid items for tablets (2 columns) */
        .recent-grid-wrapper {
            grid-template-columns: repeat(2, 1fr);
        }

        .other-articles-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .popular-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .trending-main-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        /* Trending Topics: Stack cards and sidebar vertically */
        .trending-container-wrapper {
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        /* Single card must revert to stacked/vertical on tablets */
        .single-horizontal-card {
            flex-direction: column;
            border-radius: 8px;
            height: auto;
        }

        .single-horizontal-card .recent-img-wrapper {
            width: 100%;
            /* Revert to full width stacked */
            height: 250px;
            max-height: none;
            border-radius: 8px 8px 0 0;
        }

        .single-horizontal-card .recent-content {
            /* width: 100%; */
            padding: 20px;
        }

        .single-horizontal-card .recent-content .recent-title {
            font-size: 1.4rem;
        }

        /* Sidebar list center-aligned on smaller screens */
        .blog-sidebar-column {
            justify-content: center;
            display: flex;
        }

        .sidebar-box {
            max-width: 100%;
        }
    }

    @media (max-width: 768px) {
        .blog-hero {
            height: 250px;
        }

        .recent-grid-wrapper {
            grid-template-columns: 1fr;
        }

        .other-articles-grid {
            grid-template-columns: 1fr;
        }

        .popular-grid {
            grid-template-columns: 1fr;
        }

        .trending-main-grid {
            grid-template-columns: 1fr;
        }
    }


    @media (max-width: 600px) {
        .newsletter-form {
            flex-direction: column;
        }

        .newsletter-form button {
            width: 100%;
        }
    }
</style>

<?php include 'footer.php'; ?>