<?php
// routes/master.php

$router->get('/',                               'Admin\MasterAuthController@showLogin');
$router->get('/admin',                          'Admin\MasterAuthController@showLogin');
$router->get('/admin/login',                    'Admin\MasterAuthController@showLogin');
$router->post('/admin/login',                   'Admin\MasterAuthController@login');
$router->get('/admin/logout',                   'Admin\MasterAuthController@logout');
$router->get('/admin/dashboard',                'Admin\DashboardController@index');

$router->get('/admin/tenants',                  'Admin\TenantController@index');
$router->get('/admin/tenants/create',           'Admin\TenantController@create');
$router->post('/admin/tenants/store',           'Admin\TenantController@store');
$router->get('/admin/tenants/{id}/edit',        'Admin\TenantController@edit');
$router->post('/admin/tenants/{id}/update',     'Admin\TenantController@update');
$router->post('/admin/tenants/{id}/delete',     'Admin\TenantController@delete');
$router->post('/admin/tenants/{id}/toggle',     'Admin\TenantController@toggleStatus');

$router->get('/admin/tenants/{id}/theme',       'Admin\ThemeController@edit');
$router->post('/admin/tenants/{id}/theme',      'Admin\ThemeController@update');
$router->post('/admin/tenants/{id}/theme/reset','Admin\ThemeController@reset');