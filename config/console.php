<?php

( new \Dotenv\Dotenv(__DIR__ . '/..'))->load();
$params = require __DIR__ . '/params.php';
$db_eds = require __DIR__ . '/db_eds.php';
$db_pb = require __DIR__ . '/db_pb.php';


$config = [
    'id' => 'basic-console',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'app\commands',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
        '@tests' => '@app/tests',
    ],
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
//        'db' => $db,
        'db_eds' => $db_eds,
        'db_pb' => $db_pb,
    ],
    'language' => 'ru', // <- here!
    'params' => $params,
//    'controllerMap' => [
//        'fixture' => [// Fixture generation command line.
//            'class' => 'yii\faker\FixtureController',
//        ],
//    ],
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
    ];
}

return $config;
