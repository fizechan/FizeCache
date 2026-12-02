<?php

namespace Tests;

use Fize\Cache\CacheSingleton;
use PHPUnit\Framework\TestCase;

class TestCache extends TestCase
{

    public function __construct($name = null, array $data = [], $dataName = '')
    {
        parent::__construct($name, $data, $dataName);
        $handler = 'File';
        new CacheSingleton($handler);
    }

    public function test__construct()
    {
        $handler = 'File';
        $config = [
            'path' => dirname(__DIR__) . '/data/cache',
        ];
        new CacheSingleton($handler, $config);
        self::assertTrue(true);
    }

    public function testGet()
    {
        $result = CacheSingleton::set('cfz', 'hello world!');
        self::assertTrue($result);

        $cache1 = CacheSingleton::get('cfz');
        var_dump($cache1);
        self::assertEquals('hello world!', $cache1);
    }

    public function testSet()
    {
        CacheSingleton::set('cfz', '我想在里面填什么都可以', 100);
        $cache1 = CacheSingleton::get('cfz');
        var_dump($cache1);
        self::assertEquals('我想在里面填什么都可以', $cache1);

        CacheSingleton::set('cfz2', '我想在里面填什么都可以2');
        $cache2 = CacheSingleton::get('cfz2');
        var_dump($cache2);
        self::assertEquals('我想在里面填什么都可以2', $cache2);
    }

    public function testDelete()
    {
        CacheSingleton::set('cfz', '我想在里面填什么都可以');
        CacheSingleton::delete('cfz');
        $cache1 = CacheSingleton::get('cfz');
        var_dump($cache1);
        self::assertNull($cache1);
    }

    public function testClear()
    {
        $result = CacheSingleton::clear();
        self::assertTrue($result);
    }

    public function testGetMultiple()
    {
        $values = CacheSingleton::getMultiple(['cfz', 'cfz2', 'cfz3'], '110');
        var_dump($values);
        self::assertEquals('我想在里面填什么都可以', $values['cfz']);
        self::assertEquals('我想在里面填什么都可以2', $values['cfz2']);
        self::assertEquals('110', $values['cfz3']);
        self::assertIsNotInt($values['cfz3']);
    }

    public function testSetMultiple()
    {
        $map = [
            'cfz5' => '我想在里面填什么都可以5',
            'cfz6' => [1, 2, 3, 4, '哈哈哈']
        ];
        $result = CacheSingleton::setMultiple($map);
        self::assertTrue($result);
    }

    public function testDeleteMultiple()
    {
        $keys = ['cfz1', 'cfz2', 'cfz3', 'cfz4', 'cfz5', 'cfz6'];
        $result = CacheSingleton::deleteMultiple($keys);
        self::assertTrue($result);
    }

    public function testHas()
    {
        CacheSingleton::delete('cfz1');
        $has1 = CacheSingleton::has('cfz1');
        var_dump($has1);
        self::assertFalse($has1);

        CacheSingleton::set('cfz1', 'hello world2!');
        $has2 = CacheSingleton::has('cfz1');
        var_dump($has2);
        self::assertTrue($has2);
    }

    public function testGc()
    {
        CacheSingleton::gc();
        self::assertTrue(true);
    }
}
