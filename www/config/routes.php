<?php
return [
    '/' => [
	    'controllerName' => 'App\Controllers\Controller',
        'method' => 'home',
        'args' => []
    ],
    '/news/' => [
        'controllerName' => 'App\Controllers\NewsController',
        'method' => 'list',
        'args' => [1]
    ],
    '#^/news/(\d+)/$#' => [
        'controllerName' => 'App\Controllers\NewsController',
        'method' => 'details',
        'args' => ['{1}']
    ], 
    '#^/news/page-(\d+)/$#' => [
        'controllerName' => 'App\Controllers\NewsController',
        'method' => 'list',
        'args' => ['{1}']
    ]
];
