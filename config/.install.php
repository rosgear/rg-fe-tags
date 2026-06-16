<?php
/**
 * Этот файл является частью модуля веб-приложения RosGear.
 * 
 * Файл конфигурации установки модуля.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

return [
    'use'         => FRONTEND,
    'id'          => 'rg.fe.tags',
    'name'        => 'Site article tags',
    'description' => 'Displaying articles on the site in accordance with a specified tag',
    'namespace'   => 'Rg\Frontend\Tags',
    'path'        => '/rg/rg.fe.tags',
    'route'       => 'tags', // использует BACKEND
    'routes'      => [
        [
            'use'     => FRONTEND,
            'type'    => 'parts',
            'options' => [
                'module' => 'rg.fe.tags',
                'route'  => 'tag',
                'size'   => 2,
                'assign' => ['slug' => 1]
            ]
        ],
        [
            'use'     => BACKEND,
            'type'    => 'crudSegments',
            'options' => [
                'module' => 'rg.fe.tags',
                'route'  => 'tags',
                'prefix' => BACKEND
            ]
        ]
    ],
    'locales'     => ['ru_RU', 'en_GB'],
    'permissions' => ['info'],
    'events'      => [],
    'required'    => [
        ['php', 'version' => '8.2'],
        ['app', 'code' => 'RG CMS']
    ]
];
