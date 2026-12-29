<?php

require_once "BaseController.php";

class TwigBaseController extends BaseController {
    public $title = "";
    public $template = "";
    protected \Twig\Environment $twig;

    public function __construct($twig)
    {
        $this->twig = $twig;
    }

    public function getContext(): array
    {
        $context = parent::getContext();

        $context["title"] = $this->title;

        $context["menu"] = [
            ["title" => "Home", "url" => "/"],
            ["title" => "Desperado", "url" => "/desperado"],
            ["title" => "BULLY", "url" => "/bully"],
        ];

        return $context;
    }

    public function get() {
        echo $this->twig->render($this->template, $this->getContext());
    }
}