<?php
include 'db_connection.php';

function getTotalStudents() {
    global $conn;
    $sql = "SELECT COUNT(*) as total FROM Students";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}

function getTotalTrainers() {
    global $conn;
    $sql = "SELECT COUNT(*) as total FROM Trainers";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}

function getTotalCompanies() {
    global $conn;
    $sql = "SELECT COUNT(*) as total FROM Companies";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}

function getCompanyList() {
    global $conn;
    $sql = "SELECT company_name, website FROM Companies";
    $result = $conn->query($sql);
    $companies = [];
    while ($row = $result->fetch_assoc()) {
        $companies[] = $row;
    }
    return $companies;
}

function calculatePlacementPercentage() {
    global $conn;
    $sqlTotalStudents = "SELECT COUNT(*) as total FROM Students";
    $sqlPlacedStudents = "SELECT COUNT(*) as placed FROM Placements";

    $resultTotal = $conn->query($sqlTotalStudents);
    $resultPlaced = $conn->query($sqlPlacedStudents);

    $totalStudents = $resultTotal->fetch_assoc()['total'];
    $placedStudents = $resultPlaced->fetch_assoc()['placed'];

    if ($totalStudents > 0) {
        return round(($placedStudents / $totalStudents) * 100, 2);
    } else {
        return 0;
    }
}
?>