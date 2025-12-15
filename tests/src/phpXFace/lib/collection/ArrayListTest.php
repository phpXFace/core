<?php
namespace phpXFace\core\lib\collection;

class ArrayListTest extends \PHPUnit_Framework_TestCase {

	/**
	 * @var IList
	 */
	protected $object;

	/**
	 * Sets up the fixture, for example, opens a network connection.
	 * This method is called before a test is executed.
	 */
	protected function setUp() {
		$this->object = new ArrayList();
	}

	/**
	 * @covers phpXFace\core\lib\collection\ArrayList::isEmpty
	 */
	public function testIsEmpty() {
		$this->assertTrue( $this->object->isEmpty() );
	}

	/**
	 * @covers phpXFace\core\lib\collection\ArrayList::count
	 */
	public function testCountIsNotGreater() {
		$this->assertEquals( 0, $this->object->count() );
	}

	/**
	 * @covers phpXFace\core\lib\collection\ArrayList::add
	 */
	public function testAdd() {
		$this->object->add('test1');
	}

	/**
	 * @covers phpXFace\core\lib\collection\ArrayList::add
	 * @covers phpXFace\core\lib\collection\ArrayList::isEmpty
	 */
	public function testIsNotEmpty() {
		$this->object->add('test12');
		$this->assertFalse( $this->object->isEmpty() );
	}

	/**
	 * @covers phpXFace\core\lib\collection\ArrayList::add
	 * @covers phpXFace\core\lib\collection\ArrayList::count
	 */
	public function testCountIsGreater() {
		$this->object->add('test123');
		$this->object->add('test1234');
		$this->assertGreaterThan( 1, $this->object->count() );
	}
}
