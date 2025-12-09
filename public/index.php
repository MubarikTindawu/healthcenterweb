<?php 
// Public home page
include 'public_header.php'; 
?>

<!-- Hero Section -->
<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-3 fw-bolder text-dark mb-3">Community-Focused Healthcare in Kpalbe</h1>
        <p class="lead text-muted mb-4">The Kpalbe Health Center is dedicated to providing accessible and high-quality medical services to everyone in the North East Gonja District.</p>
        <a href="appointments.php" class="btn btn-primary btn-lg shadow-lg me-3">
            <i class="bi bi-calendar-check me-2"></i>Book an Appointment Today
        </a>
        <a href="contact.php" class="btn btn-outline-secondary btn-lg">
            <i class="bi bi-geo-alt me-2"></i>Find Our Location
        </a>
    </div>
</div>

<!-- Mission Statement & Value Proposition -->
<section class="py-5">
    <h2 class="text-center fw-bold mb-5 text-dark">Why Choose Kpalbe Health Center?</h2>
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card p-4 h-100">
                <i class="bi bi-person-heart text-primary display-5 mb-3"></i>
                <h4 class="fw-bold">Compassionate Care</h4>
                <p class="text-muted">Our dedicated staff ensures every patient feels respected and cared for.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100">
                <i class="bi bi-shield-lock-fill text-success display-5 mb-3"></i>
                <h4 class="fw-bold">Accessible Services</h4>
                <p class="text-muted">We strive to remove barriers, making essential healthcare available locally.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100">
                <i class="bi bi-house-door-fill text-warning display-5 mb-3"></i>
                <h4 class="fw-bold">Community Focus</h4>
                <p class="text-muted">Rooted in Kpalbe, we understand the unique health needs of our district.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 text-center bg-white rounded-4 shadow-sm my-5">
    <h3 class="fw-bold text-dark">Need Immediate Assistance?</h3>
    <p class="lead text-muted mb-4">Visit us during operating hours or contact us directly.</p>
    <a href="contact.php" class="btn btn-lg btn-primary shadow-sm">
        <i class="bi bi-phone me-2"></i>Get Contact Details
    </a>
</section>

<?php 
include 'public_footer.php'; 
?>