<?php
header('Content-Type: application/json');
error_reporting(E_ALL); // Turn on internal reporting
ini_set('display_errors', 0); // But don't show them as HTML

try {
    require_once '../config/database.php'; 
    require_once '../models/Medicine.php';

    $database = new Database(); 
    $db = $database->getConnection();

    if (!$db) {
        throw new Exception("Database connection failed.");
    }

    $medModel = new Medicine($db);

    $q = $_GET['q'] ?? '';
    $genre = $_GET['genre'] ?? '';
    $vendor = $_GET['vendor'] ?? '';
    $segment = $_GET['segment'] ?? '';

    $results = $medModel->search($q, $vendor, $genre, $segment);
    echo json_encode($results);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "error" => $e->getMessage(),
        "file" => $e->getFile(),
        "line" => $e->getLine()
    ]);
}