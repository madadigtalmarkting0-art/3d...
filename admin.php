<?php

session_start();

require_once "config.php";
require_once "db.php";


/* =========================================================
   ALLOWED EMAILS
========================================================= */

$allowedAdminEmail = "Eslamelyamany7@gmail.com";

$allowedClientEmail = "client@gmail.com";


/* =========================================================
   CHECK LOGIN
========================================================= */

if (!isset($_SESSION['admin_id'])) {

    http_response_code(403);

    die("Access Denied");

}


/* =========================================================
   GET LOGGED USER EMAIL
========================================================= */

$loggedEmail = $_SESSION['admin_username'] ?? "";


/* =========================================================
   CHECK USER TYPE
========================================================= */

$isAdmin = (
    strtolower(trim($loggedEmail)) ===
    strtolower(trim($allowedAdminEmail))
);


$isClient = (
    strtolower(trim($loggedEmail)) ===
    strtolower(trim($allowedClientEmail))
);


/* =========================================================
   CHECK ACCESS
========================================================= */

if (!$isAdmin && !$isClient) {

    http_response_code(403);

    die("You do not have permission to access this page.");

}


/* =========================================================
   UPDATE PROJECT
   ADMIN ONLY
========================================================= */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["update_project"])
) {


    /* -----------------------------------------
       CHECK ADMIN
    ----------------------------------------- */

    if (!$isAdmin) {

        http_response_code(403);

        die("Only the main administrator can edit projects.");

    }


    /* -----------------------------------------
       GET DATA
    ----------------------------------------- */

    $id = intval($_POST["id"] ?? 0);

    $projectSize =
        trim($_POST["project_size"] ?? "");

    $price =
        floatval($_POST["price"] ?? 0);

    $status =
        trim($_POST["status"] ?? "");


    /* -----------------------------------------
       VALIDATION
    ----------------------------------------- */

    if ($id <= 0) {

        die("Invalid project ID");

    }


    if ($projectSize === "") {

        die("Project size is required");

    }


    if ($price < 0) {

        die("Invalid price");

    }


    if ($status === "") {

        die("Status is required");

    }


    /* -----------------------------------------
       UPDATE PROJECT
    ----------------------------------------- */

    $sql = "

        UPDATE projects

        SET
            project_size = ?,
            price = ?,
            status = ?

        WHERE id = ?

    ";


    $stmt = $conn->prepare($sql);


    if (!$stmt) {

        die(
            "Database error: " .
            $conn->error
        );

    }


    $stmt->bind_param(

        "sdsi",

        $projectSize,

        $price,

        $status,

        $id

    );


    if (!$stmt->execute()) {

        die("Failed to update project");

    }


    $stmt->close();


    echo "Project updated successfully";

    exit;

}


/* =========================================================
   GET PROJECTS
========================================================= */

$result = $conn->query("

    SELECT *

    FROM projects

    ORDER BY id DESC

");


if (!$result) {

    die("Failed to load projects");

}


/* =========================================================
   ADD NEW ADMIN
   MAIN ADMIN ONLY
========================================================= */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["add_admin"])
) {


    /* -----------------------------------------
       CHECK MAIN ADMIN
    ----------------------------------------- */

    if (!$isAdmin) {

        http_response_code(403);

        die(
            "Only the main administrator " .
            "can add admins."
        );

    }


    /* -----------------------------------------
       GET DATA
    ----------------------------------------- */

    $name =
        trim($_POST["name"] ?? "");


    $username =
        trim($_POST["username"] ?? "");


    $password =
        $_POST["password"] ?? "";


    $confirmPassword =
        $_POST["confirm_password"] ?? "";


    /* -----------------------------------------
       VALIDATION
    ----------------------------------------- */

    if (
        $name === "" ||
        $username === "" ||
        $password === ""
    ) {

        die("Please fill all fields");

    }


    if (
        $password !==
        $confirmPassword
    ) {

        die("Passwords do not match");

    }


    if (strlen($password) < 6) {

        die(
            "Password must be at least " .
            "6 characters"
        );

    }


    /* -----------------------------------------
       CHECK USERNAME
    ----------------------------------------- */

    $check = $pdo->prepare("

        SELECT id

        FROM admins

        WHERE username = ?

    ");


    $check->execute([

        $username

    ]);


    if ($check->fetch()) {

        die("Username already exists");

    }


    /* -----------------------------------------
       HASH PASSWORD
    ----------------------------------------- */

    $hashedPassword = password_hash(

        $password,

        PASSWORD_DEFAULT

    );


    /* -----------------------------------------
       INSERT ADMIN
    ----------------------------------------- */

    $stmt = $pdo->prepare("

        INSERT INTO admins

        (
            name,
            username,
            password
        )

        VALUES

        (
            ?,
            ?,
            ?
        )

    ");


    $stmt->execute([

        $name,

        $username,

        $hashedPassword

    ]);


    echo "Admin added successfully";

    exit;

}

?>