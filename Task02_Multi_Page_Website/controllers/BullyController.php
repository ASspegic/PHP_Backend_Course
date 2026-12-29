<?php

require_once "TwigBaseController.php";

class BullyController extends TwigBaseController {
    public $template = "__object.twig";
    public $title = "BULLY";

    public function getContext(): array
    {
        $context = parent::getContext();

        $context["image_url"] = "/bully/image";
        $context["info_url"] = "/bully/info";
        $context["is_image"] = false;
        $context["is_info"] = false;

        return $context;
    }
}