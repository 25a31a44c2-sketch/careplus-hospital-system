<?php
$pageTitle = 'Contact';
include 'header.php';
?>

<div class="container my-5">
    <h2 class="text-center mb-5">Contact Us</h2>
    <div class="row">
        <div class="col-md-6">
            <div class="card p-4">
                <h4>Send a Message</h4>
                <form>
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Message</label>
                        <textarea class="form-control" rows="4"></textarea>
                    </div>
                    <button class="btn btn-primary">Send</button>
                </form>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4">
                <h4>Our Location</h4>
                <p><i class="fas fa-map-marker-alt"></i> 123 Healthcare Ave, Medical City</p>
                <p><i class="fas fa-envelope"></i> contact@careplus.com</p>
                <p><i class="fas fa-phone"></i> +1 234 567 890</p>
                <!-- Google Map Placeholder -->
                <div class="map-placeholder mt-3">
                    <i class="fas fa-map fa-3x"></i> <span class="ms-2">Google Map will be embedded here</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Feedback Form -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto">
            <div class="card p-4">
                <h4>Feedback Form</h4>
                <form>
                    <div class="mb-3">
                        <label>Your Experience</label>
                        <select class="form-select">
                            <option>Excellent</option>
                            <option>Good</option>
                            <option>Average</option>
                            <option>Poor</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Comments</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>
                    <button class="btn btn-outline-primary">Submit Feedback</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>