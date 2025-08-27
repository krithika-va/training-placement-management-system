<?php
session_start();
include 'includes/db_connection.php';

// Check if the company is logged in
if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit();
}

// Check if job_id is provided in the URL
if (!isset($_GET['job_id'])) {
    $_SESSION['error'] = "Job ID is missing.";
    header("Location: company_dashboard.php");
    exit();
}

$job_id = $_GET['job_id'];
$company_id = $_SESSION['company_id'];

// Fetch job details
$sql = "SELECT * FROM Jobs WHERE job_id = ? AND company_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->bind_param("ii", $job_id, $company_id);
$stmt->execute();
$result = $stmt->get_result();
$job = $result->fetch_assoc();

if (!$job) {
    die("Job not found or you do not have permission to view this job.");
}

// Fetch applications for the job
$sql = "SELECT Applications.*, Students.first_name, Students.last_name, Students.email, Students.cgpa 
        FROM Applications 
        JOIN Students ON Applications.student_id = Students.student_id 
        WHERE Applications.job_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->bind_param("i", $job_id);
$stmt->execute();
$applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Applications</title>
    <link rel="stylesheet" href="css/company_dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>Applications for Job: <?php echo htmlspecialchars($job['job_title']); ?></h1>
            <a href="company_dashboard.php" class="back-btn">Back to Dashboard</a>
        </header>

        <section class="applications-section">
            <h2>Applications Received</h2>
            <div class="application-list">
                <?php if (count($applications) > 0): ?>
                    <?php foreach ($applications as $application): ?>
                        <div class="application-card">
                            <h3><?php echo htmlspecialchars($application['first_name'] . ' ' . htmlspecialchars($application['last_name'])); ?></h3>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($application['email']); ?></p>
                            <p><strong>CGPA:</strong> <?php echo htmlspecialchars($application['cgpa']); ?></p>
                            <p><strong>Status:</strong> <span class="status <?php echo strtolower($application['status']); ?>"><?php echo htmlspecialchars($application['status']); ?></span></p>
                            <a href="view_application_details.php?application_id=<?php echo $application['application_id']; ?>" class="view-btn">View Details</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No applications found for this job.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</body>
</html>