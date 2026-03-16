<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$pageTitle = 'Operations';
include 'header.php';
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Operations Performed</h2>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Operation</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Cost</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>John Doe</td><td>CABG</td><td>Dr. Smith</td><td>2025-02-10</td><td>$15,000</td><td>Completed</td></tr>
                <tr><td>Jane Roe</td><td>Craniotomy</td><td>Dr. Johnson</td><td>2025-02-15</td><td>$20,000</td><td>Recovering</td></tr>
                <tr><td>Mike Miles</td><td>Knee Replacement</td><td>Dr. Brown</td><td>2025-02-20</td><td>$12,000</td><td>Scheduled</td></tr>
                <tr><td>Sarah Lee</td><td>Appendectomy</td><td>Dr. Wilson</td><td>2025-02-22</td><td>$5,000</td><td>Completed</td></tr>
                <tr><td>David Kim</td><td>Spinal Fusion</td><td>Dr. Martinez</td><td>2025-02-25</td><td>$18,000</td><td>In Progress</td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>