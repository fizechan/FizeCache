<?php
require_once "../../vendor/autoload.php";

use Fize\Cache\PoolSingleton;

$handler = 'File';
$config = [
    'path' => __DIR__ . '/../temp',
];
new PoolSingleton($handler, $config);

$item = PoolSingleton::getItem('key');
$item->set('value to save');
$result = PoolSingleton::save($item);
var_dump($result);
