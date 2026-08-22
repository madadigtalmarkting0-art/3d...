<?php

require_once "auth.php";


if (
    $_SERVER["REQUEST_METHOD"]
    !== "POST"
) {

    http_response_code(405);

    die("POST method required");

}


$title =
    trim(
        $_POST["title"] ?? ""
    );


$category =
    $_POST["category"] ?? "";


$description =
    trim(
        $_POST["description"] ?? ""
    );


$price =
    floatval(
        $_POST["price"] ?? 0
    );


$allowedCategories = [

    "previous",
    "graduation",
    "printed"

];


if (
    $title === ""
    ||
    $description === ""
    ||
    !in_array(
        $category,
        $allowedCategories
    )
) {

    die("Invalid project data");

}


/*
|--------------------------------------------------------------------------
| IMAGE
|--------------------------------------------------------------------------
*/

if (
    !isset($_FILES["image"])
    ||
    $_FILES["image"]["error"]
    !== UPLOAD_ERR_OK
) {

    die("Image is required");

}


$file = $_FILES["image"];


$extension =
    strtolower(
        pathinfo(
            $file["name"],
            PATHINFO_EXTENSION
        )
    );


$allowedExtensions = [

    "jpg",
    "jpeg",
    "png",
    "webp"

];


if (
    !in_array(
        $extension,
        $allowedExtensions
    )
) {

    die("Invalid image type");

}


/*
|--------------------------------------------------------------------------
| IMAGE SIZE
|--------------------------------------------------------------------------
*/

$maxSize =
    5 * 1024 * 1024;


if (
    $file["size"] > $maxSize
) {

    die("Image must be less than 5MB");

}


/*
|--------------------------------------------------------------------------
| CREATE UNIQUE FILE NAME
|--------------------------------------------------------------------------
*/

$fileName =
    uniqid(
        "project_",
        true
    )
    .
    "."
    .
    $extension;


$destination =
    "../uploads/"
    .
    $fileName;


if (
    !move_uploaded_file(
        $file["tmp_name"],
        $destination
    )
) {

    die("Failed to upload image");

}


/*
|--------------------------------------------------------------------------
| INSERT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    INSERT INTO projects
    (
        title,
        category,
        image,
        description,
        price
    )

    VALUES (?, ?, ?, ?, ?)
");


$stmt->bind_param(

    "ssssd",

    $title,

    $category,

    $fileName,

    $description,

    $price

);


if (
    $stmt->execute()
) {

    header(
        "Location: dashboard.php?success=added"
    );

    exit;

}


unlink($destination);


die("Failed to save project");

?>