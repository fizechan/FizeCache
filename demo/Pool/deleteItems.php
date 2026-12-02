<?php
require_once "../../vendor/autoload.php";

use Fize\Cache\PoolSingleton;

$handler = 'File';
$config = [
    'path' => __DIR__ . '/../temp',
];
new PoolSingleton($handler, $config);

$result = PoolSingleton::deleteItems(['cfz', 'lyp', 'unfound']);
var_dump($result);
