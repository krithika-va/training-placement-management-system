<?php
include 'db.php';

// Fetch stats for the chart
$stats = [];
$result = $conn->query("SELECT COUNT(*) as total FROM Students");
$stats['students'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM Trainers");
$stats['trainers'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM Companies");
$stats['companies'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM Placements");
$stats['placements'] = $result->fetch_assoc()['total'];

// Fetch companies list
$companies = [];
$result = $conn->query("SELECT company_name, website FROM Companies");
while ($row = $result->fetch_assoc()) {
    $companies[] = $row;
}

// Fetch training programs
$trainings = [];
$result = $conn->query("SELECT training_name FROM TrainingDetails");
while ($row = $result->fetch_assoc()) {
    $trainings[] = $row;
}

echo json_encode(['stats' => $stats, 'companies' => $companies, 'trainings' => $trainings]);

$conn->close();
?>