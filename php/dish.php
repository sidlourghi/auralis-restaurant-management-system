<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
$db = new mysqli('localhost', 'root', '', 'resturant');

$category = $_GET['category'] ?? '';

$query = "SELECT name, price, category, image_url FROM dish";
if ($category) {
    $query .= " WHERE category = ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param("s", $category);
} else {
    $stmt = $db->prepare($query);
}
$stmt->execute();
$result = $stmt->get_result();
$dishes = $result->fetch_all(MYSQLI_ASSOC);

$baseImageUrl = 'http://' . $_SERVER['SERVER_ADDR'] . ':/images/';


foreach ($dishes as &$dish) {
    $dish['price'] = number_format((float)$dish['price'], 2, '.', '');
    $dish['image'] = getImageUrl($dish['image_url'] ?? '', $baseImageUrl);
    unset($dish['image_url']);
}

echo json_encode($dishes);

function getImageUrl($image, $baseUrl) {
    if (empty($image)) {
        return $baseUrl . 'placeholder.jpg';
    }
    if (filter_var($image, FILTER_VALIDATE_URL)) {
        return $image;
    }
    return $baseUrl . basename($image);
}
?>