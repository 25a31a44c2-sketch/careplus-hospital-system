<?php
$pageTitle = 'Doctors';
include 'header.php';
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Our Doctors</h2>
    <!-- Search Bar -->
    <div class="search-section p-4">
        <div class="row">
            <div class="col-md-4 mb-2">
                <input type="text" id="searchName" class="form-control" placeholder="Search by name">
            </div>
            <div class="col-md-4 mb-2">
                <input type="text" id="searchSpecialization" class="form-control" placeholder="Specialization">
            </div>
            <div class="col-md-4 mb-2">
                <input type="number" id="searchExperience" class="form-control" placeholder="Min experience (years)">
            </div>
        </div>
    </div>

    <!-- Doctor Cards Container -->
    <div id="doctorCards" class="row"></div>
</div>

<?php include 'footer.php'; ?>