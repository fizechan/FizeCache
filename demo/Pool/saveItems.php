<?php
require_once "../../vendor/autoload.php";

use Fize\Cache\PoolSingleton;

$handler = 'File';
$config = [
    'path' => __DIR__ . '/../temp',
];
new PoolSingleton($handler, $config);

$item3 = PoolSingleton::getItem('item3');
$item3->set('value3');

$item4 = PoolSingleton::getItem('item4');
$item4->set('value4');

$items = [$item3, $item4];
$result = PoolSingleton::saveItems($items);
var_dump($result);
