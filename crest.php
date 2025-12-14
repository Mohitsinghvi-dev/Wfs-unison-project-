<?php
// antriksh.php
include 'header.php';
?>

<main class="project-page-main">

    <!-- 1. HERO SECTION -->
    <section class="project-hero" role="region" aria-label="Project Hero"
        style="background-image: url('assets/antriksh/antrikshbg-1.png');">
        <div class="overlay"></div>
        <div class="container hero-inner">
            <h1 style="font-size:3rem; font-weight: 700;">Unison Crest</h1>
            <p class="project-breadcrumb"
                style="color:rgb(255 255 255); font-size:0.9rem; font-size: 1.25rem ; margin-bottom:5px;"><a
                    href="index.php">Home</a></p>
        </div>
    </section>

    <!-- 2. UPPER INFO TABS: DESCRIPTION & AMENITIES -->
    <section class="project-info-tabs-section" style="margin: 40px 0;">
        <div class="container">


            <!-- Tab Navigation (Sits right below the breadcrumb) -->
            <div class="info-tabs-nav">
                <button class="info-tab-btn active" data-target="info-desc">Description</button>
                <button class="info-tab-btn" data-target="info-amenities">Amenities</button>
            </div>

            <!-- TAB 1: DESCRIPTION CONTENT (Now contains the main H2 title) -->
            <div id="info-desc" class="info-tab-content active">
                <h2 class="project-main-title" style="font-size:2.5rem; color:#2f4372; font-weight:700; margin-top:0;">
                    Unison Crest</h2>
                <h3 style="font-size: 1.25rem;line-height: 1.75rem;font-weight: 600;color: rgb(31 41 55);">Unison Crest
                    brings together the finest elements of luxury, comfort, and modern living.
                </h3>

                <p class="project-description">
                    Introducing Unison Crest, a haven of luxury and comfort nestled in the vibrant heart of Vesu. These
                    stunning 4 & 5 BHK apartments are thoughtfully designed to redefine your lifestyle with the perfect
                    balance of elegance, modernity, and convenience. With world-class amenities, expansive interiors,
                    and easy access to essential locations,Unison Crest ensures that every moment is filled with comfort
                    and joy. The meticulously designed architecture, high-end finishes, and serene green spaces foster
                    an atmosphere of tranquility and refinement. AtUnison Crest, experience an elevated living
                    experience with top-notch security and a home that truly reflects your dreams.
                </p>

                <ul class="key-features">
                    <li><strong>4600-5700 sq.ft</strong><span>Area</span></li>
                    <li><strong>25 +</strong><span>Amenities</span></li>
                    <li><strong>4 & 5 BHK</strong><span>Flats</span></li>
                </ul>

                <a href="assets/crest/Unison-Crest-Presentation_(1).pdf" download><button class="btn-br">Download
                        Brochure</button></a>
            </div>

            <!-- TAB 2: AMENITIES (Icons Grid) -->
            <div id="info-amenities" class="info-tab-content">
                <div class="amenities-grid-container">

                    <div class="amenity-card">
                        <img src="assets/antriksh/gazeboicon.png" alt="Gazebo" class="amenity-icon">
                        <span>Gazebo</span>
                    </div>
                    <div class="amenity-card">
                        <img src="assets/antriksh/cycleicon.png" alt="Cycling" class="amenity-icon">
                        <span>Cycling Track</span>
                    </div>
                    <div class="amenity-card">
                        <img src="assets/antriksh/slideicon.png" alt="Play Area" class="amenity-icon">
                        <span>Children Play Area</span>
                    </div>
                    <div class="amenity-card">
                        <img src="assets/antriksh/dumbell.png" alt="Gym" class="amenity-icon">
                        <span>Gym & Fitness</span>
                    </div>
                    <div class="amenity-card">
                        <svg xmlns="http://www.w3.org/2000/svg" data-name="Layer 1"
                            viewBox="0 0 566.93 708.6624999999999" x="0px" y="0px" style="width: 64px;height: 64px;">
                            <title>larsonline icon</title>
                            <path
                                d="M224.51,375.7c-8.68,0-19.16-4.6-31.17-18.22-29.06-33-44-3-44.64-1.72l-8-10.82c.21-.44,21.63-43.53,58.45-1.72C228,376,244.26,346,244.94,344.71l7.82,11.24C252.61,356.24,242.37,375.7,224.51,375.7Z">
                            </path>
                            <path
                                d="M328.66,375.7c-8.68,0-19.16-4.6-31.17-18.22-29.05-33-44-3-44.64-1.72l-8-10.82c.22-.44,21.64-43.52,58.45-1.72,28.87,32.76,45.14,2.79,45.81,1.49l7.82,11.24C356.75,356.24,346.52,375.7,328.66,375.7Z">
                            </path>
                            <path
                                d="M432.81,375.7c-8.68,0-19.16-4.6-31.17-18.22-29.06-33-44-3-44.64-1.72l-8-10.82c.21-.44,21.63-43.53,58.45-1.72,28.87,32.76,45.14,2.79,45.81,1.49l7.82,11.24C460.9,356.24,450.67,375.7,432.81,375.7Z">
                            </path>
                            <path
                                d="M224.51,416.27c-8.68,0-19.16-4.6-31.17-18.22-29.06-33-44-3-44.64-1.72l-8-10.82c.21-.44,21.63-43.53,58.45-1.72,28.87,32.77,45.14,2.79,45.81,1.49l7.82,11.24C252.61,396.81,242.37,416.27,224.51,416.27Z">
                            </path>
                            <path
                                d="M328.66,416.27c-8.68,0-19.16-4.6-31.17-18.22-29.05-33-44-3-44.64-1.72l-8-10.82c.22-.44,21.64-43.52,58.45-1.72,28.87,32.76,45.14,2.79,45.81,1.49l7.82,11.24C356.75,396.81,346.52,416.27,328.66,416.27Z">
                            </path>
                            <path
                                d="M432.81,416.27c-8.68,0-19.16-4.6-31.17-18.22-29.06-33-44-3-44.64-1.72l-8-10.82c.21-.44,21.63-43.53,58.45-1.72,28.87,32.76,45.14,2.79,45.81,1.49l7.82,11.24C460.9,396.81,450.67,416.27,432.81,416.27Z">
                            </path>
                            <path
                                d="M244,335.28h0c1.68-3.25,22.85-41.78,58.33-1.49,28.87,32.77,45.14,2.79,45.81,1.49h0c1.18-2.29,16.59-30.89,43-14.84l-64.48-79.66L204.19,339.91C229.27,362.33,243.32,336.48,244,335.28Z">
                            </path>
                            <circle cx="417.75" cy="239.88" r="56.61"
                                transform="translate(-57.88 316.25) rotate(-38.99)"></circle>
                            <rect x="293.56" y="106.93" width="32.83" height="136.49" rx="16.41" ry="16.41"
                                transform="translate(434.58 -158.36) rotate(81.01)"></rect>
                            <rect x="275.01" y="155.31" width="32.83" height="136.49" rx="16.41" ry="16.41"
                                transform="translate(658.6 213.98) rotate(141.01)"></rect>
                            <path
                                d="M140.8,385.28c-.68,1.3-16.95,31.27-45.82-1.49-.81-.92-1.61-1.76-2.41-2.6v20.44c10.6,10.81,19.94,14.64,27.79,14.64,17.86,0,28.1-19.46,28.25-19.76Z">
                            </path>
                            <path
                                d="M140.8,344.71C140.12,346,123.85,376,95,343.22c-.81-.92-1.61-1.76-2.41-2.6v20.44c10.6,10.81,19.94,14.65,27.79,14.65,17.86,0,28.1-19.46,28.25-19.76Z">
                            </path>
                            <text x="0" y="581.93" fill="#000000" font-size="5px" font-weight="bold"
                                font-family="'Helvetica Neue', Helvetica, Arial-Unicode, Arial, Sans-serif">Created by
                                Lars Meiertoberens</text><text x="0" y="586.93" fill="#000000" font-size="5px"
                                font-weight="bold"
                                font-family="'Helvetica Neue', Helvetica, Arial-Unicode, Arial, Sans-serif">from the
                                Noun Project</text>
                        </svg> <span>Swimming Pool</span>
                    </div>

                    <div class="amenity-card">
                        <img src="assets/antriksh/yogaicon.png" alt="Yoga" class="amenity-icon">
                        <span>Yoga</span>
                    </div>
                    <div class="amenity-card">
                        <img src="assets/antriksh/caffeteriaicon.png" alt="Cafeteria" class="amenity-icon">
                        <span>Cafeteria</span>
                    </div>
                    <div class="amenity-card">
                        <img src="assets/antriksh/ampiicon.png" alt="Amphitheatre" class="amenity-icon">
                        <span>Amphitheatre</span>
                    </div>
                    <div class="amenity-card">
                        <img src="assets/antriksh/cameraicon.png" alt="Security" class="amenity-icon">
                        <span>24/7 Security</span>
                    </div>
                    <div class="amenity-card">
                        <img src="assets/antriksh/opendeck.png" alt="Open Deck Sitting" class="amenity-icon">
                        <span>Open Deck Sitting</span>
                    </div>

                    <div class="amenity-card hidden-amenity">
                        <img src="assets/antriksh/fountainicon.png" alt="Fountain" class="amenity-icon">
                        <span>Fountain</span>
                    </div>
                    <div class="amenity-card hidden-amenity">
                        <img src="assets/antriksh/bonfireicon.png" alt="Bonfire" class="amenity-icon">
                        <span>Bonfire</span>
                    </div>
                    <div class="amenity-card hidden-amenity">
                        <img src="assets/antriksh/togethericon.png" alt="GetTogether" class="amenity-icon">
                        <span>GetTogether</span>
                    </div>
                    <div class="amenity-card hidden-amenity">
                        <img src="assets/antriksh/indooricon.png" alt="Indoor Games" class="amenity-icon">
                        <span>Indoor Games</span>
                    </div>
                    <div class="amenity-card hidden-amenity">
                        <img src="assets/antriksh/libraryicon.png" alt="Library" class="amenity-icon">
                        <span>Library</span>
                    </div>

                    <div class="amenity-card hidden-amenity">
                        <img src="assets/antriksh/multisporticon.png" alt="MultiSportCourt" class="amenity-icon">
                        <span>MultiSportCourt</span>
                    </div>
                    <div class="amenity-card hidden-amenity">
                        <img src="assets/antriksh/skatingicon.png" alt="Skating" class="amenity-icon">
                        <span>Skating</span>
                    </div>
                    <div class="amenity-card hidden-amenity">
                        <img src="assets/antriksh/joggingicon.png" alt="Jogging Track" class="amenity-icon">
                        <span>Jogging Track</span>
                    </div>
                    <div class="amenity-card hidden-amenity">
                        <img src="assets/antriksh/sitouticon.png" alt="SitoutArea" class="amenity-icon">
                        <span>SitoutArea</span>
                    </div>
                    <div class="amenity-card hidden-amenity">
                        <img src="assets/antriksh/guestroomicon.png" alt="Guest Room" class="amenity-icon">
                        <span>Guest Room</span>
                    </div>

                    <div class="amenity-card hidden-amenity">
                        <img src="assets/antriksh/MultiPurpose Hall.png" alt="MultiPurpose Hall" class="amenity-icon">
                        <span>MultiPurpose Hall</span>
                    </div>
                    <div class="amenity-card hidden-amenity">
                        <svg xmlns:x="http://ns.adobe.com/Extensibility/1.0/"
                            xmlns:i="http://ns.adobe.com/AdobeIllustrator/10.0/"
                            xmlns:graph="http://ns.adobe.com/Graphs/1.0/" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px"
                            viewBox="0 0 100 125" style="enable-background:new 0 0 100 100;width: 64px;height: 89px;"
                            xml:space="preserve">
                            <switch>
                                <foreignObject requiredExtensions="http://ns.adobe.com/AdobeIllustrator/10.0/" x="0"
                                    y="0" width="" height="1"></foreignObject>
                                <g i:extraneous="self">
                                    <g>
                                        <path
                                            d="M49.1,26.9V36h-4.5c-0.5,0-0.9,0.4-0.9,0.9c0,0.5,0.4,0.9,0.9,0.9h4.5v7.4h1.7v-7.4h4.5c0.5,0,0.9-0.4,0.9-0.9     c0-0.5-0.4-0.9-0.9-0.9h-4.5v-9.2h4.3L50,18.2l-5.2,8.7H49.1z">
                                        </path>
                                        <path
                                            d="M62.5,31.5c-0.4,0-0.8,0.3-0.9,0.7l-1.2,6.9c-0.1,0.8-0.9,1.4-1.7,1.4h-3.6c-0.6,0-1.1,0.5-1.1,1.1v3.4c0,0,0,0,0,0h9.3     l0-12.5C63.2,32,63,31.6,62.5,31.5z">
                                        </path>
                                        <path
                                            d="M41.4,40.6c-0.8,0-1.6-0.6-1.7-1.4l-1.2-6.9c-0.1-0.4-0.5-0.8-0.9-0.7c-0.5,0.1-0.8,0.4-0.8,1l0,12.5H46c0,0,0,0,0,0     v-3.4c0-0.6-0.5-1.1-1.1-1.1H41.4z">
                                        </path>
                                        <path
                                            d="M36.6,26.9h6.5l4.7-7.9l-11.5,6.6c-0.3,0.2-0.4,0.5-0.3,0.8C36,26.6,36.2,26.9,36.6,26.9z">
                                        </path>
                                        <path
                                            d="M63.4,26.9c0.4,0,0.6-0.3,0.7-0.5c0.1-0.2,0-0.6-0.3-0.8L52.2,19l4.7,7.9H63.4z">
                                        </path>
                                        <path
                                            d="M96.5,77.7H86V65c0.8,0.4,1.7,0.7,2.7,0.6c1.2-0.1,2.3-0.9,3.1-1.9c1.2-1.6,1.2-3,0.8-4.2c1.6-1,2.7-2.8,2.7-4.9     c0-3.1-2.5-5.7-5.6-5.8c-0.8-2.2-2.9-3.7-5.4-3.7c-2.5,0-4.6,1.5-5.4,3.7c-3.1,0.1-5.6,2.6-5.6,5.8c0,2.1,1.1,3.8,2.7,4.9     c-0.4,1.2-0.5,2.6,0.8,4.2c0.8,1,1.9,1.7,3.1,1.9c1,0.1,1.9-0.1,2.7-0.6v12.7H68.1V48.3c0-0.8-0.7-1.5-1.5-1.5l-33.2,0     c-0.8,0-1.5,0.7-1.5,1.5v29.4H17.4V65c0.7,0.4,1.4,0.6,2.2,0.6c2.6,0,4.7-2.1,4.7-4.7c0-0.5-0.1-1-0.3-1.5c1.6-1,2.7-2.8,2.7-4.9     c0-3.1-2.5-5.7-5.6-5.8c-0.8-2.2-2.9-3.7-5.4-3.7c-2.5,0-4.6,1.5-5.4,3.7c-3.1,0.1-5.6,2.6-5.6,5.8c0,2.1,1.1,3.8,2.7,4.9     c-0.4,1.2-0.5,2.6,0.7,4.2c0.8,1,1.9,1.8,3.1,1.9c1,0.1,1.9-0.1,2.7-0.6v12.7H3.5c-0.5,0-1,0.4-1,1v2.2c0,0.5,0.4,1,1,1h93.1     c0.5,0,1-0.4,1-1v-2.2C97.5,78.2,97.1,77.7,96.5,77.7z M42.8,72.4c0,0.4-0.3,0.8-0.8,0.8h-2.9c-0.4,0-0.8-0.3-0.8-0.8v-5     c0-0.4,0.3-0.8,0.8-0.8h2.9c0.4,0,0.8,0.3,0.8,0.8V72.4z M42.8,60.3c0,0.4-0.3,0.8-0.8,0.8h-2.9c-0.4,0-0.8-0.3-0.8-0.8v-5     c0-0.4,0.3-0.8,0.8-0.8h2.9c0.4,0,0.8,0.3,0.8,0.8V60.3z M52.2,77.7h-4.5V67.4c0-0.4,0.3-0.7,0.7-0.7h3c0.4,0,0.7,0.3,0.7,0.7     V77.7z M52.2,60.3c0,0.4-0.3,0.8-0.8,0.8h-2.9c-0.4,0-0.8-0.3-0.8-0.8v-5c0-0.4,0.3-0.8,0.8-0.8h2.9c0.4,0,0.8,0.3,0.8,0.8V60.3z      M61.6,72.4c0,0.4-0.3,0.8-0.8,0.8h-2.9c-0.4,0-0.8-0.3-0.8-0.8v-5c0-0.4,0.3-0.8,0.8-0.8h2.9c0.4,0,0.8,0.3,0.8,0.8V72.4z      M61.6,60.3c0,0.4-0.3,0.8-0.8,0.8h-2.9c-0.4,0-0.8-0.3-0.8-0.8v-5c0-0.4,0.3-0.8,0.8-0.8h2.9c0.4,0,0.8,0.3,0.8,0.8V60.3z">
                                        </path>
                                    </g>
                                </g>
                            </switch><text x="0" y="115" fill="#000000" font-size="5px" font-weight="bold"
                                font-family="'Helvetica Neue', Helvetica, Arial-Unicode, Arial, Sans-serif">Created by
                                Adrien Coquet</text><text x="0" y="120" fill="#000000" font-size="5px"
                                font-weight="bold"
                                font-family="'Helvetica Neue', Helvetica, Arial-Unicode, Arial, Sans-serif">from the
                                Noun Project</text>
                        </svg> <span>Terrace Garden</span>
                    </div>

                </div>

                <div class="amenity-btn-wrapper">
                    <button id="viewMoreAmenitiesBtn" class="view-more-btn"
                        style="background: #233666; color: #fff; padding: 10px 25px; border-radius: 4px; border: none; cursor: pointer; font-size: 1.1rem;">
                        View More
                    </button>
                </div>
            </div>

        </div>
    </section>

    <section class="luxury-grid">
        <div class="collage-grid">

            <div class="tile image-left">
                <img class="luximg" src="assets/crest/crestb1.png" alt="Luxury Balcony">
            </div>

            <div class="tile what-card">
                <h4>Unison Crest Living</h4>
                <p>Step into Unison Crest, where luxury meets functionality. Thoughtfully designed homes with
                    world-class amenities, modern interiors, and green spaces redefine upscale living. Discover a
                    seamless blend of style, comfort, and convenience.
                </p>
            </div>

            <div class="tile image-right">
                <img class="luximg" src="assets/crest/crestb2.png" alt="Green Landscape">
            </div>

            <div class="tile why-card">
                <h2>Premium Amenities
                </h2>
                <p>Unison Crest offers an array of top-tier facilities, including a fully-equipped gym, a serene yoga
                    space, landscaped gardens, and a vibrant play area. Every detail is curated to enhance your daily
                    living experience.
                </p>

            </div>

            <div class="tile image-bottom">
                <img class="luximg" src="assets/crest/crestb3.png" alt="Pool Area">
            </div>

            <div class="tile vision-card">
                <h2>Security & Lifestyle
                </h2>
                <p>Enjoy peace of mind with 24/7 surveillance, gated access, and advanced security features. Combined
                    with luxurious living, Unison Crest ensures a safe and comfortable home for you and your family.
                </p>
            </div>

        </div>
    </section>


    <!-- 3. VIDEO SECTION -->
    <section class="project-video" aria-label="Project Video" style="position: relative;">

        <button class="vid-arrow vid-prev">❮</button>

        <div class="video-slide active">
            <div class="video-thumbnail" style="background-image: url('assets/about3.png');">
                <button class="play-btn" aria-label="Play Video 1">▶</button>
            </div>
            <div class="inline-video-wrapper">
                <button class="close-inline-video">✕</button>
                <video controls>
                    <source src="assets/crest/crest1-CVwKUZZ2.mp4" type="video/mp4">
                </video>
            </div>
        </div>

        <div class="video-slide">
            <div class="video-thumbnail" style="background-image: url('assets/crest/crestb1.png');">
                <button class="play-btn" aria-label="Play Video 2">▶</button>
            </div>
            <div class="inline-video-wrapper">
                <button class="close-inline-video">✕</button>
                <video controls>
                    <source src="assets/crest/Crest2-BQvr3QLs.mp4" type="video/mp4">
                </video>
            </div>
        </div>

        <button class="vid-arrow vid-next">❯</button>

    </section>

    <div class="container">

        <!-- 4. GALLERY SECTION (Images & Floor Plans Tabs) -->
        <section class="project-gallery-section" style="margin: 40px 0;">
            <div class="container">

                <div class="gallery-tabs">
                    <button class="tab-btn active" data-target="view-images">Images</button>
                    <button class="tab-btn" data-target="view-floorplan">Floor Plan</button>
                </div>

                <!-- TAB 1: IMAGES (Collage) -->
                <div id="view-images" class="tab-content active">
                    <!-- Collage Row 1 (Standard) -->
                    <div class="amenities-collage-grid">
                        <div class="collage-left-column">
                            <!-- Removed border-radius from inline style -->
                            <figure class="collage-item"
                                style="background-image: url('assets/crest/crestclg1.png'); border-radius: 0;">
                            </figure>
                            <figure class="collage-item"
                                style="background-image: url('assets/crest/crestclg2.png'); border-radius: 0;">
                            </figure>
                            <figure class="collage-item"
                                style="background-image: url('assets/crest/crestclg3.png'); border-radius: 0;">
                            </figure>
                            <figure class="collage-item"
                                style="background-image: url('assets/crest/crestclg4.png'); border-radius: 0;">
                            </figure>
                        </div>
                        <div class="collage-right-column">
                            <figure class="collage-item tall-item"
                                style="background-image: url('assets/crest/crestclg5.png'); border-radius: 0;">
                            </figure>
                        </div>
                    </div>

                    <!-- Collage Row 2 (Mirrored) -->
                    <div class="amenities-collage-grid layout-right">
                        <div class="collage-left-column">
                            <figure class="collage-item"
                                style="background-image: url('assets/crest/crestclg6.png'); border-radius: 0;">
                            </figure>
                            <figure class="collage-item"
                                style="background-image: url('assets/crest/crestclg7.png'); border-radius: 0;">
                            </figure>
                            <figure class="collage-item"
                                style="background-image: url('assets/crest/crestclg8.png'); border-radius: 0;">
                            </figure>
                            <figure class="collage-item"
                                style="background-image: url('assets/crest/crestclg9.png'); border-radius: 0;">
                            </figure>
                        </div>
                        <div class="collage-right-column">
                            <figure class="collage-item tall-item"
                                style="background-image: url('assets/crest/crestclg10.png'); border-radius: 0;">
                            </figure>
                        </div>
                    </div>

                    <div class="left-side-grid">
                        <div class="grid-box collage-item">
                            <img src="assets/crest/crestclg11.png" alt="Building Left">
                        </div>
                        <div class="grid-box">
                            <img src="assets/crest/crestclg12.png" alt="Building Angle">
                        </div>
                        <div class="grid-box">
                            <img src="assets/crest/crestclg13.png" alt="Entrance">
                        </div>
                        <div class="grid-box">
                            <img src="assets/crest/crestclg14.png" alt="Garden">
                        </div>
                    </div>
                </div>

                <!-- TAB 2: FLOOR PLAN (Grid) -->
                <div id="view-floorplan" class="tab-content">
                    <div class="floorplan-grid">
                        <figure class="collage-item floorplan-item"
                            style="width: 434px;height: 707px; background-image: url('assets/crest/cfloor1.png'); border : 2px solid #2f4372;">
                        </figure>
                        <figure class="collage-item floorplan-item"
                            style="width: 434px;height: 707px;background-image: url('assets/crest/cfloor2.png'); border : 2px solid #2f4372;">
                        </figure>
                        <figure class="collage-item floorplan-item"
                            style="width: 434px;height: 707px;background-image: url('assets/crest/cfloor3.png'); border : 2px solid #2f4372;">
                        </figure>
                        <figure class="collage-item floorplan-item"
                            style="width: 434px;height: 707px;background-image: url('assets/crest/cfloor4.png'); border : 2px solid #2f4372;">
                        </figure>
                        <figure class="collage-item floorplan-item"
                            style="width: 434px;height: 707px;background-image: url('assets/crest/cfloor5.png'); border : 2px solid #2f4372;">
                        </figure>
                    </div>
                </div>

            </div>
        </section>

        <!-- 5. RELATED PROJECTS CAROUSEL -->
        <section class="related-projects" aria-labelledby="related-title">
            <div class="related-header">
                <h2 id="related-title"><span class="diamond-bullet">♦</span> RELATED PROJECTS</h2>
                <div class="related-nav-arrows">
                    <button id="relPrevBtn" class="nav-arrow prev-btn">❮</button>
                    <button id="relNextBtn" class="nav-arrow next-btn">❯</button>
                </div>
            </div>

            <div class="projects-cards related-grid" id="relatedSlider">

                <!-- Card 1 -->
                <div class='project-card'>
                    <div class='card-image-wrapper'>
                        <div class='proj-status ongoing'>On Going</div>
                        <img src='assets/about2.png' alt='The Ultima' class='proj-img' style="border-radius:0;">
                        <div class="hover-overlay"><a href="ultima.php" class="know-more-btn">KNOW MORE</a></div>
                    </div>
                    <div class='card-content'>
                        <div class='proj-title'>The Ultima</div>
                        <div class='proj-location'>
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                class="text-xl" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                <g id="Location_On">
                                    <g>
                                        <path
                                            d="M12,21.933a1.715,1.715,0,0,1-1.384-.691L5.555,14.5a7.894,7.894,0,1,1,12.885-.009L13.385,21.24A1.717,1.717,0,0,1,12,21.933ZM11.992,3.066A6.81,6.81,0,0,0,7.414,4.815a6.891,6.891,0,0,0-1.05,9.1l5.051,6.727a.725.725,0,0,0,.584.292h0a.732.732,0,0,0,.586-.292l5.044-6.734A6.874,6.874,0,0,0,12.81,3.113,7.277,7.277,0,0,0,11.992,3.066Z">
                                        </path>
                                        <path
                                            d="M12,12.5A2.5,2.5,0,1,1,14.5,10,2.5,2.5,0,0,1,12,12.5Zm0-4A1.5,1.5,0,1,0,13.5,10,1.5,1.5,0,0,0,12,8.5Z">
                                        </path>
                                    </g>
                                </g>
                            </svg>
                            <a href="https://www.google.com/maps/search/?api=1&amp;query=The%20Ultima%2C%20VIP%20Road%2C%20opp.%20Shyam%20Palace%2C%20Vesu%2C%20Surat%2C%20Gujarat%20"
                                target="_blank" rel="noopener noreferrer" class=" hover:text-CustomBlue transition">The
                                Ultima, VIP Road, opp. Shyam Palace, Vesu, Surat, Gujarat </a>
                        </div>
                    </div>
                    <div class='card-footer'>

                        <div class='footer-item'>
                            <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24"
                                stroke-linecap="round" stroke-linejoin="round" class="text-2xl" height="1em" width="1em"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M7 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                <path d="M22 17v-3h-20"></path>
                                <path d="M2 8v9"></path>
                                <path d="M12 14h10v-2a3 3 0 0 0 -3 -3h-7v5z"></path>
                            </svg>
                            <span>
                                3 BHK</span>
                        </div>
                        <div class='footer-separator'></div>
                        <div class='footer-item'>
                            <img style="height: 24px; width: 24px;" src="home.svg" alt="">
                            <span>2100 sqft</span>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class='project-card'>
                    <div class='card-image-wrapper'>
                        <div class='proj-status ongoing'>On Going</div>
                        <img src='assets/about3.png' alt='Unison Crest' class='proj-img' style="border-radius:0;">
                        <div class="hover-overlay"><a href="crest.php" class="know-more-btn">KNOW MORE</a></div>
                    </div>
                    <div class='card-content'>
                        <div class='proj-title'>Unison Crest</div>
                        <div class='proj-location'>
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                class="text-xl" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                <g id="Location_On">
                                    <g>
                                        <path
                                            d="M12,21.933a1.715,1.715,0,0,1-1.384-.691L5.555,14.5a7.894,7.894,0,1,1,12.885-.009L13.385,21.24A1.717,1.717,0,0,1,12,21.933ZM11.992,3.066A6.81,6.81,0,0,0,7.414,4.815a6.891,6.891,0,0,0-1.05,9.1l5.051,6.727a.725.725,0,0,0,.584.292h0a.732.732,0,0,0,.586-.292l5.044-6.734A6.874,6.874,0,0,0,12.81,3.113,7.277,7.277,0,0,0,11.992,3.066Z">
                                        </path>
                                        <path
                                            d="M12,12.5A2.5,2.5,0,1,1,14.5,10,2.5,2.5,0,0,1,12,12.5Zm0-4A1.5,1.5,0,1,0,13.5,10,1.5,1.5,0,0,0,12,8.5Z">
                                        </path>
                                    </g>
                                </g>
                            </svg>
                            <a href="https://www.google.com/maps/search/?api=1&amp;query=Unison%20Crest%2C%20Vesu%20Canal%20Rd%2C%20Vesu%2C%20Surat%2C%20Gujarat%20"
                                target="_blank" rel="noopener noreferrer"
                                class=" hover:text-CustomBlue transition">Unison Crest, Vesu Canal Rd, Vesu, Surat,
                                Gujarat </a>
                        </div>
                    </div>
                    <div class='card-footer'>

                        <div class='footer-item'>
                            <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24"
                                stroke-linecap="round" stroke-linejoin="round" class="text-2xl" height="1em" width="1em"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M7 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                <path d="M22 17v-3h-20"></path>
                                <path d="M2 8v9"></path>
                                <path d="M12 14h10v-2a3 3 0 0 0 -3 -3h-7v5z"></path>
                            </svg>
                            <span>
                                3 BHK</span>
                        </div>
                        <div class='footer-separator'></div>
                        <div class='footer-item'>
                            <img style="height: 24px; width: 24px;" src="home.svg" alt="">
                            <span>2100 sqft</span>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class='project-card'>
                    <div class='card-image-wrapper'>
                        <div class='proj-status completed'>Completed</div>
                        <img src='assets/about4.png' alt='The Evolution' class='proj-img' style="border-radius:0;">
                        <div class="hover-overlay"><a href="evolution.php" class="know-more-btn">KNOW MORE</a></div>
                    </div>
                    <div class='card-content'>
                        <div class='proj-title'>Antriksh</div>
                        <div class='proj-location'>
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                class="text-xl" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                <g id="Location_On">
                                    <g>
                                        <path
                                            d="M12,21.933a1.715,1.715,0,0,1-1.384-.691L5.555,14.5a7.894,7.894,0,1,1,12.885-.009L13.385,21.24A1.717,1.717,0,0,1,12,21.933ZM11.992,3.066A6.81,6.81,0,0,0,7.414,4.815a6.891,6.891,0,0,0-1.05,9.1l5.051,6.727a.725.725,0,0,0,.584.292h0a.732.732,0,0,0,.586-.292l5.044-6.734A6.874,6.874,0,0,0,12.81,3.113,7.277,7.277,0,0,0,11.992,3.066Z">
                                        </path>
                                        <path
                                            d="M12,12.5A2.5,2.5,0,1,1,14.5,10,2.5,2.5,0,0,1,12,12.5Zm0-4A1.5,1.5,0,1,0,13.5,10,1.5,1.5,0,0,0,12,8.5Z">
                                        </path>
                                    </g>
                                </g>
                            </svg>
                            <a href="https://maps.app.goo.gl/id67QoLRFeLF8gNU7" target="_blank"
                                rel="noopener noreferrer" class=" hover:text-CustomBlue transition">The Antriksh, VIP
                                Road, Vesu, Surat, Gujarat </a>
                        </div>
                    </div>
                    <div class='card-footer'>

                        <div class='footer-item'>
                            <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24"
                                stroke-linecap="round" stroke-linejoin="round" class="text-2xl" height="1em" width="1em"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M7 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                <path d="M22 17v-3h-20"></path>
                                <path d="M2 8v9"></path>
                                <path d="M12 14h10v-2a3 3 0 0 0 -3 -3h-7v5z"></path>
                            </svg>
                            <span>
                                3 BHK</span>
                        </div>
                        <div class='footer-separator'></div>
                        <div class='footer-item'>
                            <img style="height: 24px; width: 24px;" src="home.svg" alt="">
                            <span>2100 sqft</span>
                        </div>
                    </div>
                </div>
                <!-- Card 4 -->


                <div class='project-card'>
                    <div class='card-image-wrapper'>
                        <div class='proj-status completed'>Completed</div>
                        <img src='assets/about4.png' alt='The Evolution' class='proj-img' style="border-radius:0;">
                        <div class="hover-overlay"><a href="evolution.php" class="know-more-btn">KNOW MORE</a></div>
                    </div>
                    <div class='card-content'>
                        <div class='proj-title'>The Evolution</div>
                        <div class='proj-location'>
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                class="text-xl" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                <g id="Location_On">
                                    <g>
                                        <path
                                            d="M12,21.933a1.715,1.715,0,0,1-1.384-.691L5.555,14.5a7.894,7.894,0,1,1,12.885-.009L13.385,21.24A1.717,1.717,0,0,1,12,21.933ZM11.992,3.066A6.81,6.81,0,0,0,7.414,4.815a6.891,6.891,0,0,0-1.05,9.1l5.051,6.727a.725.725,0,0,0,.584.292h0a.732.732,0,0,0,.586-.292l5.044-6.734A6.874,6.874,0,0,0,12.81,3.113,7.277,7.277,0,0,0,11.992,3.066Z">
                                        </path>
                                        <path
                                            d="M12,12.5A2.5,2.5,0,1,1,14.5,10,2.5,2.5,0,0,1,12,12.5Zm0-4A1.5,1.5,0,1,0,13.5,10,1.5,1.5,0,0,0,12,8.5Z">
                                        </path>
                                    </g>
                                </g>
                            </svg>
                            <a href="https://www.google.com/maps/search/?api=1&amp;query=The%20Evolution%2C%20VIP%20Road%2C%20Vesu%2C%20Surat%2C%20Gujarat%20"
                                target="_blank" rel="noopener noreferrer" class=" hover:text-CustomBlue transition">The
                                Evolution, VIP Road, Vesu, Surat, Gujarat </a>
                        </div>
                    </div>
                    <div class='card-footer'>

                        <div class='footer-item'>
                            <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24"
                                stroke-linecap="round" stroke-linejoin="round" class="text-2xl" height="1em" width="1em"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M7 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                <path d="M22 17v-3h-20"></path>
                                <path d="M2 8v9"></path>
                                <path d="M12 14h10v-2a3 3 0 0 0 -3 -3h-7v5z"></path>
                            </svg>
                            <span>
                                3 BHK</span>
                        </div>
                        <div class='footer-separator'></div>
                        <div class='footer-item'>
                            <img style="height: 24px; width: 24px;" src="home.svg" alt="">
                            <span>2100 sqft</span>
                        </div>
                    </div>
                </div>




            </div>

            <!-- Mobile Pagination Dots -->
            <div class="related-pagination" id="relatedDots"></div>
        </section>

    </div>
</main>


<!-- IMAGE LIGHTBOX -->
<div id="amenitiesLightbox" class="proj-lightbox" aria-hidden="true">
    <button class="lb-close" aria-label="Close">✕</button>
    <button class="lb-prev" aria-label="Previous">❮</button>
    <button class="lb-next" aria-label="Next">❯</button>
    <div class="lb-content">
        <img id="lightboxImage" src="" alt="Amenity Full View">
    </div>
</div>

<!-- PAGE SPECIFIC SCRIPTS -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // --- 1. UPPER INFO TABS (Desc/Amenities) ---
        const infoTabs = document.querySelectorAll('.info-tab-btn');
        const infoContents = document.querySelectorAll('.info-tab-content');

        // Initial state setup to hide non-active content
        infoContents.forEach(c => {
            if (!c.classList.contains('active')) {
                c.style.display = 'none';
            }
        });

        if (infoTabs) {
            infoTabs.forEach(btn => {
                btn.addEventListener('click', () => {
                    infoTabs.forEach(b => b.classList.remove('active'));
                    infoContents.forEach(c => c.classList.remove('active'));
                    btn.classList.add('active');
                    const target = document.getElementById(btn.getAttribute('data-target'));

                    // Toggle visibility of all content divs manually
                    infoContents.forEach(c => c.style.display = 'none');

                    if (target) {
                        target.classList.add('active');
                        target.style.display = 'block'; // Show target content
                    }
                });
            });
        }

        // --- 2. VIEW MORE AMENITIES ---
        const viewMoreBtn = document.getElementById('viewMoreAmenitiesBtn');
        const hiddenAmenities = document.querySelectorAll('.hidden-amenity');
        let isExpanded = false;

        if (viewMoreBtn) {
            viewMoreBtn.addEventListener('click', () => {
                if (!isExpanded) {
                    hiddenAmenities.forEach(item => item.style.display = 'flex');
                    viewMoreBtn.textContent = "View Less";
                    isExpanded = true;
                } else {
                    hiddenAmenities.forEach(item => item.style.display = 'none');
                    viewMoreBtn.textContent = "View More";
                    isExpanded = false;
                }
            });
        }

        // 3. GALLERY TABS (Images vs Floor Plan)
        const galTabs = document.querySelectorAll('.tab-btn');
        const galContents = document.querySelectorAll('.tab-content');

        if (galTabs) {
            galTabs.forEach(btn => {
                btn.addEventListener('click', () => {
                    galTabs.forEach(b => b.classList.remove('active'));
                    galContents.forEach(c => c.classList.remove('active'));
                    btn.classList.add('active');
                    const target = document.getElementById(btn.getAttribute('data-target'));

                    // Hide all gallery content divs
                    galContents.forEach(c => c.style.display = 'none');

                    if (target) {
                        target.classList.add('active');
                        target.style.display = 'block'; // Show target gallery content
                        initLightbox(); // Re-init lightbox for new active tab
                    }
                });
            });
        }

        // --- 4. LIGHTBOX LOGIC (Dynamic Source) ---
        const lightbox = document.getElementById('amenitiesLightbox');
        const lightboxImg = document.getElementById('lightboxImage');
        const closeBtn = lightbox ? lightbox.querySelector('.lb-close') : null;
        const nextBtn = lightbox ? lightbox.querySelector('.lb-next') : null;
        const prevBtn = lightbox ? lightbox.querySelector('.lb-prev') : null;
        let currentIndex = 0;
        let imageUrls = [];

        function initLightbox() {
            const activeContent = document.querySelector('.tab-content.active');
            if (!activeContent) return;

            // Select BOTH old collage items AND new grid boxes
            const items = activeContent.querySelectorAll('.collage-item, .grid-box');
            imageUrls = [];

            items.forEach((item, index) => {
                let url = '';
                const imgTag = item.querySelector('img');

                // 1. CHECK: Is it a new Grid Image? (Has <img> tag)
                if (imgTag) {
                    url = imgTag.getAttribute('src');
                }
                // 2. CHECK: Is it an old Collage Image? (Has background-image)
                else {
                    const style = window.getComputedStyle(item);
                    if (style.backgroundImage && style.backgroundImage !== 'none') {
                        url = style.backgroundImage.slice(4, -1).replace(/["']/g, "");
                    }
                }

                // Only add if we actually found a URL
                if (url) {
                    imageUrls.push(url);

                    const newItem = item.cloneNode(true);
                    item.parentNode.replaceChild(newItem, item);

                    newItem.addEventListener('click', (e) => {
                        e.preventDefault(); // Prevents page jumping
                        currentIndex = index;
                        lightboxImg.src = imageUrls[currentIndex];

                        if (lightbox) {
                            lightbox.setAttribute('aria-hidden', 'false');
                            document.body.style.overflow = 'hidden';
                        }
                    });
                }
            });
        }
        initLightbox(); // Run on load

        if (lightbox) {
            closeBtn.addEventListener('click', () => {
                lightbox.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            });

            nextBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (imageUrls.length > 0) {
                    currentIndex = (currentIndex + 1) % imageUrls.length;
                    lightboxImg.src = imageUrls[currentIndex];
                }
            });

            prevBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (imageUrls.length > 0) {
                    currentIndex = (currentIndex - 1 + imageUrls.length) % imageUrls.length;
                    lightboxImg.src = imageUrls[currentIndex];
                }
            });

            lightbox.addEventListener('click', (e) => { if (e.target === lightbox) closeBtn.click(); });
        }

        // 5. VIDEO LIGHTBOX
        // 5. VIDEO SLIDER LOGIC (Robust Version)
        // We use a timeout to ensure HTML is fully ready
        setTimeout(() => {
            const videoSection = document.querySelector('.project-video');

            if (!videoSection) {
                console.error("❌ Error: Could not find .project-video section in HTML");
                return;
            }

            const slides = videoSection.querySelectorAll('.video-slide');
            const prevBtn = videoSection.querySelector('.vid-prev');
            const nextBtn = videoSection.querySelector('.vid-next');
            let currentSlide = 0;

            console.log(`✅ Video Slider Loaded: Found ${slides.length} slides.`);

            // --- FUNCTION TO SWITCH SLIDES ---
            function showSlide(index) {
                console.log("Switching to slide:", index);

                // Loop through all slides to hide them and stop videos
                slides.forEach(slide => {
                    slide.classList.remove('active');

                    // Stop any playing video in the hidden slides
                    const video = slide.querySelector('video');
                    const wrapper = slide.querySelector('.inline-video-wrapper');
                    const thumb = slide.querySelector('.video-thumbnail');

                    if (video) video.pause(); // Stop video
                    if (wrapper) wrapper.style.display = 'none'; // Hide player
                    if (thumb) thumb.style.display = 'flex'; // Show cover image
                });

                // Show the new slide
                slides[index].classList.add('active');
            }

            // --- ARROW BUTTON EVENTS ---
            if (prevBtn && nextBtn) {
                prevBtn.addEventListener('click', (e) => {
                    e.preventDefault(); // Stop page from jumping up
                    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                    showSlide(currentSlide);
                });

                nextBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    currentSlide = (currentSlide + 1) % slides.length;
                    showSlide(currentSlide);
                });
            } else {
                console.error("❌ Error: Previous/Next buttons not found inside .project-video");
            }

            // --- PLAY & CLOSE EVENTS (For Every Slide) ---
            slides.forEach((slide, idx) => {
                const playBtn = slide.querySelector('.play-btn');
                const closeBtn = slide.querySelector('.close-inline-video');
                const wrapper = slide.querySelector('.inline-video-wrapper');
                const thumbnail = slide.querySelector('.video-thumbnail');
                const video = slide.querySelector('video');

                // Play Button Logic
                if (playBtn) {
                    playBtn.addEventListener('click', () => {
                        console.log(`▶ Playing video on slide ${idx}`);
                        if (thumbnail) thumbnail.style.display = 'none';
                        if (wrapper) wrapper.style.display = 'block';
                        if (video) video.play();
                    });
                } else {
                    console.warn(`⚠️ Warning: No play button found for slide ${idx}`);
                }

                // Close Button Logic
                if (closeBtn) {
                    closeBtn.addEventListener('click', () => {
                        console.log(`⏹ Closing video on slide ${idx}`);
                        if (video) video.pause();
                        if (wrapper) wrapper.style.display = 'none';
                        if (thumbnail) thumbnail.style.display = 'flex';
                    });
                }
            });

        }, 100); // Small delay to ensure HTML is ready

        // 6. RELATED PROJECTS CAROUSEL
        const relSlider = document.getElementById('relatedSlider');
        const relPrev = document.getElementById('relPrevBtn');
        const relNext = document.getElementById('relNextBtn');

        if (relSlider && relPrev && relNext) {
            relNext.addEventListener('click', () => {
                const card = relSlider.querySelector('.project-card');
                const w = card.offsetWidth + 20;
                relSlider.scrollBy({ left: w, behavior: 'smooth' });
            });

            relPrev.addEventListener('click', () => {
                const card = relSlider.querySelector('.project-card');
                const w = card.offsetWidth + 20;
                relSlider.scrollBy({ left: -w, behavior: 'smooth' });
            });
        }
    });
</script>
<iframe
    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7442.227700681145!2d72.784584!3d21.147867!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be053d0fc83819d%3A0x200e697a09c0c25a!2sUnison%20Crest%20-%20Unison%20Developers!5e0!3m2!1sen!2sin!4v1765347404381!5m2!1sen!2sin"
    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
    referrerpolicy="no-referrer-when-downgrade"></iframe>
<?php include 'footer.php'; ?>