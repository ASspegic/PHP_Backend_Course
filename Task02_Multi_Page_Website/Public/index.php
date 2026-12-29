
<?php

require_once '../vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader('../templates');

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

$albums = [
    [
        "title" => "Desperado — Stormy",
        "url" => "/desperado",
        "image_url" => "/desperado/image",
        "info_url" => "/desperado/info",
    ],
    [
        "title" => "BULLY — Kanye West",
        "url" => "/bully",
        "image_url" => "/bully/image",
        "info_url" => "/bully/info",
    ],
];

if ($url == "/") {
    $title = "Home";
    $template = "main.twig";
}
elseif (preg_match("#^/desperado#", $url)) {
    $title = "Desperado";

    $context["image_url"] = "/desperado/image";
    $context["info_url"] = "/desperado/info";

    $context["is_image"] = $url == "/desperado/image";
    $context["is_info"] = $url == "/desperado/info";

    if ($url == "/desperado/image") {
        $template = "image.twig";
        $context["image"] = "/images/desperado.jpg";
    } elseif ($url == "/desperado/info") {
        $template = "desperado_info.twig";
    } else {
        $template = "__object.twig";
    }
}


elseif (preg_match("#^/bully#", $url)) {
    $title = "BULLY";

    $context["image_url"] = "/bully/image";
    $context["info_url"] = "/bully/info";

    $context["is_image"] = $url == "/bully/image";
    $context["is_info"] = $url == "/bully/info";

    if ($url == "/bully/image") {
        $template = "image.twig";
        $context["image"] = "/images/BULLY.jpg";
    } elseif ($url == "/bully/info") {
        $template = "bully_info.twig";
    } else {
        $template = "__object.twig";
    }
}


$context["title"] = $title;
$context["menu"] = $menu;
$context["albums"] = $albums;

echo $twig->render($template, $context);