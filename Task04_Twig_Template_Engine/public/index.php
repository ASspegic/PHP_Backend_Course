<?php

// connect the packages that were installed via composer
require_once '../vendor/autoload.php';

// create a template loader and specify the folder with templates
// \Twig\Loader\FilesystemLoader -- it's like writing Twig.Loader.FilesystemLoader in C#,
// only with a slash instead of dots
$loader = new \Twig\Loader\FilesystemLoader('../views');

// create an instance of Twig that will be used for rendering
$twig = new \Twig\Environment($loader);



$url = $_SERVER["REQUEST_URI"];

$title = "";
$template = "";

$context = [];

$menu = [
    [
        "title" => "Home",
        "url" => "/",
    ],
    [
        "title" => "Desperado",
        "url" => "/desperado",
    ],
    [
        "title" => "BULLY",
        "url" => "/bully",
    ]
];

if ($url == "/") {
    $title = "Home";
    $template = "main.twig";

} elseif (preg_match("#/desperado#", $url)) {
    $title = "Desperado";
    $template = "base_image.twig";

    $context["image"] = "/images/desperado.jpg";

} elseif (preg_match("#/bully#", $url)) {
    $title = "BULLY";
    $template = "base_image.twig";

    $context["image"] = "/images/BULLY.jpg";
}

$context["title"] = $title;
$context["menu"] = $menu;

echo $twig->render($template, $context);