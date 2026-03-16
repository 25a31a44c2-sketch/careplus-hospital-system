<?php
$pageTitle = 'Home';
include 'header.php';
?>

<!-- Hero Banner -->
<section class="hero">
    <div class="container text-center">
        <h1 class="display-4">Welcome to CarePlus Hospital</h1>
        <p class="lead">Compassionate care, advanced technology, and a healing environment.</p>
        <div class="emergency-badge mt-4">
            <i class="fas fa-phone-alt"></i> Emergency Helpline: 108
        </div>
    </div>
</section>

<!-- Quick Navigation Cards -->
<section class="container my-5">
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-center p-3">
                <i class="fas fa-user-md fa-3x text-primary"></i>
                <h5 class="mt-3">Find a Doctor</h5>
                <p>Search our specialists</p>
                <a href="doctors.php" class="btn btn-outline-primary btn-sm">Search</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <i class="fas fa-calendar-check fa-3x text-primary"></i>
                <h5 class="mt-3">Book Appointment</h5>
                <p>Schedule a visit</p>
                <a href="book-appointment.php" class="btn btn-outline-primary btn-sm">Book</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <i class="fas fa-ambulance fa-3x text-primary"></i>
                <h5 class="mt-3">Emergency</h5>
                <p>24/7 ambulance service</p>
                <a href="call-us.php" class="btn btn-outline-primary btn-sm">Call Now</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <i class="fas fa-procedures fa-3x text-primary"></i>
                <h5 class="mt-3">Patient Records</h5>
                <p>View health records</p>
                <a href="patient-records.php" class="btn btn-outline-primary btn-sm">View</a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Doctors Section -->
<section class="container my-5">
    <h2 class="text-center mb-4">Our Featured Doctors</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card doctor-card">
                <div class="card-body">
                    <h5 class="card-title">Dr. John Smith</h5>
                    <p class="card-text"><i class="fas fa-stethoscope"></i> Cardiology</p>
                    <p class="card-text"><i class="fas fa-briefcase"></i> 15 years exp.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card doctor-card">
                <div class="card-body">
                    <h5 class="card-title">Dr. Sarah Johnson</h5>
                    <p class="card-text"><i class="fas fa-stethoscope"></i> Neurology</p>
                    <p class="card-text"><i class="fas fa-briefcase"></i> 12 years exp.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card doctor-card">
                <div class="card-body">
                    <h5 class="card-title">Dr. Michael Brown</h5>
                    <p class="card-text"><i class="fas fa-stethoscope"></i> Orthopedics</p>
                    <p class="card-text"><i class="fas fa-briefcase"></i> 20 years exp.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mt-3">
        <a href="doctors.php" class="btn btn-primary">View All Doctors</a>
    </div>
</section>

<!-- Medical Services Preview -->
<section class="container my-5">
    <h2 class="text-center mb-4">Our Medical Services</h2>
    <div class="row">
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center p-3">
                <i class="fas fa-heartbeat service-icon"></i>
                <h6>Cardiology</h6>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center p-3">
                <i class="fas fa-brain service-icon"></i>
                <h6>Neurology</h6>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center p-3">
                <i class="fas fa-bone service-icon"></i>
                <h6>Orthopedics</h6>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center p-3">
                <i class="fas fa-child service-icon"></i>
                <h6>Pediatrics</h6>
            </div>
        </div>
    </div>
    <div class="text-center">
        <a href="services.php" class="btn btn-outline-primary">All Services</a>
    </div>
</section>

<!-- Book Appointment CTA -->
<section class="container my-5 text-center">
    <div class="p-5 bg-light rounded">
        <h3>Ready to book an appointment?</h3>
        <p class="lead">We're here to help you with your health concerns.</p>
        <a href="book-appointment.php" class="btn btn-primary btn-lg">Book Appointment Now</a>
    </div>
</section>

<?php include 'footer.php'; ?>