<?php 
// Public contact page with map
include 'public_header.php'; 

// Check for success or error messages from submit_contact.php
$status_message = '';
$status_type = '';

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'success') {
        $status_message = "Thank you for your message! We have received your inquiry and will respond to you shortly.";
        $status_type = 'success';
    } elseif ($_GET['status'] === 'error') {
        $status_message = "There was an error sending your message. Please try again or contact us directly by phone.";
        $status_type = 'danger';
    }
}
?>

<div class="text-center mb-5">
    <h1 class="display-4 fw-bold text-dark">Reach Out to Kpalbe Health Center</h1>
    <p class="lead text-muted">We are here to answer your questions and assist you with your healthcare needs.</p>
</div>

<!-- Contact Information and Form -->
<div class="row g-5">
    
    <!-- Contact Details Column -->
    <div class="col-lg-5">
        <div class="card p-4 h-100">
            <h3 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle me-2"></i>Contact Information</h3>
            <p class="text-muted">For urgent matters, please call us directly. For general inquiries, use the form or email below.</p>
            
            <ul class="list-unstyled fs-5 mt-3">
                <li class="mb-3">
                    <i class="bi bi-geo-alt-fill text-success me-3"></i>
                    <strong class="text-dark">Location:</strong> Kpalbe, North East Gonja District, Savannah Region
                </li>
                <li class="mb-3">
                    <i class="bi bi-envelope-fill text-success me-3"></i>
                    <strong class="text-dark">Email:</strong> <?php echo htmlspecialchars('yahayamubariktindawu092@gmail.com'); ?>
                </li>
                <li class="mb-3">
                    <i class="bi bi-telephone-fill text-success me-3"></i>
                    <strong class="text-dark">Phone:</strong> (555) 555-KHC1
                </li>
                <li class="mb-3">
                    <i class="bi bi-clock-fill text-success me-3"></i>
                    <strong class="text-dark">Hours:</strong> 8:00 AM - 5:00 PM (Monday - Friday)
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Contact Form Column -->
    <div class="col-lg-7">
        <div class="card p-4 h-100">
            <h3 class="fw-bold text-primary mb-3"><i class="bi bi-chat-dots-fill me-2"></i>Send Us a Message</h3>

            <?php if ($status_message): ?>
                <div class="alert alert-<?php echo $status_type; ?> fade show" role="alert">
                    <?php echo htmlspecialchars($status_message); ?>
                </div>
            <?php endif; ?>

            <form action="submit_contact.php" method="POST">
                <div class="mb-3">
                    <label for="name" class="form-label">Your Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Your Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="text" class="form-control" id="subject" name="subject" required>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    <i class="bi bi-send-fill me-2"></i>Send Message
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Map Section -->
<section class="mt-5">
    <h3 class="fw-bold text-center mb-4 text-dark"><i class="bi bi-map-fill me-2"></i>Find Us on the Map</h3>
    <p class="text-center text-muted">We are located in Kpalbe (Palbe) following the Tamale-Salaga road.</p>
    
    <!-- Embedded Google Map centered near Kpalbe, Ghana (Lat: 9.3888, Lon: 0.9167) -->
    <div class="map-container shadow-lg">
        <iframe src="https://maps.google.com/maps?q=Kpalbe,%20Ghana&t=&z=13&ie=UTF8&iwloc=&output=embed" allowfullscreen="" loading="lazy"></iframe>
    </div>
</section>

<?php 
include 'public_footer.php'; 
?>