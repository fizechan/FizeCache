<?php
require_once "../../vendor/autoload.php";

use Fize\Cache\CacheSingleton;

$config = [
    'host'    => '192.168.56.101',
    'port'    => 6379,
    'timeout' => 10,
    'expires' => null,
    'dbindex' => 15
];
new CacheSingleton('Redis', $config);

CacheSingleton::set('cfz', '我想在里面填什么都可以', 100);
$cache1 = CacheSingleton::get('cfz');
var_dump($cache1);

CacheSingleton::set('cfz2', '我想在里面填什么都可以2');
$cache2 = CacheSingleton::get('cfz2');
var_dump($cache2);
