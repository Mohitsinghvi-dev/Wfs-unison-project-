<?php
// subblog.php - Single Blog Post Detail Page
session_start();
// Assuming header and footer include necessary CSS/JS links

// --- STATIC DATA DEFINITIONS ---

// 1. Main Post Details (Simulating "Experience Premium Living at The Ultima")
$post_title = "Experience Premium Living at The Ultima";
$post_meta = "Real Estate Insights • 3 months ago";
$post_content = [
    'intro' => "Nestled in the heart of The Ultima, VIP Road, opp. Shyam Palace, Vesu, Surat, Gujarat 395007, The Ultima is a perfect fusion of modern architecture and world-class amenities. Designed for those who seek unparalleled luxury, this project offers spacious 3 & 4 BHK apartments with panoramic city views, top-tier security, and an elite lifestyle.",
    'section1_title' => "Why Choose The Ultima?",
    'section1_content' => [
        'Prime Location' => "The Ultima, VIP Road, opp. Shyam Palace, Vesu, Surat, Gujarat 395007, with seamless connectivity to major hubs and essential services.",
        'Ultra-Luxury Amenities' => "A world-class clubhouse, infinity pool, spa, and sky lounge redefine leisure.",
        'Design Excellence' => "Thoughtfully planned layouts ensure maximum space utilization and natural light.",
        'Smart Home Technology' => "Integrated automation systems for security, lighting, and climate control.",
    ],
    'section2_title' => "Unparalleled Lifestyle",
    'section2_content' => "Imagine waking up to breathtaking sunrise views from your private balcony, enjoying a morning jog in the lush green landscapes, and spending evenings at an exclusive rooftop lounge. At The Ultima, every day feels like a five-star experience.",
    'quote' => [
        'text' => "Luxury is not just about a home; it's about a lifestyle. The Ultima sets a new benchmark for upscale living with its iconic design and unbeatable amenities.",
        'author' => "— Real Estate Expert"
    ],
    'summary_title' => "Summary",
    'summary_text' => "The Ultima isn't just a residential project; it's a lifestyle statement. With top-tier amenities, a strategic location, and premium residences, this is an unparalleled opportunity for homebuyers and investors. Whether you're prioritizing convenience, luxury, returns, or investment value, The Ultima is designed to cater to the most discerning tastes. Book your dream home today!",
];

// 2. Sidebar Recent Projects (Matching the list items in the screenshot)
// --- OLD (Simple Project Array) ---
/*
$sidebar_recent_projects = [
    'Antriksh',
    'The Ultima',
    'Unison Crest',
    'The Evolution'
];
*/

// --- NEW (Project Array with Names and Filenames) ---
$sidebar_recent_projects = [
    ['name' => 'Antriksh', 'url' => 'antriksh.php'],
    ['name' => 'The Ultima', 'url' => 'ultima.php'],
    ['name' => 'Unison Crest', 'url' => 'crest.php'],
    ['name' => 'The Evolution', 'url' => 'evolution.php']
];
// 3. Sidebar Recent Posts (Matching the list items in the screenshot)
$sidebar_recent_posts = [
    ['title' => 'Going all-in with millennial design', 'date' => '05 Aug 2022'],
    ['title' => 'Exploring new ways of decorating', 'date' => '05 Aug 2022'],
    ['title' => 'Handmade pieces that took time to make', 'date' => '05 Aug 2022'],
    ['title' => 'Modern home in Milan', 'date' => '05 Aug 2022'],
    ['title' => 'Colorful office redesign', 'date' => '05 Aug 2022'],
];

// --- END STATIC DATA ---

?>
<?php include 'header.php'; ?>

<main class="page-main">

    <section class="project-hero" role="region" aria-label="Project Hero"
        style="background-image: url('assets/antriksh/antrikshbg-1.png');">
        <div class="overlay"></div>
        <div class="container hero-inner">
            <h1 style="font-size:3rem; font-weight: 700;">Blog</h1>
            <p class="project-breadcrumb"
                style="color:rgb(255 255 255); font-size:0.9rem; font-size: 1.25rem ; margin-bottom:5px;"><a
                    href="index.php">Home</a></p>
        </div>
    </section>

    <div class="container blog-detail-content">

        <div class="detail-layout-wrapper">

            <div class="post-main-column">

                <h1 class="post-title"><?= $post_title ?></h1>
                <p class="post-meta"><?= $post_meta ?></p>

                <p class="post-text-block intro-text"><?= $post_content['intro'] ?></p>

                <h2 class="post-heading"><?= $post_content['section1_title'] ?></h2>
                <ul class="post-list">
                    <?php foreach ($post_content['section1_content'] as $key => $value): ?>
                        <li>
                            <p><strong><?= $key ?>:</strong> <?= $value ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <h2 class="post-heading"><?= $post_content['section2_title'] ?></h2>
                <p class="post-text-block"><?= $post_content['section2_content'] ?></p>

                <div class="post-image-main">
                    <img src="assets/contactimg1.png" alt="Luxury Entrance of The Ultima"
                        style="width: 100%; border-radius: 4px;">
                </div>

                <blockquote class="post-quote">
                    <p>"<?= $post_content['quote']['text'] ?>"</p>
                    <cite><?= $post_content['quote']['author'] ?></cite>
                </blockquote>

                <a href="#" class="explore-btn">Explore The Ultima</a>
                <div class="post-summary-box">
                    <h3 class="summary-title"><?= $post_content['summary_title'] ?></h3>
                    <p><?= $post_content['summary_text'] ?></p>
                </div>

            </div>

            <div class="post-sidebar-column">

                <div class="sidebar-box sidebar-search">
                    <input type="text" placeholder="Search..." class="search-input">
                    <button class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>

                <div class="sidebar-box sidebar-projects">
                    <h2 class="sidebar-title">Recent Projects</h2>
                    <ul class="project-list">
                        <?php foreach ($sidebar_recent_projects as $project): ?>
                            <li>
                                <a href="<?= $project['url'] ?>">
                                    <svg stroke="currentColor" fill="none" stroke-width="1.5" viewBox="0 0 24 24"
                                        aria-hidden="true" class="text-CustomBlue" height="1em" width="1em"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z">
                                        </path>
                                    </svg> <?= $project['name'] ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="sidebar-box sidebar-recent-posts">
                    <h2 class="sidebar-title">Recent Posts</h2>
                    <ul class="recent-posts-list">
                        <?php foreach ($sidebar_recent_posts as $post): ?>
                            <li class="post-item">
                                <a href="#">
                                    <h4 class="post-title-small"><?= $post['title'] ?></h4>
                                </a>
                                <p class="post-date"><?= $post['date'] ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

        </div>

    </div>



</main>

<style>
    /* =========================================
    BLOG DETAIL PAGE STYLES (subblog.php)
    ========================================= */

    /* Hero Section */
    .blog-hero {
        background-image: url('assets/contactbg1.png');
        /* Use a placeholder or actual image */
        background-size: cover;
        background-position: center;
        height: 250px;
        /* Shorter height */
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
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

    /* --- Layout Wrapper (Main Content + Sidebar) --- */
    .blog-detail-content {
        padding: 60px 0;
    }

    .detail-layout-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 60px;
    }

    .post-main-column {
        flex: 0 0 70%;
        /* Main content takes 70% */
        max-width: 70%;
    }

    .post-sidebar-column {
        flex: 0 0 30%;
        /* Sidebar takes 30% */
        max-width: 30%;
        position: sticky;
        top: 20px;
        /* Make sidebar sticky */
    }

    /* --- Main Post Content Styling --- */
    .post-title {
        font-size: 2.2rem;
        color: #2f4372;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .post-meta {
        font-size: 0.9rem;
        color: #888;
        margin-bottom: 30px;
    }

    .post-text-block {
        font-size: 1rem;
        line-height: 1.6;
        color: #333;
        margin-bottom: 20px;
    }

    .intro-text {
        font-weight: 600;
        /* Intro paragraph often stands out */
    }

    .post-heading {
        font-size: 1.5rem;
        color: #2f4372;
        font-weight: 700;
        margin-top: 40px;
        margin-bottom: 15px;
    }

    .post-list {
        list-style: none;
        padding-left: 0;
        margin-bottom: 30px;
    }

    .post-list li {
        margin-bottom: 10px;
        padding-left: 20px;
        position: relative;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .post-list li::before {
        content: '◆';
        /* Diamond bullet point */
        color: #2f4372;
        font-size: 0.8em;
        position: absolute;
        left: 0;
        top: 0;
    }

    .post-image-main {
        margin: 30px 0;
        overflow: hidden;
        border-radius: 4px;
    }

    .post-image-main img {
        display: block;
        width: 100%;
        height: auto;
    }

    /* Quote Block Styling */
    .post-quote {
        background: #f8f8f8;
        border-left: 5px solid #2f4372;
        padding: 20px 30px;
        margin: 30px 0;
        font-style: italic;
        color: #555;
    }

    .post-quote p {
        font-size: 1.1rem;
        line-height: 1.5;
        margin-bottom: 10px;
    }

    .post-quote cite {
        display: block;
        text-align: right;
        font-style: normal;
        color: #2f4372;
        font-weight: 600;
    }

    /* Summary Box Styling (As seen in the screenshot) */
    .post-summary-box {
        background: #e9eff7;
        padding: 30px;
        border-radius: 4px;
        margin-top: 40px;
        margin-bottom: 40px;
    }

    .summary-title {
        font-size: 1.2rem;
        color: #2f4372;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .post-summary-box p {
        font-size: 0.9rem;
        line-height: 1.6;
        color: #333;
    }

    .explore-btn {
        display: inline-block;
        background-color: #2f4372;
        color: #fff;
        padding: 10px 20px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 30px;
        transition: background-color 0.3s;
    }

    .explore-btn:hover {
        background-color: #1f3557;
    }


    /* --- Sidebar Styling --- */

    /* --- Sidebar Recent Projects Hover Underline --- */

    .project-list li a {
        /* Base styles already defined: display: block; padding: 8px 0; etc. */
        position: relative;
        /* Needed for the absolute pseudo-element */
        overflow: hidden;
        /* Important: Ensures the line starts hidden off to the side */
        padding-bottom: 9px;
        /* Increase padding slightly to make room for the underline */
    }

    .project-list li a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        /* Start with zero width */
        height: 1px;
        background-color: #2f4372;
        /* Dark blue color */
        transition: width 0.3s ease-out;
        /* Smooth animation for width expansion */
    }

    .project-list li a:hover::after {
        width: 100%;
        /* Expand to full width on hover */
    }

    .sidebar-box {
        background: #fff;
        padding: 25px;
        border-radius: 4px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
    }

    .sidebar-title {
        font-size: 1.2rem;
        color: #2f4372;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 15px;
        font-weight: 700;
    }

    /* Search Bar */
    .sidebar-search {
        display: flex;
        padding: 0;
        border: 1px solid #ddd;
        border-radius: 4px;
        overflow: hidden;
    }

    .search-input {
        flex-grow: 1;
        border: none;
        padding: 12px 15px;
        outline: none;
        font-size: 1rem;
    }

    .search-btn {
        background: #2f4372;
        color: #fff;
        border: none;
        padding: 10px 15px;
        cursor: pointer;
        transition: background 0.3s;
        font-size: 1.1rem;
    }

    .search-btn:hover {
        background: #1f3557;
    }

    /* Recent Projects List */
    .project-list {
        list-style: none;
        padding: 0;
    }

    .project-list li a {
        display: block;
        padding: 8px 0;
        color: #333;
        text-decoration: none;
        font-size: 0.95rem;
        border-bottom: 1px dashed #eee;
        transition: color 0.3s;
    }

    .project-list li:last-child a {
        border-bottom: none;
    }

    .project-list li a:hover {
        color: #2f4372;
    }

    .project-list i {
        font-size: 0.8em;
        margin-right: 8px;
        color: #2f4372;
    }

    /* Recent Posts List (Similar to sidebar/trending list) */
    .recent-posts-list {
        list-style: none;
        padding: 0;
    }

    .recent-posts-list .post-item {
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px dashed #eee;
    }

    .recent-posts-list .post-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .post-title-small {
        font-size: 0.95rem;
        color: #2f4372;
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 5px;
    }

    .post-title-small a {
        color: inherit;
        text-decoration: none;
    }

    .post-date {
        font-size: 0.75rem;
        color: #999;
    }

    


    /* --- Responsive Styles --- */
    @media (max-width: 1024px) {

        .post-main-column,
        .post-sidebar-column {
            flex-basis: 100%;
            max-width: 100%;
            position: static;
            /* Disable sticky sidebar on mobile */
        }

        .detail-layout-wrapper {
            flex-direction: column;
            gap: 40px;
        }

        .post-title {
            font-size: 1.8rem;
        }

        .footer-cta-wrapper .container {
            padding: 0 20px;
        }

        .cta-left,
        .cta-center,
        .cta-right {
            flex-basis: 100%;
            min-width: 100%;
        }
    }

    @media (max-width: 600px) {
        .post-quote {
            padding: 20px 15px;
        }

        .post-quote p {
            font-size: 1rem;
        }
    }
</style>

<?php include 'footer.php'; ?>