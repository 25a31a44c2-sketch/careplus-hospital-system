<?php
$pageTitle = 'Book Appointment';
include 'header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card p-4">
                <h2 class="text-center mb-4">Book an Appointment</h2>
                <!-- Form action can be added later to process the booking -->
                <form method="post" action="">
                    <div class="mb-3">
                        <label>Patient Name</label>
                        <input type="text" name="patient_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Select Doctor</label>
                        <select id="doctorSelect" name="doctor" class="form-select" required></select>
                    </div>
                    <div class="mb-3">
                        <label>Select Date</label>
                        <input type="date" id="appointmentDate" name="appointment_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Health Issue</label>
                        <textarea name="health_issue" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Submit Appointment</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>