<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'db.php';
global $conn;

// Get JSON data from fetch
$data = json_decode(file_get_contents('php://input'), true);

$name = pg_escape_string($conn, isset($data['name']) ? $data['name'] : '');
$cardNumber = pg_escape_string($conn, isset($data['cardNumber']) ? $data['cardNumber'] : '');
$expiry = pg_escape_string($conn, isset($data['expiry']) ? $data['expiry'] : '');
$cvv = pg_escape_string($conn, isset($data['cvv']) ? $data['cvv'] : '');

if (empty($name) || empty($cardNumber) || empty($expiry) || empty($cvv)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

$result = pg_query($conn, "INSERT INTO cards (name, card_number, expiry, cvv) VALUES ('$name', '$cardNumber', '$expiry', '$cvv')");

if ($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => pg_last_error($conn)]);
}
?>