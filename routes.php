<?php
require base_path("Core/Router.php");
$router = new \Core\Router();
$router->get("/", "controllers/index.php");
$router->get("/contact", "controllers/contact/contact.php");
$router->get("/about", "controllers/about/about.php");
$router->get("/posts", "controllers/posts/index.php");
$router->get("/posts/create", "controllers/posts/create.php");
$router->get("/posts/show", "controllers/posts/show.php");
$router->post("/posts", "controllers/posts/store.php");
$router->post("/posts/delete", "controllers/posts/delete.php");