<?php

require_once "BullyController.php";

class BullyImageController extends BullyController {
    public $template = "image.twig";

    public function getContext(): array
    {
        $context = parent::getContext();

        $context["image"] = "/images/BULLY.jpg";
        $context["is_image"] = true;

        return $context;
    }
}