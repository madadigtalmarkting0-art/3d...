<?php

require_once "config.php";
require_once "db.php";

$message = "";


/* =========================================================
   FORMAT FILE SIZE
========================================================= */

function formatFileSize($bytes)
{
    $bytes = (float)$bytes;

    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 2) . " MB";
    }

    if ($bytes >= 1024) {
        return round($bytes / 1024, 2) . " KB";
    }

    return $bytes . " B";
}


/* =========================================================
   UPLOAD NEW PROJECT
========================================================= */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_FILES["stl_file"]) &&
    !isset($_POST["action"])
) {

    $customer_name = trim(
        $_POST["customer_name"] ?? ""
    );

    $phone = trim(
        $_POST["phone"] ?? ""
    );

    $point = trim(
        $_POST["point"] ?? ""
    );

    $note = trim(
        $_POST["note"] ?? ""
    );


    /* =====================================================
       REQUIRED FIELDS
    ===================================================== */

    if ($customer_name === "") {

        $message =
            "من فضلك أدخل اسم العميل.";

    }

    elseif ($phone === "") {

        $message =
            "من فضلك أدخل رقم الهاتف.";

    }

    elseif ($point === "") {

        $message =
            "من فضلك اختر Point.";

    }

    elseif (
        !isset($_FILES["stl_file"]) ||
        $_FILES["stl_file"]["error"] !== UPLOAD_ERR_OK
    ) {

        $message =
            "من فضلك اختر ملف STL صالح.";

    }

    else {

        $file = $_FILES["stl_file"];


        /* =================================================
           ORIGINAL FILE NAME
        ================================================= */

        $original_name =
            basename($file["name"]);


        $extension =
            strtolower(
                pathinfo(
                    $original_name,
                    PATHINFO_EXTENSION
                )
            );


        /* =================================================
           FILE SIZE
           MAXIMUM = 10 MB
        ================================================= */

        $maxFileSize =
            10 * 1024 * 1024;


        $fileSize =
            (int)$file["size"];


        /* =================================================
           CHECK EXTENSION
        ================================================= */

        if ($extension !== "stl") {

            $message =
                "يسمح فقط برفع ملفات STL.";

        }


        /* =================================================
           CHECK FILE SIZE
        ================================================= */

        elseif ($fileSize > $maxFileSize) {

            $message =
                "حجم ملف STL يجب ألا يتجاوز 10 MB. " .
                "حجم الملف الحالي: " .
                formatFileSize($fileSize);

        }


        /* =================================================
           UPLOAD
        ================================================= */

        else {

            $upload_dir =
                __DIR__ . "/uploads/";


            /* إنشاء مجلد uploads إذا لم يكن موجودًا */

            if (!is_dir($upload_dir)) {

                mkdir(
                    $upload_dir,
                    0755,
                    true
                );

            }


            /* =================================================
               CREATE UNIQUE FILE NAME
            ================================================= */

            $stored_file =
                "stl_" .
                uniqid() .
                "_" .
                time() .
                ".stl";


            $target_path =
                $upload_dir .
                $stored_file;


            /* =================================================
               MOVE FILE
            ================================================= */

            if (
                move_uploaded_file(
                    $file["tmp_name"],
                    $target_path
                )
            ) {


                /* =============================================
                   GET REAL FILE SIZE AFTER UPLOAD
                ============================================= */

                $realFileSize =
                    filesize($target_path);


                /* =============================================
                   CHECK AGAIN AFTER UPLOAD
                ============================================= */

                if ($realFileSize > $maxFileSize) {

                    unlink($target_path);

                    $message =
                        "حجم الملف أكبر من 10 MB.";

                }

                else {


                    /* =========================================
                       SAVE DATA IN DATABASE
                    ========================================= */

                    $stmt = $pdo->prepare("
                        INSERT INTO projects
                        (
                            customer_name,
                            phone,
                            point,
                            note,
                            file_name,
                            stored_file,
                            file_size,
                            status,
                            created_at
                        )
                        VALUES
                        (
                            ?,
                            ?,
                            ?,
                            ?,
                            ?,
                            ?,
                            ?,
                            'New',
                            NOW()
                        )
                    ");


                    $stmt->execute([

                        $customer_name,

                        $phone,

                        $point,

                        $note,

                        $original_name,

                        $stored_file,

                        $realFileSize

                    ]);


                    $message =
                        "تم رفع المشروع بنجاح ❤️ " .
                        "حجم الملف: " .
                        formatFileSize(
                            $realFileSize
                        );

                }

            }

            else {

                $message =
                    "حدث خطأ أثناء رفع الملف، حاول مرة أخرى.";

            }

        }

    }

}


/* =========================================================
   UPDATE PROJECT
========================================================= */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "update_project"
) {


    $id =
        (int)(
            $_POST["id"] ?? 0
        );


    $point =
        trim(
            $_POST["point"] ?? ""
        );


    $note =
        trim(
            $_POST["note"] ?? ""
        );


    $project_size =
        trim(
            $_POST["project_size"] ?? ""
        );


    $price =
        (
            isset($_POST["price"]) &&
            $_POST["price"] !== ""
        )
        ? (float)$_POST["price"]
        : null;


    $status =
        trim(
            $_POST["status"] ?? "New"
        );


    /* =====================================================
       CHECK ID
    ===================================================== */

    if ($id <= 0) {

        $message =
            "رقم المشروع غير صحيح.";

    }

    else {


        /* =================================================
           UPDATE
        ================================================= */

        $stmt = $pdo->prepare("
            UPDATE projects

            SET
                point = ?,
                note = ?,
                project_size = ?,
                price = ?,
                status = ?

            WHERE id = ?
        ");


        $stmt->execute([

            $point,

            $note,

            $project_size,

            $price,

            $status,

            $id

        ]);


        $message =
            "تم حفظ التعديلات بنجاح ❤️";

    }

}


/* =========================================================
   GET ALL PROJECTS
========================================================= */

$stmt = $pdo->query("
    SELECT *
    FROM projects
    ORDER BY id DESC
");


$projects =
    $stmt->fetchAll(
        PDO::FETCH_ASSOC
    );

?>