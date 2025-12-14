
// document.addEventListener('DOMContentLoaded', function () {

//     const slides = document.querySelectorAll('.crest-slide');
//     const prevBtn = document.getElementById('crestPrevBtn');
//     const nextBtn = document.getElementById('crestNextBtn');
//     let currentSlide = 0;

//     if (slides.length > 0 && prevBtn && nextBtn) {

//         // Helper: Stop video and reset UI when changing slides
//         function resetSlide(slide) {
//             slide.classList.remove('video-playing'); // Show thumbnail again
//             const video = slide.querySelector('video');
//             if (video) {
//                 video.pause();
//                 video.currentTime = 0; // Rewind
//             }
//         }

//         function showSlide(index) {
//             // 1. Stop current video before switching
//             resetSlide(slides[currentSlide]);
//             slides[currentSlide].classList.remove('active');

//             // 2. Calculate new index
//             if (index >= slides.length) index = 0;
//             if (index < 0) index = slides.length - 1;

//             // 3. Show new slide
//             slides[index].classList.add('active');
//             currentSlide = index;
//         }

//         // Arrow Events
//         nextBtn.addEventListener('click', () => showSlide(currentSlide + 1));
//         prevBtn.addEventListener('click', () => showSlide(currentSlide - 1));

//         // Play Button Logic (Inline)
//         slides.forEach(slide => {
//             const playBtn = slide.querySelector('.crest-play-btn');
//             const video = slide.querySelector('video');

//             playBtn.addEventListener('click', function () {
//                 // Load src only on click to save data
//                 if (!video.src) {
//                     video.src = slide.getAttribute('data-video-src');
//                 }

//                 // Hide thumbnail, show video
//                 slide.classList.add('video-playing');

//                 // Enable controls and play
//                 video.controls = true;
//                 video.play();
//             });
//         });
//     }
// });

// --- Slider (About Section) ---
const sliderImages = [
    "assets/about2.png",
    "assets/about3.png",
    "assets/about4.png"
];
let currentSlide = 0;

function showSlide(idx) {
    const imgEl = document.getElementById('about-slide-img');

    // 💡 Guiding Principle: Always check if the element exists before manipulating it.
    if (!imgEl) {
        console.error("Slider image element with ID 'about-slide-img' not found.");
        return;
    }

    // Looping logic (wraps around)
    if (idx < 0) idx = sliderImages.length - 1;
    if (idx >= sliderImages.length) idx = 0;

    currentSlide = idx;
    imgEl.src = sliderImages[currentSlide];
}

// These functions are called directly from the HTML 'onclick' attribute.
// If they were defined inside a function (like window.onload), the HTML wouldn't see them.
function showPrevSlide() {
    showSlide(currentSlide - 1);
}

function showNextSlide() {
    showSlide(currentSlide + 1);
}

// // 📌 Note: The functions below related to showProjects() and fade-in are assumed 
// // to be defined elsewhere in your file or are placeholders, but the structure 
// // of window.onload is preserved here for context.

// // --- Initialization Logic ---
// window.onload = function () {
//     const banner = document.querySelector('.banner');
//     if (banner) {
//         banner.style.opacity = 0;
//         setTimeout(() => {
//             banner.style.transition = "opacity 2s";
//             banner.style.opacity = 1;
//         }, 200);
//     }

//     // Ensure the slider initializes to the first image
//     showSlide(0);

//     // ❓ QUESTION: Where is showProjects(0) defined? 
//     // If showProjects(0) is not part of the initial code, it should be removed or defined.
//     // showProjects(0); 
// };
// // --- PROJECTS SLIDER/GALLERY (Home Page) ---
// let projectIndex = 0;

// function showProjects(start) {
//     const cardContainer = document.getElementById('projects-cards');
//     const cards = cardContainer ? cardContainer.children : [];
//     const visibleCards = 4;
//     for (let i = 0; i < cards.length; i++) {
//         cards[i].style.display = (i >= start && i < start + visibleCards) ? "flex" : "none";
//     }
// }

// function showPrevProject() {
//     projectIndex -= 4;
//     if (projectIndex < 0) projectIndex = 0;
//     showProjects(projectIndex);
// }

// function showNextProject() {
//     const cardContainer = document.getElementById('projects-cards');
//     const cards = cardContainer ? cardContainer.children : [];
//     projectIndex += 4;
//     if (projectIndex >= cards.length) projectIndex = Math.max(0, cards.length - 4);
//     showProjects(projectIndex);
// }


// // ========== ABOUT PAGE INTERACTIVE PROJECT GALLERY ==========

// // (function ready(fn) {
// //     if (document.readyState !== 'loading') fn();
// //     else document.addEventListener('DOMContentLoaded', fn);
// // })(function () {

// //     const PROJECT_IMAGES = {
// //         antriksh: [
// //             { src: 'ourproject/ourpro1.png' },
// //             { src: 'ourproject/ourpro2.png' },
// //             { src: 'ourproject/ourpro3.png' },
// //             { src: 'ourproject/ourpro4.png' },
// //             { src: 'ourproject/ourpro5.png' },
// //             { src: 'ourproject/ourpro6.png' }
// //         ],
// //         crest: [
// //             { src: 'crest/crest1.jpg' },
// //             { src: 'crest/crest2.jpg' },
// //             { src: 'crest/crest3.jpg' },
// //             { src: 'crest/crest4.jpg' },
// //             { src: 'crest/crest5.jpg' },
// //             { src: 'crest/crest6.jpg' }
// //         ],
// //         ultima: [
// //             { src: 'ultima/ultima1.png' },
// //             { src: 'ultima/ultima2.png' },
// //             { src: 'ultima/ultima3.png' },
// //             { src: 'ultima/ultima4.png' },
// //             { src: 'ultima/ultima5.png' },
// //             { src: 'ultima/ultima5.png' }
// //         ],
// //         evolution: [
// //             { src: 'evolution/evolution1.png' },
// //             { src: 'evolution/evolution2.png' },
// //             { src: 'evolution/evolution3.png' },
// //             { src: 'evolution/evolution4.png' },
// //             { src: 'evolution/evolution5.png' },
// //             { src: 'evolution/evolution6.png' }
// //         ]
// //     };

// //     const list = document.getElementById('projectList');
// //     const galleryContainer = document.getElementById('projectsGalleryContainer');
// //     if (!list || !galleryContainer) return;

// //     // Build 4 Vertical Columns with Pattern (Tall | Split | Tall | Split)
// //     function buildGalleryMarkup(images) {
// //         const wrapper = document.createElement('div');
// //         wrapper.className = 'gallery-columns-wrapper';

// //         const columns = [[], [], [], []];

// //         // Index Map: 0->Tall, 1->SplitTop, 2->SplitBot, 3->Tall, 4->SplitTop, 5->SplitBot
// //         const pattern = [0, 1, 1, 2, 3, 3];

// //         images.forEach((imgObj, idx) => {
// //             const patternIndex = idx % 6;
// //             const colIndex = pattern[patternIndex];

// //             const fig = document.createElement('figure');
// //             fig.className = 'proj-item';

// //             const imageEl = document.createElement('img');
// //             imageEl.src = imgObj.src;
// //             imageEl.alt = "";
// //             imageEl.loading = 'lazy';

// //             fig.addEventListener('click', () => openLightbox(images, idx));
// //             fig.appendChild(imageEl);

// //             columns[colIndex].push(fig);
// //         });

// //         columns.forEach((colItems) => {
// //             const colDiv = document.createElement('div');
// //             colDiv.className = 'gallery-col animate-in';

// //             colItems.forEach(item => colDiv.appendChild(item));
// //             wrapper.appendChild(colDiv);
// //         });

// //         return wrapper;
// //     }

// //     function renderGallery(projectKey) {
// //         const images = PROJECT_IMAGES[projectKey] || [];
// //         galleryContainer.innerHTML = '';
// //         const newGrid = buildGalleryMarkup(images);
// //         galleryContainer.appendChild(newGrid);
// //     }

// //     // Bind left side tabs
// //     const items = Array.from(list.querySelectorAll('li'));
// //     items.forEach(li => {
// //         li.addEventListener('click', () => {
// //             items.forEach(x => x.classList.remove('active'));
// //             li.classList.add('active');
// //             const key = (li.dataset.project || li.textContent || '').toLowerCase().trim();
// //             renderGallery(key);
// //         });
// //     });

// //     // Initial load
// //     (function initRender() {
// //         const active = list.querySelector('li.active') || list.querySelector('li[data-project]');
// //         const key = active ? (active.dataset.project || active.textContent).toLowerCase().trim() : Object.keys(PROJECT_IMAGES)[0];
// //         if (key && PROJECT_IMAGES[key]) {
// //             renderGallery(key);
// //         }
// //     })();

// /* ===========================
//    ABOUT PAGE LIGHTBOX
//    =========================== */
// const lb = document.getElementById('projLightbox');
// const lbImg = lb ? lb.querySelector('.lb-content img') : null;

// let currentGallery = [];
// let currentIndex = 0;

// function openLightbox(images, idx) {
//     if (!lb || !lbImg) return;
//     currentGallery = images;
//     currentIndex = idx;
//     lbImg.src = images[idx].src;
//     lbImg.alt = "";
//     lb.setAttribute('aria-hidden', 'false');
//     document.body.style.overflow = 'hidden';
// }

// function closeLightbox() {
//     if (!lb) return;
//     lb.setAttribute('aria-hidden', 'true');
//     document.body.style.overflow = '';
//     lbImg.src = '';
// }

// function showLightboxIndex(i) {
//     if (!lbImg) return;
//     if (i < 0) i = currentGallery.length - 1;
//     if (i >= currentGallery.length) i = 0;
//     currentIndex = i;
//     lbImg.src = currentGallery[i].src;
// }

// if (lb) {
//     lb.querySelector('.lb-close').addEventListener('click', closeLightbox);
//     lb.querySelector('.lb-prev').addEventListener('click', () => showLightboxIndex(currentIndex - 1));
//     lb.querySelector('.lb-next').addEventListener('click', () => showLightboxIndex(currentIndex + 1));
//     lb.addEventListener('click', (e) => { if (e.target === lb) closeLightbox(); });
//     document.addEventListener('keydown', (e) => {
//         if (lb.getAttribute('aria-hidden') === 'false') {
//             if (e.key === 'Escape') closeLightbox();
//             if (e.key === 'ArrowLeft') showLightboxIndex(currentIndex - 1);
//             if (e.key === 'ArrowRight') showLightboxIndex(currentIndex + 1);
//         }
//     });
// }
// });

// /* ===================================
//    MOBILE MENU & VIDEO LIGHTBOX
//    =================================== */
// document.addEventListener('DOMContentLoaded', function () {

    // --- HAMBURGER MENU ---
    const hamburger = document.querySelector('.hamburger-btn');
    const mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
    const closeMenuBtn = document.querySelector('.close-menu-btn');
    const dropdownTrigger = document.querySelector('.dropdown-trigger');
    const submenu = document.querySelector('.mobile-submenu');

    if (hamburger) {
        hamburger.addEventListener('click', function () {
            mobileMenuOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }

    if (closeMenuBtn) {
        closeMenuBtn.addEventListener('click', function () {
            mobileMenuOverlay.classList.remove('active');
            document.body.style.overflow = '';
        });
    }

    if (mobileMenuOverlay) {
        mobileMenuOverlay.addEventListener('click', function (e) {
            if (e.target === mobileMenuOverlay) {
                mobileMenuOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

    if (dropdownTrigger) {
        dropdownTrigger.addEventListener('click', function () {
            submenu.classList.toggle('open');
            const arrow = dropdownTrigger.querySelector('.arrow');
            if (submenu.classList.contains('open')) {
                arrow.style.transform = 'rotate(180deg)';
            } else {
                arrow.style.transform = 'rotate(0deg)';
            }
        });
    }

//     // --- PROJECT VIDEO LIGHTBOX ---
//     const playBtn = document.querySelector('.play-btn');
//     const videoLightbox = document.getElementById('videoLightbox');
//     const closeVideoBtn = document.querySelector('.close-video-btn');
//     const videoPlayer = document.getElementById('projectVideoPlayer');

//     if (playBtn) {
//         playBtn.addEventListener('click', function () {
//             if (videoLightbox && videoPlayer) {
//                 videoLightbox.classList.add('active');
//                 videoPlayer.play();
//                 document.body.style.overflow = 'hidden';
//             }
//         });
//     }

//     function closeVideo() {
//         if (videoLightbox && videoPlayer) {
//             videoLightbox.classList.remove('active');
//             videoPlayer.pause();
//             document.body.style.overflow = '';
//         }
//     }

//     if (closeVideoBtn) {
//         closeVideoBtn.addEventListener('click', closeVideo);
//     }

//     if (videoLightbox) {
//         videoLightbox.addEventListener('click', function (e) {
//             if (e.target === videoLightbox) {
//                 closeVideo();
//             }
//         });
//     }
// });


// /* ===============================================
//    NEW: PROJECT PAGE (TABS + DYNAMIC LIGHTBOX)
//    =============================================== */
// document.addEventListener('DOMContentLoaded', function () {

//     // 1. SETUP TABS & INITIALIZE LIGHTBOX
//     const tabBtns = document.querySelectorAll('.tab-btn');
//     const tabContents = document.querySelectorAll('.tab-content');

//     // Lightbox Elements
//     const lightbox = document.getElementById('amenitiesLightbox');
//     const lightboxImg = document.getElementById('lightboxImage');
//     const closeBtn = lightbox ? lightbox.querySelector('.lb-close') : null;
//     const nextBtn = lightbox ? lightbox.querySelector('.lb-next') : null;
//     const prevBtn = lightbox ? lightbox.querySelector('.lb-prev') : null;

//     let currentIndex = 0;
//     let imageUrls = [];

//     // Function to scan the ACTIVE tab and update the Lightbox image list
//     function initLightbox() {
//         // Find current visible tab content
//         const activeContent = document.querySelector('.tab-content.active');
//         if (!activeContent) return;

//         // Find all clickable images within that active content
//         // (This selects both normal collage items and floorplan items)
//         const currentItems = activeContent.querySelectorAll('.collage-item');

//         imageUrls = []; // Clear old list

//         currentItems.forEach((item, index) => {
//             // Extract URL from background-image style
//             let bgImage = item.style.backgroundImage.slice(4, -1).replace(/["']/g, "");
//             imageUrls.push(bgImage);

//             // Clone node to remove old event listeners (prevents duplicate clicks)
//             const newItem = item.cloneNode(true);
//             item.parentNode.replaceChild(newItem, item);

//             // Add New Click Event
//             newItem.addEventListener('click', function () {
//                 currentIndex = index;
//                 openLightbox(index);
//             });
//         });
//     }

//     // Tab Switching Logic
//     if (tabBtns.length > 0) {
//         tabBtns.forEach(btn => {
//             btn.addEventListener('click', () => {
//                 // Deactivate all
//                 tabBtns.forEach(b => b.classList.remove('active'));
//                 tabContents.forEach(c => c.classList.remove('active'));

//                 // Activate clicked
//                 btn.classList.add('active');
//                 const targetId = btn.getAttribute('data-target');
//                 const targetDiv = document.getElementById(targetId);
//                 if (targetDiv) targetDiv.classList.add('active');

//                 // Re-initialize lightbox for the new set of images
//                 initLightbox();
//             });
//         });

//         // Run once on load to bind the default active tab
//         initLightbox();
//     }

//     // --- Lightbox Control Functions ---
//     function openLightbox(index) {
//         if (!lightbox || !lightboxImg) return;
//         lightboxImg.src = imageUrls[index];
//         lightbox.setAttribute('aria-hidden', 'false');
//         lightbox.style.display = 'flex';
//         document.body.style.overflow = 'hidden';
//     }

//     function closeLightbox() {
//         if (!lightbox) return;
//         lightbox.setAttribute('aria-hidden', 'true');
//         lightbox.style.display = 'none';
//         document.body.style.overflow = '';
//     }

//     function showNext() {
//         if (imageUrls.length === 0) return;
//         currentIndex = (currentIndex + 1) % imageUrls.length;
//         lightboxImg.src = imageUrls[currentIndex];
//     }

//     function showPrev() {
//         if (imageUrls.length === 0) return;
//         currentIndex = (currentIndex - 1 + imageUrls.length) % imageUrls.length;
//         lightboxImg.src = imageUrls[currentIndex];
//     }

//     // Bind Lightbox Events (if lightbox exists)
//     if (lightbox) {
//         closeBtn.addEventListener('click', closeLightbox);

//         nextBtn.addEventListener('click', function (e) {
//             e.stopPropagation();
//             showNext();
//         });

//         prevBtn.addEventListener('click', function (e) {
//             e.stopPropagation();
//             showPrev();
//         });

//         lightbox.addEventListener('click', function (e) {
//             if (e.target === lightbox) closeLightbox();
//         });

//         document.addEventListener('keydown', function (e) {                     
//             if (lightbox.getAttribute('aria-hidden') === 'false') {
//                 if (e.key === 'Escape') closeLightbox();
//                 if (e.key === 'ArrowRight') showNext();
//                 if (e.key === 'ArrowLeft') showPrev();
//             }
//         });
//     }
// });
