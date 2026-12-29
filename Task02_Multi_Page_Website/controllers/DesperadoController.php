<?php

require_once "TwigBaseController.php";

class DesperadoController extends TwigBaseController {
    public $template = "__object.twig";
    public $title = "Desperado";

    public function getContext(): array
    {
        $context = parent::getContext();

        $context["image_url"] = "/desperado/image";
        $context["info_url"] = "/desperado/info";
        $context["is_image"] = false;
        $context["is_info"] = false;

        return $context;
    }
}