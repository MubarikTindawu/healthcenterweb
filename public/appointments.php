<?php
// appointments.php - Public facing appointment booking form
include 'public_header.php'; 

// Check for success or error messages from submit_appointment.php
$status_message = '';
$status_type = '';

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'success') {
        $status_message = "Your appointment request has been successfully submitted! The Kpalbe Health Center team will contact you soon to confirm the time and date.";
        $status_type = 'success';
    } elseif ($_GET['status'] === 'error') {
        $status_message = "There was an error processing your request. Please try again or call us directly at Kpalbe Health Center.";
        $status_type = 'danger';
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4 shadow-lg">
            <h2 class="fw-bold text-primary mb-4 text-center"><i class="bi bi-calendar-check me-2"></i>Book Your Visit</h2>
            <p class="text-muted text-center mb-4">Please fill out the form below to request a preferred date and time. Our Kpalbe team will contact you to finalize the booking.</p>

            <?php if ($status_message): ?>
                <div class="alert alert-<?php echo $status_type; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($status_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="submit_appointment.php" method="POST">
                
                <!-- Personal Information -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="full_name" class="form-label fw-bold">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-bold">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-bold">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="col-md-6">
                        <label for="service_needed" class="form-label fw-bold">Service Required</label>
                        <select class="form-select" id="service_needed" name="service_needed" required>
                            <option value="" disabled selected>Select a Service</option>
                            <option value="General Consultation">General Consultation</option>
                            <option value="Maternal & Child Health">Maternal & Child Health (MCH)</option>
                            <option value="Immunization">Immunization Services</option>
                            <option value="Wound Care">Wound Care/Dressing</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>

                <!-- Appointment Details -->
                <h4 class="mb-3 text-secondary">Preferred Time Slot</h4>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="preferred_date" class="form-label fw-bold">Preferred Date</label>
                        <input type="date" class="form-control" id="preferred_date" name="preferred_date" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="preferred_time" class="form-label fw-bold">Preferred Time</label>
                        <input type="time" class="form-control" id="preferred_time" name="preferred_time" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="message" class="form-label fw-bold">Additional Details (e.g., specific symptoms or required medication)</label>
                    <textarea class="form-control" id="message" name="message" rows="4" placeholder="Briefly describe the reason for your visit..."></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm">
                        <i class="bi bi-send-fill me-2"></i>Submit Request to Kpalbe Team
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
include 'public_footer.php'; 
?>