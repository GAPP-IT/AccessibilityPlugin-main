<?php

namespace AccessibilityTools\Providers;

use Plenty\Plugin\RouteServiceProvider;
use Plenty\Plugin\Routing\Router;

/**
 * Class AccessibilityToolsRouteServiceProvider
 * @package AccessibilityTools\Providers
 */
class AccessibilityToolsRouteServiceProvider extends RouteServiceProvider
{
    /**
     * @param Router $router
     */
    public function map(Router $router)
    {
        $router->get('hello-world','AccessibilityTools\Controllers\AccessibilityToolsController@getHelloWorldPage');
    }
}