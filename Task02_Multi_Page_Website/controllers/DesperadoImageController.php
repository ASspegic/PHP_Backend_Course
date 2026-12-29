<?php

require_once "DesperadoController.php";

class DesperadoImageController extends DesperadoController {
    public $template = "image.twig";

    public function getContext(): array
    {
        $context = parent::getContext();

        $context["image"] = "/images/desperado.jpg";
        $context["is_image"] = true;

        return $context;
    }
}