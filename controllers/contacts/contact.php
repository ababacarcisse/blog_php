<?php
require __DIR__ . "/../../Core/functions.php";
require base_path("Core/Database.php");

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        die("Veuillez remplir tous les champs");
    }

    // Here you could save to database or send email
    // For now, just redirect
    header("Location: /contact");
    exit();
}

require view_path("contact/contact.view.php");
