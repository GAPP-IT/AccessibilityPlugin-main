<?php

namespace AccessibilityTools\Controllers;

use Plenty\Plugin\Controller;
use Plenty\Plugin\Templates\Twig;

class AccessibilityToolsController extends Controller
{
    /**
     * @param Twig $twig
     * @return string
     */
    public function getHelloWorldPage(Twig $twig):string
    {
        return $twig->render('AccessibilityTools::Index');
    }
}