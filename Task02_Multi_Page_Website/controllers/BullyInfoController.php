<?php

require_once "BullyController.php";

class BullyInfoController extends BullyController {
    public $template = "bully_info.twig";

    public function getContext(): array
    {
        $context = parent::getContext();

        $context["is_info"] = true;

        return $context;
    }
}
