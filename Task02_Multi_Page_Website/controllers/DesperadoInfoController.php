<?php

require_once "DesperadoController.php";

class DesperadoInfoController extends DesperadoController {
    public $template = "desperado_info.twig";

    public function getContext(): array
    {
        $context = parent::getContext();

        $context["is_info"] = true;

        return $context;
    }
}