<?php
session_start();
include 'includes/db_connection.php';

// Check if the company is logged in
if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit();
}

$company_id = $_SESSION['company_id'];
$interview_id = $_GET['interview_id'];

// Handle interview results update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $interview_status = $_POST['interview_status'];
    $feedback = $_POST['feedback'];

    // Update interview result and feedback
    $sql = "UPDATE Interviews SET interview_status = ?, interview_feedback = ? WHERE interview_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("ssi", $interview_status, $feedback, $interview_id);
    if ($stmt->execute()) {
        $success = "Interview result updated successfully!";
    } else {
        $error = "Failed to update interview result.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Interview Result</title>
    <link rel="stylesheet" href="css/company_dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>Update Interview Result</h1>
            <a href="company_dashboard.php" class="back-btn">Back to Dashboard</a>
        </header>

        <section class="interview-results-section">
            <h2>Update Interview Result for Interview ID: <?php echo $interview_id; ?></h2>
            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <label for="interview_status">Interview Status:</label>
                <select id="interview_status" name="interview_status" required>
                    <option value="Scheduled">Scheduled</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>

                <label for="feedback">Feedback:</label>
                <textarea id="feedback" name="feedback" required></textarea>

                <button type="submit">Update Result</button>
            </form>
        </section>
    </div>
</body>
</html>