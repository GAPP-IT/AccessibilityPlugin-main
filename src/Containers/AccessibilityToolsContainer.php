<?php

namespace AccessibilityTools\Containers;

use Plenty\Plugin\Templates\Twig;
    
class AccessibilityToolsContainer
{
    public function call(Twig $twig):string
    {
        return $twig->render('AccessibilityTools::content.AccessibilityToolbar');
    }
}