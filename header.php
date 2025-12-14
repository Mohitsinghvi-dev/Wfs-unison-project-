<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Unison Developer</title>

    <style>
        /* === DESKTOP ARROW ANIMATION === */

        /* Base style for the arrow icon */
        .dropdown-arrow {
            font-size: 0.7em;
            /* Adjust size relative to text */
            margin-left: 5px;
            transition: transform 0.3s ease;
            /* CRITICAL: Smooth transition for rotation */
            display: inline-block;
        }

        /* Desktop Animation: Rotate the arrow when hovering over the parent dropdown */
        .main-nav .dropdown:hover .dropdown-arrow {
            transform: rotate(180deg);
        }

        /* === MOBILE MENU STYLING (For Arrow Animation) === */

        /* Base style for the mobile submenu arrow */
        .mobile-menu-links .dropdown-trigger {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            padding: 10px 8px;
        }

        /* Mobile Animation: Rotate the arrow when the submenu is open (JS adds the 'open' class) */
        .mobile-menu-links .dropdown-trigger.open .dropdown-arrow {
            transform: rotate(180deg);
        }

        /* Necessary CSS to allow mobile submenu height transition */
        .mobile-submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
            padding-left: 20px;
            /* Indent mobile submenu items */
        }

        /* Ensure mobile submenu items look correct when revealed */
        .mobile-submenu li a {
            display: block;
            padding: 5px 0;
            font-size: 0.9em;
        }

        /* Ensure .mobile-menu-links looks like a list */
        .mobile-menu-links {
            list-style: none;
            padding: 0;
        }
    </style>
</head>

<body>

    <header class="main-header">
        <div class="header-left">
            <a href="index.php">
                <img src="assets/unisonlogo.png" alt="UNISON DEVELOPER" class="header-logo"></a>
        </div>

        <nav class="main-nav">
            <a href="aboutus.php">ABOUT US</a>
            <div class="dropdown">
                <a href="#">PROJECTS <i class="fas fa-chevron-down dropdown-arrow"></i></a>
                <div class="dropdown-content">
                    <a href="antriksh.php">Antriksh</a>
                    <a href="ultima.php">The Ultima</a>
                    <a href="crest.php">Unison Crest</a>
                    <a href="evolution.php">The Evolution </a>
                </div>
            </div>
            <a href="blog.php">BLOG</a>
            <a href="contact.php">CONTACT</a>
        </nav>

        <div class="header-right">
            <a href="contact.php" class="inquiry-btn">Inquiry Now →</a>

            <button class="hamburger-btn">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <div class="mobile-menu-overlay">
        <div class="mobile-menu-container">
            <div class="mobile-menu-header">
                <img src="assets/unisonlogo.png" alt="Unison" class="mobile-logo">
                <button class="close-menu-btn">&times;</button>
            </div>

            <ul class="mobile-menu-links">
                <li><a href="aboutus.php">ABOUT</a></li>

                <li>
                    <div class="dropdown-trigger">
                        PROJECTS <i class="fas fa-chevron-down dropdown-arrow"></i>            
                    </div>
                    <ul class="mobile-submenu">
                        <li><a href="antriksh.php">Antriksh</a></li>
                        <li><a href="ultima.php">The Ultima</a></li>
                        <li><a href="crest.php">Unison Crest</a></li>
                        <li><a href="evolution.php">The Evolution</a></li>
                    </ul>
                </li>

                <li><a href="blog.php">BLOG</a></li>
                <li><a href="contact.php">CONTACT</a></li>
            </ul>

            <div class="mobile-inquiry-wrapper">
                <a href="contact.php" class="inquiry-btn mobile-btn">Inquiry Now</a>
            </div>
        </div>
    </div>

    <script src="index.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dropdownTriggers = document.querySelectorAll('.mobile-menu-links .dropdown-trigger');

            dropdownTriggers.forEach(trigger => {
                trigger.addEventListener('click', function () {
                    // 1. Toggle the 'open' class for the arrow rotation animation
                    this.classList.toggle('open');

                    // 2. Toggle the visibility of the mobile submenu
                    const submenu = this.closest('li').querySelector('.mobile-submenu');
                    if (submenu) {
                        if (submenu.style.maxHeight) {
                            submenu.style.maxHeight = null;
                        } else {
                            // Set max-height to scrollHeight for smooth opening effect
                            submenu.style.maxHeight = submenu.scrollHeight + "px";
                        }
                    }
                });
            });
        });
    </script>