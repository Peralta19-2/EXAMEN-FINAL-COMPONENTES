<?php

return [
    'class' => \yii\db\Connection::class,
    'dsn' => 'mysql:host=192.168.100.23;port=3306;dbname=bd_perfumeria',
    'username' => 'remote_peralta',
    'password' => '12345',
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    'enableSchemaCache' => !YII_DEBUG,
    'schemaCacheDuration' => 3600,
    'schemaCache' => 'cache',
];
