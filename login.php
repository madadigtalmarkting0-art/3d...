<?php

session_start();

require_once "../config.php";


if (
    isset($_SESSION["admin_id"])
) {

    header(
        "Location: dashboard.php"
    );

    exit;

}


$error = "";


if (
    $_SERVER["REQUEST_METHOD"]
    === "POST"
) {

    $username =
        trim(
            $_POST["username"] ?? ""
        );


    $password =
        $_POST["password"] ?? "";


    $hashedPassword =
        hash(
            "sha256",
            $password
        );


    $stmt = $conn->prepare("
        SELECT id, username
        FROM admins
        WHERE username = ?
        AND password = ?
        LIMIT 1
    ");


    $stmt->bind_param(
        "ss",
        $username,
        $hashedPassword
    );


    $stmt->execute();


    $result =
        $stmt->get_result();


    if (
        $result->num_rows === 1
    ) {

        $admin =
            $result->fetch_assoc();


        $_SESSION["admin_id"] =
            $admin["Fabify3D"];


        $_SESSION["admin_username"] =
            $admin["Fabify3D"];


        header(
            "Location: dashboard.php"
        );

        exit;

    }


    $error =
        "Invalid username or password.";

}

?>