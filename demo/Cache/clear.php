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

CacheSingleton::clear();  //cache 被清空
