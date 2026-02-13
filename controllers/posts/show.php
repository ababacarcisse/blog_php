<?php
require __DIR__ . "/../../Core/functions.php";
require base_path("Core/Database.php");

$db = new \Core\Database();

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Post ID is required");
}


$post = $db->query(
    "SELECT * FROM posts WHERE id = :id",
    [":id" => $id]
);

if (empty($post)) {
    die("Post not found");
}

$post = $post[0];

require view_path("posts/show.view.php");
