<?php
// contact.php
session_start();
include 'header.php'; // Includes the global header
include 'db.php';     // Required for database connection

// --- 1. Submission Handling Logic (Handled internally without redirect) ---
$status_message = '';
$show_modal = false; // Flag to trigger the success/error popup

if (isset($_POST['submit_contact'])) {
    // Sanitize inputs
    $name = $conn->real_escape_string($_POST['name'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $message = $conn->real_escape_string($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $status_message = 'Please fill all required fields.';
        $show_modal = 'error';
    } else {
        // Use prepared statement for security
        $stmt = $conn->prepare("INSERT INTO inquiries (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $status_message = 'Your message has been sent successfully! We will contact you shortly.';
            $show_modal = 'success';
        } else {
            // Log error detail and show user-friendly message
            error_log("Contact Form Error: " . $conn->error);
            $status_message = 'Oops! An unexpected error occurred. Please try again.';
            $show_modal = 'error';
        }
        $stmt->close();
    }
}
$conn->close(); // Close connection after processing
?>

<main class="page-main">

    <!-- 1. HERO SECTION (Matching Screenshot) -->
    <section class="project-hero" role="region" aria-label="Project Hero"
        style="background-image: url('assets/antriksh/antrikshbg-1.png');">
        <div class="overlay"></div>
        <div class="container hero-inner">
            <h1 style="font-size:3rem; font-weight: 700;">Contact</h1>
            <p class="project-breadcrumb"
                style="color:rgb(255 255 255); font-size:0.9rem; font-size: 1.25rem ; margin-bottom:5px;"><a
                    href="index.php">Home</a></p>
        </div>
    </section>

    <!-- 2. INFO CARDS SECTION (4 Dark Blue Blocks - EXACT MATCH) -->
    <section class="contact-info-cards" style="transform: translateY(-80px); margin-bottom: -40px; position: relative;">
        <div class="container">
            <!-- Grid Layout for Info Cards -->
            <div class="info-grid-wrapper">

                <!-- Card 1: Address -->
                <div class="info-card">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="55"
                        width="55" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M108,80a20,20,0,1,1,20,20A20,20,0,0,1,108,80ZM60,80a68,68,0,0,1,136,0c0,62.25-59.51,97-62.05,98.42a12,12,0,0,1-11.9,0C119.51,177,60,142.25,60,80Zm24,0c0,38.2,30.71,64.2,44,73.64C141.21,144.15,172,118,172,80a44,44,0,0,0-88,0Zm124.57,65.6a12,12,0,1,0-9.14,22.19C213.56,173.61,220,180.27,220,184c0,4-7.13,11.07-22.77,17.08-18.3,7-42.89,10.92-69.23,10.92s-50.93-3.88-69.23-10.92C43.12,195.07,36,188,36,184c0-3.73,6.44-10.39,20.57-16.21a12,12,0,1,0-9.14-22.19C31.27,152.25,12,164.31,12,184c0,34.14,58.36,52,116,52,29.22,0,56.86-4.44,77.85-12.52C220.1,218,244,205.59,244,184,244,164.31,224.73,152.25,208.57,145.6Z">
                        </path>
                    </svg>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin: 0 0 10px;">Address</h3>
                    <p style="font-size: 0.9rem; line-height: 1.4;">Unison Crest - Unison Developer, Vesu Canal Rd,
                        Surat, Gujarat 395007</p>
                </div>

                <!-- Card 2: Email -->
                <div class="info-card">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="55"
                        width="55" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0V0z"></path>
                        <path
                            d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6zm-2 0-8 5-8-5h16zm0 12H4V8l8 5 8-5v10z">
                        </path>
                    </svg>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin: 0 0 10px;">Email us</h3>
                    <a href="mailto:info@unisondeveloper.com"
                        style="font-size: 0.9rem; color: #fff; text-decoration: none;">info@unisondeveloper.com</a>
                </div>

                <!-- Card 3: Phone -->
                <div class="info-card">
                    <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"
                        stroke-linejoin="round" height="55" width="55" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M15.05 5A5 5 0 0 1 19 8.95M15.05 1A9 9 0 0 1 23 8.94m-1 7.98v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                        </path>
                    </svg>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin: 0 0 10px;">Phone</h3>
                    <a href="tel:+919099933178" style="font-size: 0.9rem; color: #fff; text-decoration: none;">+91
                        9099933178</a>
                </div>

                <!-- Card 4: Opening Hours -->
                <div class="info-card">
                    <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"
                        stroke-linejoin="round" height="55" width="55" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin: 0 0 10px;">Opening Hours</h3>
                    <p style="font-size: 0.9rem; line-height: 1.4;">Mon - Sat<br>9:00 AM - 7:30 PM</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. FORM & IMAGE SECTION -->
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

    <!-- Success/Error Modal (POPUP) -->
    <div id="statusModal" class="modal-overlay">
        <div id="modalContent" class="modal-content">
            <h4 id="modalTitle"></h4>
            <p id="modalMessage"></p>
            <button onclick="document.getElementById('statusModal').style.display='none'"
                class="modal-close-btn">Close</button>
        </div>
    </div>

</main>

<!-- CSS required for the Contact page layout (EXACT MATCH) -->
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
            min-height: 200px;
            height: 200px;
            flex-basis: 100%;
        }

        .input-field{
            width: 85%
        }
    }
</style>

<script>
    // JAVASCRIPT TO SHOW MODAL AFTER PHP PROCESSING
    document.addEventListener('DOMContentLoaded', function () {
        const showModal = "<?= $show_modal ?>";
        const statusMessage = "<?= $status_message ?>";
        const modal = document.getElementById('statusModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');

        if (showModal && modal) {
            if (showModal === 'success') {
                modalTitle.textContent = "Success!";
                modalTitle.style.color = '#10b981';
            } else {
                modalTitle.textContent = "Submission Failed";
                modalTitle.style.color = '#ef4444';
            }
            modalMessage.textContent = statusMessage;
            modal.style.display = 'flex';
        }
    });
</script>
<iframe
    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7442.227700681145!2d72.784584!3d21.147867!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be053d0fc83819d%3A0x200e697a09c0c25a!2sUnison%20Crest%20-%20Unison%20Developers!5e0!3m2!1sen!2sin!4v1765532322935!5m2!1sen!2sin"
    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
    referrerpolicy="no-referrer-when-downgrade"></iframe>
<?php include 'footer.php'; ?>