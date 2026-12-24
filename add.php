<?php
declare(strict_types=1);
require __DIR__ . "/includes/functions.php";
require __DIR__ . "/includes/storage.php";

const CATEGORIES = ["Workshop", "Talk", "Competition", "Social"];
const UPLOAD_DIR = __DIR__ . "/uploads/";

$old = ["title" => "", "category" => "", "date" => "", "place" => "", "seats" => "", "email" => "", "description" => ""];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $key => $_) {
        $old[$key] = trim((string) ($_POST[$key] ?? ""));
    }

    $titleLength = mb_strlen($old["title"]);
    if ($titleLength < 3 || $titleLength > 80) {
        $errors[] = "Title must be 3 to 80 characters long.";
    }
    if (!in_array($old["category"], CATEGORIES, true)) {
        $errors[] = "Choose a category from the list.";
    }

    $date = DateTimeImmutable::createFromFormat("!Y-m-d", $old["date"]);
    if (!$date || $date->format("Y-m-d") !== $old["date"]) {
        $errors[] = "Date must be a real date in the form YYYY-MM-DD.";
    } elseif ($date < new DateTimeImmutable("today")) {
        $errors[] = "The date cannot be in the past.";
    }

    if ($old["place"] === "" || mb_strlen($old["place"]) > 60) {
        $errors[] = "Place is required (up to 60 characters).";
    }

    $seats = filter_var($old["seats"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 500]]);
    if ($seats === false) {
        $errors[] = "Seats must be a whole number from 1 to 500.";
    }

    if (!filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid organiser email address.";
    }
    if (mb_strlen($old["description"]) > 300) {
        $errors[] = "Description can have at most 300 characters.";
    }

    $poster = null;

    // UPLOAD-LOGIC

    // MOVE-UPLOAD

   $file = $_FILES["poster"] ?? null;
    if ($file !== null && $file["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($file["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "The poster could not be uploaded (error code " . (int) $file["error"] . ").";
        } elseif ($file["size"] > 1_000_000) {
            $errors[] = "The poster must be smaller than 1 MB.";
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);
            $allowed = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
            if (!isset($allowed[$mime]) || getimagesize($file["tmp_name"]) === false) {
                $errors[] = "The poster must be a real JPG, PNG or WEBP image.";
            } else {
                $poster = bin2hex(random_bytes(8)) . "." . $allowed[$mime];
            }
        }
    }
    if (count($errors) === 0 && $poster !== null && !move_uploaded_file($file["tmp_name"], UPLOAD_DIR . $poster)) {
        $errors[] = "The poster could not be saved on the server.";
        $poster = null;
    }
  <!-- UPLOAD-FIELD -->

  <label for="poster">Poster image (optional, JPG, PNG or WEBP, up to 1 MB)</label>
  <input id="poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp">