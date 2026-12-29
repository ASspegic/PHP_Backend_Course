
<?php

require_once '../vendor/autoload.php';

require_once "../controllers/MainController.php";

require_once "../controllers/DesperadoController.php";
require_once "../controllers/DesperadoImageController.php";
require_once "../controllers/DesperadoInfoController.php";

require_once "../controllers/BullyController.php";
require_once "../controllers/BullyImageController.php";
require_once "../controllers/BullyInfoController.php";

require_once "../controllers/Controller404.php";

$loader = new \Twig\Loader\FilesystemLoader('../templates');

$twig = new \Twig\Environment($loader);

$url = $_SERVER["REQUEST_URI"];

$controller = new Controller404($twig);

if ($url == "/") {
    $controller = new MainController($twig);
} elseif (preg_match("#^/desperado/image#", $url)) {
    $controller = new DesperadoImageController($twig);
} elseif (preg_match("#^/desperado/info#", $url)) {
    $controller = new DesperadoInfoController($twig);
} elseif (preg_match("#^/desperado#", $url)) {
    $controller = new DesperadoController($twig);
} elseif (preg_match("#^/bully/image#", $url)) {
    $controller = new BullyImageController($twig);
} elseif (preg_match("#^/bully/info#", $url)) {
    $controller = new BullyInfoController($twig);
} elseif (preg_match("#^/bully#", $url)) {
    $controller = new BullyController($twig);
}

$controller->get();