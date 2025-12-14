<?php
// about.php
include 'header.php';
?>

<main class="about-page-main">

    <!-- 1. HERO SECTION -->
    <section class="project-hero" role="region" aria-label="Project Hero"
        style="background-image: url('assets/aboutusbg.png');">
        <div class="overlay"></div>
        <div class="container hero-inner">
            <h1 style="font-size:3rem; font-weight: 700;">About Us</h1>
            <p class="project-breadcrumb"
                style="color:rgb(255 255 255); font-size:0.9rem; font-size: 1.25rem ; margin-bottom:5px;"><a
                    href="index.php">Home</a></p>
        </div>
    </section>

    <div class="container">

        <!-- 2. WHO WE ARE (Intro) -->
        <section class="who-section">
            <div class="section-header">
                <div class="projects-title-row">
                    <span class="projects-diamond"></span>
                    <span style="text-transform:none;font-size: 2.25rem;line-height: 2.5rem;" class="projects-title">Who
                        We Are</span>
                </div>
            </div>
            <div class="who-text">
                <p>Our Journey from scratch to hatch</p>
                <p>
                    At Unison Developer, we are more than just a real estate agency—we are your trusted partners in
                    finding the perfect place to call home. With a deep understanding of the market and a passion for
                    helping clients, we specialize in buying, selling, and investing in properties that match your
                    dreams and lifestyle. Our team of experienced professionals is committed to providing transparent,
                    efficient, and personalized real estate solutions. Whether you are a first-time homebuyer, an
                    investor, or looking for your next commercial space, we ensure a seamless and stress-free experience
                    from start to finish. At Unison Developer, we don’t just sell properties—we build lasting
                    relationships based on trust, integrity, and exceptional service. Let’s turn your real estate goals
                    into reality!

                </p>
                <p>
                    Your Dream. Our Commitment.
                </p>
            </div>
        </section>

        <!-- 3. MISSION / VISION COLLAGE -->
        <section class="luxury-grid">
            <div class="collage-grid">

                <div class="tile image-left">
                    <img height="368px" src="assets/bluebox1.png" alt="Luxury Balcony">
                </div>

                <div class="tile what-card">
                    <h4>What We Do</h4>
                    <p>We specialize in crafting high-quality spaces tailored to modern lifestyles. Our focus areas
                        include:</p>
                    <ul style="list-style: none; padding: 0; margin-top: 10px;">
                        <li style="margin-bottom: 10px;">✔ <strong>Residential Developments:</strong> Designing and
                            building homes that blend comfort, style, and functionality.</li>
                        <li style="margin-bottom: 10px;">✔ <strong>Commercial Spaces:</strong> Creating work
                            environments
                            that promote productivity and growth.</li>
                        <li>✔ <strong>Sustainable Communities:</strong> Using eco-friendly practices for harmonious
                            living spaces.</li>
                    </ul>
                </div>

                <div class="tile image-right">
                    <img height="368px" src="assets/bluebox2.png" alt="Green Landscape">
                </div>

                <div class="tile why-card">
                    <h2>Why Choose Us?</h2>
                    <p>We stand apart in the real estate industry due to our commitment to quality and customer
                        satisfaction:</p>
                    <ul style="list-style: none; padding: 0; margin-top: 10px;">
                        <li style="margin-bottom: 10px;">✔ <strong>Quality Craftsmanship:</strong>Using premium
                            materials and cutting-edge technology.</li>

                        <li style="margin-bottom: 10px;">✔ <strong>Customer-Centric Approach:</strong> Tailoring
                            solutions to meet client needs.
                            that promote productivity and growth.</li>

                        <li>✔ <strong>Transparency & Trust:</strong> Upholding ethical practices and clear
                            communication.</li>
                    </ul>
                </div>

                <div class="tile image-bottom">
                    <img width="440" height="378px" src="assets/bluebox3.png" alt="Pool Area">
                </div>

                <div class="tile vision-card">
                    <h2>Our Vision</h2>
                    <p>At Unison Developer, we envision a future where every space tells a story. Our core values drive
                        us to create developments that enhance lives while shaping tomorrow’s skyline:</p>
                    <ul style="list-style: none; padding: 0; margin-top: 10px;">
                        <li style="margin-bottom: 10px;">✔ <strong>Innovation :</strong> Pioneering modern design and
                            smart technology integration.</li>
                        <li style="margin-bottom: 10px;">✔ <strong>Sustainability</strong>Building eco-conscious and
                            energy-efficient spaces.</li>
                        <li>✔ <strong>Community</strong> Fostering inclusive, vibrant neighborhoods.</li>
                    </ul>
                </div>

            </div>
        </section>

        <!-- 4. PROJECTS GALLERY (Tabs) -->
        <!-- OUR PROJECTS SECTION -->
        <section class="projects-section">
            <div class="projects-inner">
                <!-- LEFT SIDE: TITLE + TABS -->
                <aside class="projects-sidebar">
                    <div class="projects-title-row">
                        <span class="projects-diamond"></span>
                        <span class="projects-title">OUR PROJECTS</span>
                    </div>

                    <ul class="projects-tabs">
                        <!-- active tab -->
                        <li class="project-tab active" data-project="antriksh">
                            Antriksh
                        </li>
                        <li class="project-tab" data-project="crest">Crest</li>
                        <li class="project-tab" data-project="ultima">Ultima</li>
                        <li class="project-tab" data-project="evolution">
                            Evolution
                        </li>
                    </ul>
                </aside>

                <!-- RIGHT SIDE: GALLERY -->
                <div class="projects-gallery">
                    <div class="gallery-grid">
                        <!-- We keep 6 slots to match the layout:
                         1 big tall, 2 small, 1 big tall, 2 small -->
                        <div class="gallery-item">
                            <img src="" alt="Project image 1" />
                        </div>
                        <div class="gallery-item">
                            <img src="" alt="Project image 2" />
                        </div>
                        <div class="gallery-item">
                            <img src="" alt="Project image 3" />
                        </div>
                        <div class="gallery-item">
                            <img src="" alt="Project image 4" />
                        </div>
                        <div class="gallery-item">
                            <img src="" alt="Project image 5" />
                        </div>
                        <div class="gallery-item">
                            <img src="" alt="Project image 6" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

</main>

<!-- LIGHTBOX (We are keeping the lightbox HTML, but removing the trigger) -->
<div id="projLightbox" class="proj-lightbox" aria-hidden="true">
    <button class="lb-close" aria-label="Close">✕</button>
    <button class="lb-prev" aria-label="Previous">❮</button>
    <button class="lb-next" aria-label="Next">❯</button>
    <div class="lb-content">
        <img src="" alt="Project Full View">
    </div>
</div>

<!-- PAGE SPECIFIC JS -->
<script>
    const projectsData = {
        antriksh: [
            "assets/gal1.png",
            "assets/gal2.png",
            "assets/gal3.png",
            "assets/gal4.png",
            "assets/gal5.png",
            "assets/gal6.png"
        ],
        crest: [
            "assets/gal7.png",
            "assets/gal8.png",
            "assets/gal9.png",
            "assets/gal10.png",
            "assets/gal11.png",
            "assets/gal12.png"
        ],
        ultima: [
            "assets/gal13.png",
            "assets/gal14.png",
            "assets/gal15.png",
            "assets/gal16.png",
            "assets/gal17.png",
            "assets/gal18.png"
        ],
        evolution: [
            "assets/gal19.png",
            "assets/gal20.png",
            "assets/gal21.png",
            "assets/gal22.png",
            "assets/gal23.png",
            "assets/gal24.png"
        ]
    };

    document.addEventListener("DOMContentLoaded", () => {
        const tabs = document.querySelectorAll(".project-tab");
        const galleryItems = document.querySelectorAll(".gallery-item img");

        // helper: load images for a given project
        function loadProject(projectKey) {
            const images = projectsData[projectKey];

            if (!images) return;

            galleryItems.forEach((imgEl, index) => {
                const parent = imgEl.parentElement;

                if (images[index]) {
                    parent.style.display = "block";

                    // Animation restart
                    parent.classList.remove("show");
                    setTimeout(() => {
                        imgEl.src = images[index];
                        parent.classList.add("show");
                    }, 20);
                } else {
                    parent.style.display = "none";
                }
            });

        }

        // initial load (Antriksh)
        loadProject("antriksh");

        // click handlers
        tabs.forEach((tab) => {
            tab.addEventListener("click", () => {
                // active class on tab
                tabs.forEach((t) => t.classList.remove("active"));
                tab.classList.add("active");

                const projectKey = tab.getAttribute("data-project");
                loadProject(projectKey);
            });
        });
    });

</script>

<?php include 'footer.php'; ?>