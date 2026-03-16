<?php
$pageTitle = 'Helpline';
include 'header.php';
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Hospital Helpline Center</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-center p-4">
                <i class="fas fa-phone-alt fa-3x text-danger"></i>
                <h4>Emergency</h4>
                <p class="display-6">108</p>
                <p>24/7 Toll Free</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <i class="fas fa-ambulance fa-3x text-primary"></i>
                <h4>Ambulance</h4>
                <p class="display-6">109</p>
                <p>Quick Response</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <i class="fas fa-headset fa-3x text-success"></i>
                <h4>Help Desk</h4>
                <p class="display-6">110</p>
                <p>24/7 Support</p>
            </div>
        </div>
    </div>

    <!-- Simple Help Request Form -->
    <div class="row mt-5">
        <div class="col-lg-6 mx-auto">
            <div class="card p-4">
                <h4>Request Help</h4>
                <form>
                    <div class="mb-3">
                        <label>Your Name</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Phone Number</label>
                        <input type="tel" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Issue Description</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>
                    <button class="btn btn-primary">Send Request</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>