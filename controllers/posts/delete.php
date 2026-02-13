<?php
require __DIR__ . "/../../Core/functions.php";
require base_path("Core/Database.php");

$db = new \Core\Database();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id = $_POST['id'] ?? null;
    if (!$id) {
        die("ID is required");
    }
    $db->query(
        "DELETE FROM posts WHERE id = :id",
        [":id" => $id]
    );
    header("Location: /");
    exit();
}
