<?php
return [
      'class' => 'yii\db\Connection',
            'dsn' => 'pgsql:host='.getenv('DB_EDS_HOST').';dbname='.getenv('DB_EDS_DBNAME'),
            'username' => getenv('DB_EDS_USERNAME'),
            'password' => getenv('DB_EDS_PASSWORD'),
            'charset' => 'utf8'
];