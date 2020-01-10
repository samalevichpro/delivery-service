<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => 'pgsql:host=' . getenv('DB_PB_HOST') . ';dbname=' . getenv('DB_PB_DBNAME'),
    'username' => getenv('DB_PB_USERNAME'),
    'password' => getenv('DB_PB_PASSWORD'),
    'charset' => 'utf8'
];
