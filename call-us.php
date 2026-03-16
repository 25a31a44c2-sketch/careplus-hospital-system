<?php
$pageTitle = 'Call Us';
include 'header.php';
?>

<div class="container my-5">
    <h2 class="text-center mb-5">Call Us</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-center p-4">
                <i class="fas fa-phone-alt fa-3x text-danger"></i>
                <h4>Emergency</h4>
                <p class="h3">108</p>
                <a href="tel:108" class="btn btn-danger call-btn">Call Now</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <i class="fas fa-ambulance fa-3x text-primary"></i>
                <h4>Ambulance</h4>
                <p class="h3">109</p>
                <a href="tel:109" class="btn btn-primary call-btn">Call Ambulance</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <i class="fas fa-phone fa-3x text-success"></i>
                <h4>Reception</h4>
                <p class="h3">+1 234 567 890</p>
                <a href="tel:+1234567890" class="btn btn-success call-btn">Call Reception</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>