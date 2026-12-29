<?php

require_once "TwigBaseController.php";

class MainController extends TwigBaseController {
    public $template = "main.twig";
    public $title = "Home";

    public function getContext(): array
    {
        $context = parent::getContext();


        $context["albums"] = [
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

        return $context;
    }
}