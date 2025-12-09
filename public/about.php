<?php 
// Public about page
include 'public_header.php'; 

// --- Configuration for Carousel Slides ---
// Updated to use specific relative paths based on user input.
$carousel_data = [
    [
        'title' => 'Mr. Mubarik Tindawu Yahaya',
        'subtitle' => 'System Administrator / Director',
        'description' => 'Dedicated to providing high-quality leadership and system administration to the organization systems.',
        'image_url' => '../assets/images/sysadmin.jpg', // Using direc.jpeg for the director/sysadmin
        'active' => true,
        'color' => 'text-primary'
    ],
    [
        'title' => 'Maternal Health Nurses',
        'subtitle' => 'Compassionate Midwives and Pediatric Care',
        'description' => 'Our team ensures safe deliveries and comprehensive support for mothers and newborns.',
        'image_url' => '../assets/images/2.jpeg', // Placeholder - please update path if needed
        'active' => false,
        'color' => 'text-success'
    ],
    [
        'title' => 'Diagnostic Laboratory',
        'subtitle' => 'Precise Testing for Timely Treatment',
        'description' => 'Equipped to handle essential blood work, malaria, and other infectious disease screening.',
        'image_url' => '../assets/images/2.jpg', // Using 2.jpg for lab staff
        'active' => false,
        'color' => 'text-warning'
    ],
    [
        'title' => 'Pharmacy and Dispensary',
        'subtitle' => 'Access to Essential Medicines',
        'description' => 'Managed by certified pharmacists to ensure accurate dispensing and patient counseling.',
        'image_url' => '../assets/images/pharmacy_staff.jpeg', // Placeholder - please update path if needed
        'active' => false,
        'color' => 'text-info'
    ],
    [
        'title' => 'Community Outreach',
        'subtitle' => 'Bringing Health Education to Every Village',
        'description' => 'Our CHOs are the vital link between the clinic and the remote parts of the district.',
        'image_url' => '../assets/images/outreach_program.jpeg', // Placeholder - please update path if needed
        'active' => false,
        'color' => 'text-danger'
    ],
    [
        'title' => 'Immunization Clinics',
        'subtitle' => 'Protecting Our Future Generations',
        'description' => 'Regular clinics ensuring all children receive essential vaccines against preventable diseases.',
        'image_url' => '../assets/images/vacination_clinic.jpeg', // Placeholder - please update path if needed
        'active' => false,
        'color' => 'text-primary'
    ],
    [
        'title' => 'Administrative Support',
        'subtitle' => 'Ensuring Smooth Operations',
        'description' => 'The non-clinical staff who manage patient records, logistics, and appointments.',
        'image_url' => '../assets/images/admin_support.webp', // Placeholder - please update path if needed
        'active' => false,
        'color' => 'text-success'
    ],
    [
        'title' => 'A Welcoming Environment',
        'subtitle' => 'Clean and Comfortable Facilities',
        'description' => 'Providing a safe and respectful space for patients awaiting care.',
        'image_url' => '../assets/images/waiting_area.webp', // Placeholder - please update path if needed
        'active' => false,
        'color' => 'text-warning'
    ]
];
?>

<div class="text-center mb-5">
    <h1 class="display-4 fw-bold text-dark">Our Commitment to the Kpalbe Community</h1>
    <p class="lead text-muted">A dedicated center for health, hope, and healing in the Savannah Region.</p>
</div>

<!-- Core Mission -->
<section class="py-4 mb-5 bg-white p-5 rounded-4 shadow-sm">
    <div class="row align-items-center">
        <div class="col-md-7">
            <h3 class="fw-bold text-primary mb-3">Who We Are</h3>
            <p class="text-muted fs-5">The Kpalbe Health Center was established to serve the critical healthcare needs of the North East Gonja District. We understand the challenges faced by rural communities and strive to bridge the gap by offering consistent, quality medical care close to home.</p>
            <p class="text-muted">Our focus is on primary care, preventative medicine, and maternal and child health programs, ensuring that the next generation grows up healthy and strong. We are more than just a clinic—are a vital part of the Kpalbe community.</p>
        </div>
        <div class="col-md-5 text-center">
            <i class="bi bi-house-heart-fill display-1 text-success opacity-75"></i>
        </div>
    </div>
</section>

<!-- Our Team Carousel -->
<section class="py-5 bg-light rounded-4 shadow-lg mb-5">
    <div class="container">
        <h3 class="text-center fw-bold mb-5 text-dark">Meet Our Dedicated Team and Facilities</h3>
        
        <!-- START: Bootstrap Carousel Implementation -->
        <div id="teamCarousel" class="carousel slide carousel-fade" data-bs-interval="4000">
            
            <!-- Indicators -->
            <div class="carousel-indicators">
                <?php foreach ($carousel_data as $index => $slide): ?>
                    <button type="button" data-bs-target="#teamCarousel" data-bs-slide-to="<?= $index ?>" 
                        class="<?= $slide['active'] ? 'active' : '' ?>" aria-current="<?= $slide['active'] ? 'true' : 'false' ?>" aria-label="Slide <?= $index + 1 ?>"></button>
                <?php endforeach; ?>
            </div>

            <!-- Slides (Carousel Inner) -->
            <!-- Fixed height container for consistent layout -->
            <div class="carousel-inner rounded-3 shadow-xl" style="height: 450px; background-color: #333;">
                
                <?php foreach ($carousel_data as $index => $slide): 
                    // Fallback URL for image loading errors (using a placeholder)
                    $fallback_image = 'https://placehold.co/1200x450/94a3b8/ffffff?text=Image+Load+Failed+' . basename($slide['image_url']); 
                    // On error, try to load the fallback URL and log the failed path.
                    $onerror_attribute = "console.error('Image failed to load at: " . $slide['image_url'] . "'); this.onerror=null; this.src='{$fallback_image}'; this.style.opacity='1';";
                ?>

                <div class="carousel-item <?= $slide['active'] ? 'active' : '' ?>">
                    <!-- 
                        object-fit: contain ensures the ENTIRE image is visible within the 450px container.
                        The container itself is 450px high (set on carousel-inner).
                    -->
                    <img src="<?= $slide['image_url'] ?>" class="d-block w-100 mx-auto" alt="<?= $slide['title'] ?>" 
                         style="max-height: 450px; width: auto; object-fit: contain; filter: brightness(0.95);" 
                         onerror="<?= $onerror_attribute ?>">
                    
                    <!-- Caption uses a dark, semi-transparent background for better readability over any image -->
                    <div class="carousel-caption d-none d-md-block text-start p-4 rounded-3 bg-dark bg-opacity-75">
                        <h4 class="fw-bold <?= $slide['color'] ?>"><?= $slide['title'] ?></h4>
                        <p class="lead mb-1 text-white"><?= $slide['subtitle'] ?></p>
                        <p class="small text-light"><?= $slide['description'] ?></p>
                    </div>
                </div>

                <?php endforeach; ?>
                
            </div>

            <!-- Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#teamCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#teamCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            
        </div>
        <!-- END: Bootstrap Carousel Implementation -->

    </div>
</section>

<!-- FIX: Include Bootstrap JS Bundle to ensure the 'bootstrap' object exists and sliding works -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
    xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
    crossorigin="anonymous"></script>

<!-- Troubleshooting: Explicit JavaScript Initialization for Auto-Sliding -->
<script>
    // Wait for the entire document to be loaded before trying to initialize the carousel
    document.addEventListener('DOMContentLoaded', function () {
        var carouselElement = document.getElementById('teamCarousel');
        
        // Check if the carousel element exists and Bootstrap JS is loaded
        if (carouselElement && typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
            console.log('Success: Bootstrap Carousel initialized (4-second interval).');
            // Initialize the carousel and ensure it's set to cycle
            var carousel = new bootstrap.Carousel(carouselElement, {
                interval: 4000, 
                ride: 'carousel'
            });
            carousel.cycle();
        } else if (!carouselElement) {
             console.error('Failure: Carousel element with ID "teamCarousel" not found.');
        } else {
             console.error('Failure: Bootstrap JavaScript library (or the Carousel component) is still not loaded or available.');
        }
    });
</script>


<?php 
include 'public_footer.php'; 
?>