<?php 
// Public services page
include 'public_header.php'; 
?>

<div class="text-center mb-5">
    <h1 class="display-4 fw-bold text-dark">Our Comprehensive Services</h1>
    <p class="lead text-muted">Providing essential healthcare programs customized for our community's well-being.</p>
</div>

<!-- Main Services Section -->
<section class="py-4">
    <div class="row g-5">
        
        <!-- Primary Care -->
        <div class="col-lg-6">
            <div class="card h-100 p-4">
                <div class="d-flex align-items-start">
                    <i class="bi bi-person-fill-gear text-primary display-4 me-4"></i>
                    <div>
                        <h3 class="fw-bold text-dark">General Outpatient & Primary Care</h3>
                        <p class="text-muted">Diagnosis and treatment for common illnesses, chronic disease management (e.g., hypertension, diabetes), and routine health checks.</p>
                        <ul class="list-unstyled text-muted small">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Routine consultations</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Vaccinations and preventative shots</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Minor injury and wound management</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Maternal & Child Health -->
        <div class="col-lg-6">
            <div class="card h-100 p-4">
                <div class="d-flex align-items-start">
                    <i class="bi bi-mother-fill text-danger display-4 me-4"></i>
                    <div>
                        <h3 class="fw-bold text-dark">Maternal and Child Health (MCH)</h3>
                        <p class="text-muted">Dedicated care for expectant mothers, safe delivery services, and postnatal support for both mother and baby.</p>
                        <ul class="list-unstyled text-muted small">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Antenatal and Postnatal care</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Family planning and advice</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Child welfare and growth monitoring</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Lab and Diagnostics -->
        <div class="col-lg-6">
            <div class="card h-100 p-4">
                <div class="d-flex align-items-start">
                    <i class="bi bi-microscope-fill text-warning display-4 me-4"></i>
                    <div>
                        <h3 class="fw-bold text-dark">Laboratory and Diagnostic Services</h3>
                        <p class="text-muted">Essential laboratory tests to aid in fast and accurate diagnosis of conditions such as malaria, typhoid, and basic blood counts.</p>
                        <ul class="list-unstyled text-muted small">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Malaria testing and treatment</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Basic blood and urine analysis</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>HIV/AIDS testing and counseling</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Community Health -->
        <div class="col-lg-6">
            <div class="card h-100 p-4">
                <div class="d-flex align-items-start">
                    <i class="bi bi-megaphone-fill text-info display-4 me-4"></i>
                    <div>
                        <h3 class="fw-bold text-dark">Health Education and Outreach</h3>
                        <p class="text-muted">Programs focused on preventative health, hygiene promotion, and disease control within the wider Kpalbe community.</p>
                        <ul class="list-unstyled text-muted small">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Hygiene and sanitation education</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Disease prevention campaigns</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Family and community counseling</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="text-center mt-5">
    <p class="lead text-muted">To book a specific service, please use our online <a href="appointments.php" class="text-primary text-decoration-none fw-bold">Appointment Form</a>.</p>
</div>

<?php 
include 'public_footer.php'; 
?>