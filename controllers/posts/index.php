<?php
require __DIR__ . "/../../Core/functions.php";
require base_path("Core/Database.php");

$db = new \Core\Database();
$posts = $db->query("SELECT * FROM posts ORDER BY id DESC");

require view_path("posts/index.view.php");
