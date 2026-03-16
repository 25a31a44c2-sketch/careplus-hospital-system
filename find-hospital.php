<?php
$pageTitle = 'Find Hospital';
include 'header.php';
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Find a Hospital</h2>
    <div class="row mb-4">
        <div class="col-md-4">
            <input type="text" id="hospitalName" class="form-control" placeholder="Hospital Name">
        </div>
        <div class="col-md-4">
            <input type="text" id="hospitalLocation" class="form-control" placeholder="Location">
        </div>
        <div class="col-md-4">
            <input type="text" id="hospitalSpecialty" class="form-control" placeholder="Specialty">
        </div>
    </div>
    <div class="text-center mb-4">
        <button id="filterHospitalsBtn" class="btn btn-primary">Search</button>
    </div>
    <div id="hospitalCards" class="row"></div>
</div>

<?php include 'footer.php'; ?>