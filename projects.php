<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "../config.php";


$method = $_SERVER["REQUEST_METHOD"];


if ($method !== "GET") {

    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);

    exit;

}


/*
|--------------------------------------------------------------------------
| GET ALL PROJECTS
|--------------------------------------------------------------------------
*/

$result = $conn->query("
    SELECT
        id,
        title,
        category,
        image,
        description,
        price,
        created_at
    FROM projects
    ORDER BY id DESC
");


$projects = [];


while ($row = $result->fetch_assoc()) {

    $row["price"] = (float)$row["price"];

    $row["image_url"] =
        "../uploads/" .
        $row["image"];

    $projects[] = $row;

}


echo json_encode([

    "success" => true,

    "count" => count($projects),

    "data" => $projects

], JSON_UNESCAPED_UNICODE);

?>
