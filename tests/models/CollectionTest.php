<?php

use PHPUnit\Framework\TestCase as PHPUnit;
use Esensi\Core\Models\Collection;

/**
 * Tests for the Collection class
 *
 */
class CollectionTest extends PHPUnit {

    private string $multipleString;
    private array $expectedMultipleStringArray;
    private array $array;
    private array $skippedInputs;
    private string $skippedInputs2;

    /**
     * Setup and prepare for the tests.
     */
    public function setUp(): void
    {
        $this->multipleString = ',1,2,3,4,5,0,';
        $this->expectedMultipleStringArray = ['1', '2', '3', '4', '5', '0'];

        $this->array = ['1', '2', 3, true, false, 'blabla', 0, 0.0, '0'];

        $this->skippedInputs = [' ', '   ', null];
        $this->skippedInputs2 = ' ,    ,';
    }

    public function testParseMixedReturnsCollectionForSingleValue()
    {
        foreach ($this->array as $elem) {
            $collection = Collection::parseMixed($elem);
            $this->assertInstanceOf('Esensi\Core\Models\Collection', $collection);
            $this->assertEquals([$elem], $collection->all());
        }
    }

    public function testParseMixedReturnsCollectionForDelimitedString()
    {
        $collection = Collection::parseMixed($this->multipleString);
        $this->assertInstanceOf('Esensi\Core\Models\Collection', $collection);
        $this->assertEquals($this->expectedMultipleStringArray, $collection->all());
    }

    public function testParseMixedReturnsCollectionForArray()
    {
        $collection = Collection::parseMixed($this->array);
        $this->assertInstanceOf('Esensi\Core\Models\Collection', $collection);
        $this->assertEquals($this->array, $collection->all());
    }

    public function testParseMixedReturnsEmptyCollectionForEmptyValue()
    {
        $collection = Collection::parseMixed('');
        $this->assertInstanceOf('Esensi\Core\Models\Collection', $collection);
        $this->assertTrue($collection->isEmpty());
    }

    public function testParseMixedReturnsEmptyCollectionForEmptyArray()
    {
        $collection = Collection::parseMixed([]);
        $this->assertInstanceOf('Esensi\Core\Models\Collection', $collection);
        $this->assertTrue($collection->isEmpty());
    }

    public function testParseMixedIgnoresEmptyValues()
    {
        $collection = Collection::parseMixed($this->skippedInputs);
        $this->assertInstanceOf('Esensi\Core\Models\Collection', $collection);
        $this->assertTrue($collection->isEmpty());

        $collection = Collection::parseMixed($this->skippedInputs2);
        $this->assertInstanceOf('Esensi\Core\Models\Collection', $collection);
        $this->assertTrue($collection->isEmpty());
    }

}
