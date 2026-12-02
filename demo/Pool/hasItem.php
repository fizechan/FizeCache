<?php
require_once "../../vendor/autoload.php";

use Fize\Cache\PoolSingleton;

$handler = 'File';
$config = [
    'path' => __DIR__ . '/../temp',
];
new PoolSingleton($handler, $config);

if (PoolSingleton::hasItem('cfz')) {
    $item = PoolSingleton::getItem('cfz');
    $hit = $item->isHit();  // true
    var_dump($item->get());
}
