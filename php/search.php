<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

$conn = new mysqli('localhost', 'root', '', 'resturant');

$query = trim($_GET['query'] ?? '');
$stmt = $conn->prepare("SELECT name, price, category, image_url FROM dish 
                       WHERE name LIKE ? OR category LIKE ?");
$searchTerm = "%$query%";
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();


$baseImageUrl = 'http://' . $_SERVER['SERVER_ADDR'] . ':/images/';

$dishes = [];
while ($row = $result->fetch_assoc()) {
    $imagePath = $row['image_url'] ?? '';
    $dishes[] = [
        'name' => $row['name'] ?? 'Unknown',
        'price' => number_format($row['price'], 2),
        'category' => $row['category'] ?? 'General',
        'image' => getImageUrl($imagePath, $baseImageUrl)
    ];
}

echo json_encode($dishes);
function getImageUrl($path, $baseUrl) {
    if (empty($path)) {
        return $baseUrl . 'placeholder.jpg';
    }
    if (filter_var($path, FILTER_VALIDATE_URL)) {
        return $path;
    }
    return $baseUrl . basename($path);
}