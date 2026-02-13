<?php
require __DIR__ . "/../../Core/functions.php";
require base_path("Core/Database.php");

$db = new \Core\Database();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (empty($title) || empty($content)) {
        die("Veuillez remplir tous les champs");
    }

    $db->query(
        "INSERT INTO posts (title, content) VALUES (:title, :content)",
        [":title" => $title, ":content" => $content]
    );

    header("Location: /posts");
    exit();
}
