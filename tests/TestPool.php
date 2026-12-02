<?php

namespace Tests;

use Fize\Cache\PoolSingleton;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemInterface;

class TestPool extends TestCase
{

    public function __construct($name = null, array $data = [], $dataName = '')
    {
        parent::__construct($name, $data, $dataName);
        $handler = 'File';
        new PoolSingleton($handler);
    }

    public function test__construct()
    {
        $handler = 'File';
        $config = [
            'path' => dirname(__DIR__) . '/data/cache',
        ];
        new PoolSingleton($handler, $config);
        self::assertTrue(true);
    }

    public function testGetItem()
    {
        $item = PoolSingleton::getItem('cfz');
        var_dump($item);
        self::assertInstanceOf(CacheItemInterface::class, $item);
    }

    public function testGetItems()
    {
        $items = PoolSingleton::getItems(['cfz', 'lyp', 'unfound']);
        var_dump($items);
        self::assertIsIterable($items);
    }

    public function testHasItem()
    {
        $result = PoolSingleton::hasItem('lyp');
        self::assertTrue($result);
        $result = PoolSingleton::hasItem('unfound');
        self::assertFalse($result);
    }

    public function testClear()
    {
        $result = PoolSingleton::clear();
        self::assertTrue($result);
    }

    public function testDeleteItem()
    {
        $result = PoolSingleton::deleteItem('lyp');
        self::assertTrue($result);
        $result = PoolSingleton::deleteItem('unfound');
        self::assertTrue($result);
    }

    public function testDeleteItems()
    {
        $result = PoolSingleton::deleteItems(['cfz', 'lyp', 'unfound']);
        self::assertTrue($result);
    }

    public function testSave()
    {
        $item = PoolSingleton::getItem('lyp');
        $item->set('梁燕萍');
        $result = PoolSingleton::save($item);
        self::assertTrue($result);
    }

    public function testSaveDeferred()
    {
        $item1 = PoolSingleton::getItem('item1');
        $item1->set('value1');

        PoolSingleton::saveDeferred($item1);

        $item = PoolSingleton::getItem('item1');
        var_dump($item);
        self::assertTrue($item->isHit());
    }

    public function testCommit()
    {
        $item1 = PoolSingleton::getItem('item1');
        $item1->set('value1');
        $item1->expiresAfter(1000);

        PoolSingleton::saveDeferred($item1);

        $item = PoolSingleton::getItem('item1');
        var_dump($item);
        self::assertTrue($item->isHit());

        $item2 = PoolSingleton::getItem('item2');
        $item2->set('value2');
        PoolSingleton::saveDeferred($item2);

        $result = PoolSingleton::commit();
        self::assertTrue($result);
    }

    public function testSaveItems()
    {
        $item3 = PoolSingleton::getItem('item3');
        $item3->set('value3');

        $item4 = PoolSingleton::getItem('item4');
        $item4->set('value4');

        $items = [$item3, $item4];
        $result = PoolSingleton::saveItems($items);
        self::assertTrue($result);
    }

    public function testGc()
    {
        PoolSingleton::gc();
        self::assertTrue(true);
    }
}
