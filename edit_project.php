<?php

require_once "auth.php";


$id =
    intval(
        $_POST["id"] ?? 0
    );


if ($id <= 0) {

    die("Invalid project ID");

}


/*
|--------------------------------------------------------------------------
| GET OLD PROJECT
|--------------------------------------------------------------------------
*/

$stmt =
    $conn->prepare("
        SELECT *
        FROM projects
        WHERE id = ?
    ");


$stmt->bind_param(
    "i",
    $id
);


$stmt->execute();


$result =
    $stmt->get_result();


$project =
    $result->fetch_assoc();


if (!$project) {

    die("Project not found");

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

    die("Invalid data");

}


/*
|--------------------------------------------------------------------------
| OLD IMAGE
|--------------------------------------------------------------------------
*/

$imageName =
    $project["image"];


/*
|--------------------------------------------------------------------------
| NEW IMAGE
|--------------------------------------------------------------------------
*/

if (
    isset($_FILES["image"])
    &&
    $_FILES["image"]["error"]
    === UPLOAD_ERR_OK
) {

    $extension =
        strtolower(
            pathinfo(
                $_FILES["image"]["name"],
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


    $newImage =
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
        $newImage;


    if (
        !move_uploaded_file(
            $_FILES["image"]["tmp_name"],
            $destination
        )
    ) {

        die("Failed to upload image");

    }


    /*
    | Delete old image
    */

    $oldImage =
        "../uploads/"
        .
        $project["image"];


    if (
        file_exists($oldImage)
    ) {

        unlink($oldImage);

    }


    $imageName =
        $newImage;

}


/*
|--------------------------------------------------------------------------
| UPDATE
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    UPDATE projects

    SET
        title = ?,
        category = ?,
        image = ?,
        description = ?,
        price = ?

    WHERE id = ?
");


$stmt->bind_param(

    "ssssdi",

    $title,

    $category,

    $imageName,

    $description,

    $price,

    $id

);


if (
    $stmt->execute()
) {

    header(
        "Location: dashboard.php?success=updated"
    );

    exit;

}


die("Update failed");

?>