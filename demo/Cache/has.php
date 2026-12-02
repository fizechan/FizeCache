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

CacheSingleton::delete('cfz1');
$has1 = CacheSingleton::has('cfz1');
var_dump($has1);  //false

CacheSingleton::set('cfz1', 'hello world2!');
$has2 = CacheSingleton::has('cfz1');
var_dump($has2);  //true
