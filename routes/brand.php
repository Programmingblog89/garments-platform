<?php
// routes/brand.php

$router->get('/{slug}',                             'Brand\HomeController@index');
$router->get('/{slug}/products',                    'Brand\ProductController@index');
$router->get('/{slug}/products/{pslug}',            'Brand\ProductController@show');

$router->get('/{slug}/register',                    'Brand\AuthController@showRegister');
$router->post('/{slug}/register',                   'Brand\AuthController@register');
$router->get('/{slug}/login',                       'Brand\AuthController@showLogin');
$router->post('/{slug}/login',                      'Brand\AuthController@login');
$router->get('/{slug}/logout',                      'Brand\AuthController@logout');

$router->get('/{slug}/cart',                        'Brand\CartController@index');
$router->post('/{slug}/cart/add',                   'Brand\CartController@add');
$router->post('/{slug}/cart/update',                'Brand\CartController@update');
$router->post('/{slug}/cart/remove',                'Brand\CartController@remove');
$router->get('/{slug}/cart/count',                  'Brand\CartController@count');

$router->get('/{slug}/checkout',                    'Brand\CheckoutController@index');
$router->post('/{slug}/checkout/place-order',       'Brand\CheckoutController@placeOrder');
$router->get('/{slug}/orders/{id}/confirmation',    'Brand\CheckoutController@confirmation');

$router->get('/{slug}/theme-css',                   'Admin\ThemeController@serveCss');