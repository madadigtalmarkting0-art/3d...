<?php

require_once "auth.php";


$id =
    intval(
        $_GET["id"] ?? 0
    );


if ($id <= 0) {

    die("Invalid booking ID");

}


$stmt =
    $conn->prepare("
        DELETE FROM bookings
        WHERE id = ?
    ");


$stmt->bind_param(
    "i",
    $id
);


$stmt->execute();


echo json_encode([

    "success" => true,

    "message" =>
        "Booking deleted successfully"

]);

?>