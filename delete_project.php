<?php

require_once "auth.php";


$id =
    intval($_GET["id"]);


$stmt =
    $conn->prepare(

        "DELETE FROM projects
         WHERE id = ?"

    );


$stmt->bind_param(
    "i",
    $id
);


$stmt->execute();


header(
    "Location: dashboard.php"
);

exit;

?>
<?php

require_once "auth.php";


$id =
    intval(
        $_GET["id"] ?? 0
    );


if ($id <= 0) {

    die("Invalid ID");

}


/*
|--------------------------------------------------------------------------
| GET IMAGE
|--------------------------------------------------------------------------
*/

$stmt =
    $conn->prepare("
        SELECT image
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


/*
|--------------------------------------------------------------------------
| DELETE IMAGE
|--------------------------------------------------------------------------
*/

$imagePath =
    "../uploads/"
    .
    $project["image"];


if (
    file_exists($imagePath)
) {

    unlink($imagePath);

}


/*
|--------------------------------------------------------------------------
| DELETE PROJECT
|--------------------------------------------------------------------------
*/

$stmt =
    $conn->prepare("
        DELETE FROM projects
        WHERE id = ?
    ");


$stmt->bind_param(
    "i",
    $id
);


$stmt->execute();


header(
    "Location: dashboard.php?success=deleted"
);

exit;

?>
