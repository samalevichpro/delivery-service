<?php

( new \Dotenv\Dotenv(__DIR__ . '/..'))->load();
$params = require __DIR__ . '/params.php';
$db_eds = require __DIR__ . '/db_eds.php';
$db_pb = require __DIR__ . '/db_pb.php';

$config = [
    'id' => 'DeliveryService',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'components' => [
        'assetManager' => [
            'class' => 'yii\web\AssetManager',
            'bundles' => [
                'yii\web\JqueryAsset' => [
                    'js' => [
                        'jquery.min.js',
                    ],
                ],
                'yii\bootstrap\BootstrapAsset' => [
                    'css' => [
                        'css/bootstrap.min.css',
                    ],
                ],
                'yii\bootstrap\BootstrapPluginAsset' => [
                    'js' => [
                        'js/bootstrap.min.js',
                    ],
                ],
            ],
        ],
        'request' => [
            'baseurl' => '',
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => md5('delivery-service-2019'),
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
            'enableSession' => true
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'app-delivery-service',
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
//        'mailer' => [
//            'class' => 'yii\swiftmailer\Mailer',
//            // send all mails to a file by default. You have to set
//            // 'useFileTransport' to false and configure a transport
//            // for the mailer to send real emails.
//            'useFileTransport' => true,
//        ],
        'log' => [
            'traceLevel' => getenv('YII_DEBUG') ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db_eds' => $db_eds,
        'db_pb' => $db_pb,
        /*
          'urlManager' => [
          'enablePrettyUrl' => true,
          'showScriptName' => false,
          'rules' => [
          ],
          ],
         */
        'urlManager' => [
            'class' => 'codemix\localeurls\UrlManager',
            'languages' => ['ru', 'ua', 'en'],
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableLanguageDetection' => false,
            'enableDefaultLanguageUrlCode' => true,
            'rules' => [
//                '<language>/address' => 'address/index',
                '<access_token>/<controller>/<action>/<user_id>/<city_ref>/<warehouse_ref>/<order_type>/<order_id>' => 'np/address',
                '<access_token>/<controller>/<action>/<user_id>/<city_ref>' => 'np/warehouses',
                '<access_token>/<controller>/<action>/<user_id>' => 'np/cities',
                '<access_token>/<controller>/<action>' => '<controller>/<action>',
            ]
        ],
    ],
    'language' => 'ru', // <- here!
    'params' => $params,
];

//if (YII_ENV_DEV) {
if (getenv('YII_ENV_DEV')) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        'allowedIPs' => ['127.0.0.1', '172.24.0.1', '::1', '*'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        'allowedIPs' => ['127.0.0.1', '172.24.0.1', '::1', '*'],
    ];
}

return $config;
