<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* =========================================
   FOOTER NAVIGATION HOVER EFFECT (Progress Bar Underline)
   ========================================= */

        /* 1. Target the Links (Ensures they are ready for the pseudo-element) */
        .footer-col ul li a {
            /* Retained user's link styles */
            text-decoration: none;
            color: #1f3557;
            font-weight: 500;
            font-size: 1rem;

            /* CRITICAL FIXES FOR ANIMATION: */
            position: relative;
            display: inline-block;
            padding-bottom: 5px;
            /* Adds space between text and line */
            transition: color 0.3s;
        }

        /* 2. Create the Underline Bar (Starts Hidden) */
        .footer-col ul li a::after {
            content: '';
            position: absolute;
            width: 0;
            /* Starts hidden */
            height: 2px;
            bottom: 0;
            /* Positions line at the bottom of the padding */
            left: 0;
            background-color: #2F4372;
            transition: width 0.3s ease-out;
        }

        /* 3. Hover State: Make the text blue and expand the bar to 100% width */
        .footer-col ul li a:hover {
            color: #2F4372;
        }

        .footer-col ul li a:hover::after {
            width: 100%;
            /* Expands to full width on hover */
        }
    </style>
</head>

<body>

    <html>


    <footer class="new-footer">
        <div class="footer-container">

            <div class="footer-col brand-col">
                <!-- Make sure assets/logo.png exists -->
                <a href="index.php">
                    <img src="assets/unisonlogo.png" alt="Unison Developer" class="footer-logo">
                </a>
                <p class="footer-desc">
                    Experience the perfect blend of sophistication and serenity in our thoughtfully designed luxury
                    homes,
                    where elegance, comfort, and modern craftsmanship create an exceptional living experience.
                </p>
            </div>

            <!-- 2. Company Links -->
            <div class="footer-col">
                <h3>Company</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="aboutus.php">About Us</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <!-- 3. Projects Links -->
            <div class="footer-col">
                <h3>Projects</h3>
                <ul>
                    <li><a href="antriksh.php">Antriksh</a></li>
                    <li><a href="evolution.php">The Evolution</a></li>
                    <li><a href="ultima.php">The Ultima</a></li>
                    <li><a href="crest.php">Unison Crest</a></li>
                </ul>
            </div>

            <!-- 4. Contact Info -->
            <div class="footer-col">
                <h3>Contact</h3>

                <div class="contact-row">
                    <span>📍</span>
                    <span>Unison Crest - Unison Developer, Vesu, Surat, Gujarat</span>
                </div>

                <div class="contact-row">
                    <span>✉️</span>
                    <a href="mailto:info@unisondeveloper.com">info@unisondeveloper.com</a>
                </div>

                <div class="contact-row">
                    <span>📞</span>
                    <a href="tel:+919099933178">+91 9099933178</a>
                </div>

                <div class="social-icons">
                    <!-- FontAwesome classes used here, ensure FontAwesome is linked in header -->
                    <a href="https://wa.me/919099933178" class="social-btn" aria-label="WhatsApp"><i
                            class="fab fa-whatsapp"></i></a>
                    <a href="https://facebook.com" class="social-btn" aria-label="Facebook"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com" class="social-btn" aria-label="Instagram"><i
                            class="fab fa-instagram"></i></a>
                </div>
            </div>

        </div>

        <div class="copyright-bar">
            &copy; 2025 Unison Developer. All rights reserved.
        </div>
    </footer>




    </html>
</body>