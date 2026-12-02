<?php
require_once "../../vendor/autoload.php";

use Fize\Cache\PoolSingleton;

$handler = 'File';
$config = [
    'path' => __DIR__ . '/../temp',
];
new PoolSingleton($handler, $config);

$item1 = PoolSingleton::getItem('item11');
$item1->set('value11');
$item1->expiresAfter(1000);

PoolSingleton::saveDeferred($item1);

$item = PoolSingleton::getItem('item11');
var_dump($item);
var_dump($item->isHit());  // true

$item2 = PoolSingleton::getItem('item22');
$item2->set('value22');
PoolSingleton::saveDeferred($item2);

// 未调用 Pool::commit() 方法前这些延迟缓存项都尚未持久化

$result = PoolSingleton::commit();
var_dump($result);
