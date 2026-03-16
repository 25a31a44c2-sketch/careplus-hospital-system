<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$pageTitle = 'Patient Records';
include 'header.php';
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Patient Records</h2>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>Age</th>
                    <th>Disease</th>
                    <th>Doctor Assigned</th>
                    <th>Operation Done</th>
                    <th>Daily Medicines</th>
                    <th>Health Condition</th>
                    <th>Operation Cost</th>
                    <th>Doctor Fee</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>John Doe</td><td>45</td><td>Coronary Artery Disease</td><td>Dr. Smith</td><td>CABG</td><td>Aspirin, Statin</td><td>Stable</td><td>$15,000</td><td>$2,000</td></tr>
                <tr><td>Jane Roe</td><td>32</td><td>Brain Tumor</td><td>Dr. Johnson</td><td>Craniotomy</td><td>Dexamethasone</td><td>Recovering</td><td>$20,000</td><td>$2,500</td></tr>
                <tr><td>Mike Miles</td><td>58</td><td>Osteoarthritis</td><td>Dr. Brown</td><td>Knee Replacement</td><td>Painkillers</td><td>Good</td><td>$12,000</td><td>$1,800</td></tr>
                <tr><td>Emily Clark</td><td>8</td><td>Asthma</td><td>Dr. Davis</td><td>None</td><td>Inhaler</td><td>Controlled</td><td>$0</td><td>$150</td></tr>
                <tr><td>Robert Wilson</td><td>65</td><td>Parkinson's</td><td>Dr. Martinez</td><td>DBS</td><td>Levodopa</td><td>Improving</td><td>$25,000</td><td>$3,000</td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>