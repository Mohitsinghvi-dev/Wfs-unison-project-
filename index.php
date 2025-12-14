<?php
// index.php
session_start();
include 'header.php'; // Includes the global header
include 'db.php';     // <<< REQUIRED: Includes the MySQL connection file

// --- START Integrated Database and Submission Logic ---
$status_message = '';
$show_modal = false; // Flag to trigger the success/error popup

// Check if the form was submitted (using the button name 'submit_contact_index')
if (isset($_POST['submit_contact_index'])) {
    // 1. Sanitize inputs
    // Assuming $conn is available from the included 'db.php'
    $name = $conn->real_escape_string($_POST['name'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $message = $conn->real_escape_string($_POST['message'] ?? '');

    // 2. Validation
    if (empty($name) || empty($email)) {
        $status_message = 'Please fill all required fields (Name and Email).';
        $show_modal = 'error';
    } else {
        // 3. Database Insertion (using prepared statement for security)
        $stmt = $conn->prepare("INSERT INTO inquiries (name, email, message) VALUES (?, ?, ?)");

        if ($stmt === false) {
            error_log("Prepare failed: " . $conn->error);
            $status_message = 'Oops! An unexpected error occurred. Please try again.';
            $show_modal = 'error';
        } else {
            $stmt->bind_param("sss", $name, $email, $message);

            if ($stmt->execute()) {
                $status_message = 'Your appointment request has been sent successfully! We will contact you shortly.';
                $show_modal = 'success';
            } else {
                error_log("Contact Form Error: " . $stmt->error);
                $status_message = 'Oops! An unexpected error occurred. Please try again.';
                $show_modal = 'error';
            }
            $stmt->close();
        }
    }
    // REMOVED: $conn->close(); <-- This was likely the source of instability.
}

// --- END Integrated Database and Submission Logic ---
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unison Developer</title>
    <style>
        /* =========================================
   CONTACT PAGE STYLES (EXACT SCREENSHOT MATCH)
   ========================================= */

        /* Hero Section Styles are inlined in HTML */

        /* --- 2. Info Cards Section --- */
        .contact-info-cards {
            position: relative;
            top: 117px;
        }

        .info-grid-wrapper {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .info-card {
            background: #2F4372;
            color: #fff;
            padding: 30px;
            border-radius: 4px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        /* --- 3. Form & Image Section --- */
        .form-layout {
            display: flex;
            min-height: 550px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        /* Left Side: Form Box */
        .form-box {
            flex: 1;
            background-color: #2F4372;
            padding: 50px;
            color: #fff;
        }

        /* Right Side: Image Box */
        .image-box {
            flex: 1;
            background-size: cover;
            background-position: center;
            min-height: 100%;
        }

        /* Form Input Styling (Custom Look) */
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-label {
            background-color: #2F4372;
            padding: 0 8px;
            font-size: 0.85rem;
            color: #ccd6ec;
            position: absolute;
            top: -10px;
            left: 15px;
            z-index: 10;
            font-weight: 500;
            pointer-events: none;
            /* Allows click through to input */
        }

        .input-field {
            width: 100%;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 6px;
            padding: 18px 20px;
            color: #fff;
            outline: none;
            transition: border-color 0.3s;
        }

        .input-field:focus {
            border-color: #fff;
        }

        .textarea-field {
            min-height: 100px;
            resize: vertical;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            background-color: #fff;
            color: #2F4372;
            font-size: 1.1rem;
            font-weight: 700;
            padding: 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .submit-btn:hover {
            background-color: #e0e0e0;
        }


        /* --- Modal/Popup Styles --- */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 5000;
            display: none;
            /* Initially hidden */
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            animation: slideIn 0.3s;
        }

        .modal-content h4 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .modal-content p {
            font-size: 1rem;
            color: #555;
            margin-bottom: 20px;
        }

        .modal-close-btn {
            background: #2F4372;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }


        /* --- Responsive Styles --- */
        @media (max-width: 1024px) {
            .info-grid-wrapper {
                grid-template-columns: repeat(2, 1fr);
                /* 2 columns on tablet */
            }
        }

        @media (max-width: 768px) {

            .info-grid-wrapper {
                grid-template-columns: 1fr;
                /* 1 column on mobile */
            }

            .form-layout {
                /* Ensures form and image stack vertically */
                flex-direction: column;
                min-height: auto;
                /* --- FIX 1: Ensure the entire layout container is centered --- */
                margin: 0 auto;
            }

            .form-box {
                flex-basis: 100%;
                padding: 30px 20px;
                /* Reduced side padding slightly for mobile aesthetic */

                /* --- FIX 2: Explicitly remove margin/centering from the form box --- */
                margin: 0;
                text-align: left;
            }

            .image-box {
                display: block;
                min-height: 256px;
                height: 200px;
                flex-basis: 100%;
            }

            .input-field {
                width: 85%
            }
        }
    </style>
</head>

<link rel="stylesheet" href="style.css?v=2">
<script src="index.js"></script>
<div class="main">

    <section class="banner-section">
        <img src="assets/bannervideo.gif" alt="Luxury apartment complex exterior" class="gif-banner">
    </section>

    <section class="stats-banner" id="stats-counter-section">
        <div class="container" style="display: flex; justify-content: space-around; flex-wrap: wrap;">

            <div class="stats-block">
                <span class="stats-number" data-target="47" data-unit="+">0</span>
                <p class="stats-desc">Constructed Area (sq. ft.)</p>
            </div>
            <div class="stats-block">
                <span class="stats-number" data-target="8000" data-unit="+">0</span>
                <p class="stats-desc">Happy Clients</p>
            </div>

            <div class="stats-block">
                <span class="stats-number" data-target="25" data-unit="+">0</span>
                <p class="stats-desc">Years of Experience</p>
            </div>

        </div>
    </section>

    <section class="about-slider-section">
        <div class="container" style="display: flex; flex-wrap: wrap; gap: 40px; align-items: stretch;">

            <div class="about-slider-content" style="flex: 3; min-width: 300px;">

                <div class="section-header">
                    <h2 style="color: #2f4372; font-weight: 700; font-size: 1.5rem; margin-bottom: 20px;">
                        ◆ ABOUT UNISON DEVELOPER
                    </h2>
                </div>

                <div class="about-text">
                    <p>
                        At **Unison Developer**, we don't just build homes—we create exceptional living
                        experiences with **25 years of expertise** in the real estate industry. We have built a
                        reputation for excellence, innovation, and trust. Every home we design is a blend of
                        elegance, functionality, and lasting quality, ensuring a perfect space for families to grow
                        and thrive.
                    </p>
                    <p>
                        Specializing in residential developments, we focus on crafting thoughtfully planned communities
                        that offer comfort, luxury, and a true sense of belonging. Our commitment to integrity and
                        customer satisfaction drives us to turn dreams into reality.
                    </p>
                </div>

                <a href="aboutus.php" class="about-btn"
                    style="background: #2f4372; color: #fff; padding: 10px 25px; border-radius: 4px; margin-top: 20px; display: inline-block;">
                    KNOW MORE
                </a>
            </div>

            <div class="about-slider" style="flex: 2; min-width: 300px;">

                <img id="about-slide-img" src="assets/about1.png" alt="Project Slider Image" class="about-image"
                    style="width: 100%; height: 100%; object-fit: cover; max-width:600px;">

                <button class="slider-arrow left" onclick="showPrevSlide()">❮</button>
                <button class="slider-arrow right" onclick="showNextSlide()">❯</button>

            </div>
        </div>
    </section>

    <?php
    // index.php (Project Section - Continuation)
    
    // --- DEFINE SVG ICONS (Ensure these are defined once at the top of the PHP file) ---
    $location_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
    <circle cx="12" cy="10" r="3"></circle>
</svg>';

    $apartment_icon = '<svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" class="text-2xl" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M7 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path><path d="M22 17v-3h-20"></path><path d="M2 8v9"></path><path d="M12 14h10v-2a3 3 0 0 0 -3 -3h-7v5z"></path></svg>';

    $area_icon = '<img style="width: 24px; height: 24px;" style src="assets/apartement.svg" alt="">';
    // --- END ICON DEFINITIONS ---
    ?>

    <?php
    // Define the unique link URLs in the array as the 7th and 8th elements
    $projects = [
        ["Antriksh", "assets/ourprojects1.png", "On Going", "Antriksh, Opp. Shaligram Heights, Nr. Atlanta Shopping Mall, Althan, Surat, Gujarat ", "3 & 4 BHK", "2290-3100 sqft", "antriksh.php", "https://maps.app.goo.gl/RPg1SUxszzaPnF3m7"],
        ["The Ultima", "assets/ourprojects2.png", "On Going", "The Ultima, VIP Road, opp. Shyam Palace, Vesu, Surat, Gujarat ", "3 & 4 BHK", "2550 - 3400 sqft", "ultima.php", "https://maps.app.goo.gl/Ag1gC5V9mq7qMVCX7"],
        ["Unison Crest", "assets/ourprojects3.png", "On Going", "Unison Crest, Vesu Canal Rd, Vesu, Surat, Gujarat ", "4 & 5 BHK", "4600-5700 sqft", "crest.php", "https://maps.app.goo.gl/NL3yPUj7ptwGpF7v9"],
        ["The Evolution", "assets/ourprojects4.png", "Completed", "The Evolution, VIP Road, Vesu, Surat, Gujarat ", "3 BHK", "2355-2440 sqft", "evolution.php", "https://maps.app.goo.gl/xvnSjovxBJMtL5tT6"]
    ];
    ?>

    <div class="projects-section">

        <div class="projects-header">
            <h2>◆ OUR PROJECTS</h2>
            <div class="projects-nav">
                <button class="proj-arrow left" onclick="showPrevProject()">❮</button>
                <button class="proj-arrow right" onclick="showNextProject()">❯</button>
            </div>
        </div>

        <div class="projects-slider">
            <div class="projects-cards" id="projects-cards">
                <?php
                foreach ($projects as $p) {
                    $statusClass = strtolower(str_replace(' ', '', $p[2]));

                    // 1. Define the unique project page link
                    $projectUrl = $p[6];

                    // 2. Define the Google Maps link (hardcoded URL)
                    $mapsLink = $p[7];

                    echo <<<EOT
                    <div class='project-card'>
                        
                        <a href="{$projectUrl}" style="text-decoration: none; color: inherit; display: block;">
                            <div class='card-image-wrapper'>
                                <div class='proj-status {$statusClass}'>{$p[2]}</div>
                                <img src='{$p[1]}' alt='{$p[0]}' class='proj-img'>
                            </div>
                            
                            <div class='card-content'>
                                <div class='proj-title'>{$p[0]}</div>
                            </div>
                        </a>
                        
                        <div class='proj-location'>
                            <span class='loc-icon'>{$location_icon}</span> 
                            <a href="{$mapsLink}" target="_blank" style="text-decoration: none; color: inherit;">{$p[3]}</a>
                        </div>
                        
                        <div class='card-footer'>
                        
                            <div class='footer-item'>
                                <span class='icon'>{$apartment_icon}</span>
                                <span>{$p[4]}</span>
                            </div>
                            <div class='footer-separator'></div>
                            <div class='footer-item'>
                                <span class='icon'>{$area_icon}</span>
                                <span>{$p[5]}</span>
                            </div>
                        </div>
                    </div>
EOT;
                }
                ?>
            </div>
        </div>
    </div>
    <div class="expertise-wrapper">

        <div class="expertise-hero-bg" style="background-image: url('assets/bg1.png');"></div>

        <div class="expertise-overlap-container">
            <div class="expertise-single-box">

                <div class="expertise-item">
                    <div class="expertise-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                            <path d="M12 14l4 2v3l-4-2-4 2v-3l4-2z"></path>
                        </svg>
                    </div>
                    <h3>Expertise and Experience</h3>
                    <p>With 25+ years of experience, we deliver top-quality homes with a focus on craftsmanship,
                        innovation, and attention to detail.</p>
                </div>

                <div class="expertise-item">
                    <div class="expertise-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            <path d="M12 16v6"></path>
                            <path d="M16 16v6"></path>
                            <path d="M8 16v6"></path>
                        </svg>
                    </div>
                    <h3>Quality Craftsmanship</h3>
                    <p>Using the finest materials and the latest building techniques, we build homes that are durable,
                        beautiful, and built to last.</p>
                </div>

                <div class="expertise-item">
                    <div class="expertise-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                            </path>
                        </svg>
                    </div>
                    <h3>Cutting-Edge Technology</h3>
                    <p>We integrate the latest technology in construction, from smart home features to advanced building
                        techniques.</p>
                </div>

                <div class="expertise-item">
                    <div class="expertise-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 18h6"></path>
                            <path d="M10 22h4"></path>
                            <path
                                d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14">
                            </path>
                        </svg>
                    </div>
                    <h3>Innovative Design</h3>
                    <p>Our homes feature modern, innovative designs that blend functionality with aesthetic appeal.</p>
                </div>

            </div>
        </div>
    </div>

    <div class="blogs-section">
        <div class="blogs-header">
            <h2>◆ OUR BLOGS</h2>
            <a href="#" class="view-all-btn">View All</a>
        </div>

        <div class="blogs-grid">

            <div class="featured-blog-image">
                <img src="assets/ourblog1.png" alt="Blog Post Image">
            </div>

            <div class="featured-blog-content">
                <p class="blog-meta">REAL ESTATE • 16 JANUARY 2025</p>
                <h3 class="blog-title-large">
                    The Ultimate Guide to Choosing the Perfect Flat: Location, Amenities & Investment Tips
                </h3>
                <p class="blog-snippet">
                    Finding the perfect flat goes beyond just price—it's about location, amenities, future value, and
                    lifestyle. In this guide, we break down the key factors to consider when buying a flat, from
                    choosing the right neighborhood to evaluating construction quality and resale potential.
                </p>
                <a href="subblog.php" class="blog-read-more">Read More</a>
            </div>

            <div class="secondary-blog-card">
                <div class="secondary-blog-image">
                    <img src="assets/ourblog2.png" alt="Blog Post Image">
                </div>
                <div class="secondary-blog-content">
                    <p class="blog-meta">REAL ESTATE • 13 MARCH 2024</p>
                    <h3 class="blog-title-small">
                        Discover The Secret To Finding Your Dream Home In 30 Days Or Less!
                    </h3>
                    <p class="blog-snippet">
                        Finding the perfect home doesn't have to take months! With the right strategy, expert guidance,
                        and a clear vision, you can secure your dream flat...
                    </p>
                    <a href="subblog.php" class="blog-read-more">Read More</a>
                </div>
            </div>

        </div>
    </div>
    <section class="contact-form-image-section" style="padding: 40px 0 80px;">
        <div class="container">
            <h2 style="font-size: 1.5rem; color: #2F4372; text-align: center; margin-bottom: 40px; margin-top:50px;">Get
                In Touch</h2>

            <div class="form-layout">

                <!-- Left Side: FORM BOX (Dark Blue with field styling matching screenshot) -->
                <div class="form-box">

                    <h3 style="color: #fff; font-size: 1.8rem; margin-bottom: 30px; font-weight: 500;">Leave us a
                        message</h3>

                    <!-- Form action targets itself -->
                    <form method="POST" action="contact.php" style="width: 100%;">
                        <input type="hidden" name="submit_contact" value="1">

                        <!-- Input 1: Name -->
                        <div class="input-group">
                            <label for="name" class="input-label">Name</label>
                            <input type="text" id="name" name="name" required placeholder="Enter Your Name"
                                class="input-field">
                        </div>

                        <!-- Input 2: Email -->
                        <div class="input-group">
                            <label for="email" class="input-label">Email</label>
                            <input type="email" id="email" name="email" required placeholder="Enter Your Email"
                                class="input-field">
                        </div>

                        <!-- Input 3: Message -->
                        <div class="input-group">
                            <label for="message" class="input-label">Your Message</label>
                            <textarea id="message" name="message" rows="4" required placeholder="Your Message"
                                class="input-field textarea-field"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="submit-btn">
                            Send
                        </button>
                    </form>
                </div>

                <!-- Right Side: IMAGE BOX (Matching Screenshot) -->
                <div class="image-box" style="background-image: url('assets/contactimg1.png');">
                </div>
            </div>
        </div>
    </section>

    <div id="statusModal" class="modal-overlay">
        <div id="modalContent" class="modal-content">
            <h4 id="modalTitle"></h4>
            <p id="modalMessage"></p>
            <button onclick="document.getElementById('statusModal').style.display='none'"
                class="modal-close-btn">Close</button>
        </div>
    </div>
</div>
<script>
    // JAVASCRIPT FOR STATS COUNTER (Already Exists in your code)
    const counterSection = document.getElementById('stats-counter-section');
    const counters = document.querySelectorAll('.stats-number');
    let observer = null;
    let countingStarted = false;

    function countUp(targetElement, targetValue, unit, duration = 2000) {
        const startTimestamp = performance.now();
        const startValue = 0;

        function step(currentTimestamp) {
            const timeElapsed = currentTimestamp - startTimestamp;
            const progress = Math.min(timeElapsed / duration, 1);
            const currentValue = Math.floor(progress * targetValue);

            targetElement.textContent = currentValue.toLocaleString() + unit;

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                targetElement.textContent = targetValue.toLocaleString() + unit;
            }
        }

        requestAnimationFrame(step);
    }

    function handleIntersection(entries, observer) {
        entries.forEach(entry => {
            if (entry.isIntersecting && !countingStarted) {
                countingStarted = true;

                counters.forEach(counter => {
                    const target = parseInt(counter.getAttribute('data-target'));
                    const unit = counter.getAttribute('data-unit') || '';

                    if (!isNaN(target)) {
                        countUp(counter, target, unit);
                    }
                });

                observer.unobserve(entry.target);
            }
        });
    }

    if (counterSection && counters.length > 0 && window.IntersectionObserver) {
        observer = new IntersectionObserver(handleIntersection, {
            root: null,
            rootMargin: '0px',
            threshold: 0.5
        });

        observer.observe(counterSection);
    }


    // --- ABOUT SLIDER LOGIC (Assuming it's defined in index.js) ---
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize About Slider (assuming showSlide is in index.js)
        if (typeof showSlide === 'function') {
            showSlide(0);
        }
    });

    // NEW JAVASCRIPT TO SHOW MODAL AFTER PHP PROCESSING
    document.addEventListener('DOMContentLoaded', function () {
        const showModal = "<?= $show_modal ?>";
        const statusMessage = "<?= $status_message ?>";
        const modal = document.getElementById('statusModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');

        if (showModal && modal) {
            modal.style.display = 'flex';
            modalMessage.textContent = statusMessage;

            if (showModal === 'success') {
                modalTitle.textContent = "Success!";
                modalTitle.style.color = '#10b981'; // Green for success
                // Clear the form fields on success
                const form = document.querySelector('.contact-form-box form');
                if (form) {
                    form.reset();
                }
            } else {
                modalTitle.textContent = "Submission Failed";
                modalTitle.style.color = '#ef4444'; // Red for error
            }
        }
    });
</script>


<?php
include 'footer.php';
?>