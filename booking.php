<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "../config.php";


if (
    $_SERVER["REQUEST_METHOD"]
    !== "POST"
) {

    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "POST method required"
    ]);

    exit;

}


$project_id =
    intval(
        $_POST["project_id"] ?? 0
    );


$customer_name =
    trim(
        $_POST["customer_name"] ?? ""
    );


$phone =
    trim(
        $_POST["phone"] ?? ""
    );


$email =
    trim(
        $_POST["email"] ?? ""
    );


$message =
    trim(
        $_POST["message"] ?? ""
    );


/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

if (
    $project_id <= 0
    ||
    $customer_name === ""
    ||
    $phone === ""
) {

    http_response_code(400);

    echo json_encode([

        "success" => false,

        "message" =>
            "Name, phone and project are required"

    ]);

    exit;

}


/*
|--------------------------------------------------------------------------
| CHECK PROJECT
|--------------------------------------------------------------------------
*/

$check = $conn->prepare("
    SELECT id
    FROM projects
    WHERE id = ?
");


$check->bind_param(
    "i",
    $project_id
);


$check->execute();


$result =
    $check->get_result();


if (
    $result->num_rows === 0
) {

    http_response_code(404);

    echo json_encode([

        "success" => false,

        "message" =>
            "Project not found"

    ]);

    exit;

}


/*
|--------------------------------------------------------------------------
| INSERT BOOKING
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    INSERT INTO bookings
    (
        project_id,
        customer_name,
        phone,
        email,
        message
    )

    VALUES (?, ?, ?, ?, ?)
");


$stmt->bind_param(

    "issss",

    $project_id,

    $customer_name,

    $phone,

    $email,

    $message

);


if ($stmt->execute()) {

    echo json_encode([

        "success" => true,

        "message" =>
            "Booking submitted successfully"

    ]);

} else {

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" =>
            "Failed to save booking"

    ]);

}

?>
<?php

require_once "auth.php";


header(
    "Content-Type: application/json; charset=UTF-8"
);


$result = $conn->query("

    SELECT

        bookings.id,

        bookings.customer_name,

        bookings.phone,

        bookings.email,

        bookings.message,

        bookings.status,

        bookings.created_at,

        projects.title AS project_title

    FROM bookings

    LEFT JOIN projects

    ON bookings.project_id =
       projects.id

    ORDER BY
        bookings.id DESC

");


$bookings = [];


while (
    $row =
    $result->fetch_assoc()
) {

    $bookings[] = $row;

}


echo json_encode([

    "success" => true,

    "data" => $bookings

], JSON_UNESCAPED_UNICODE);

?>