<?php
namespace phpXFace\core\lib\collection;

class HashMapTest extends \PHPUnit_Framework_TestCase {

	/**
	 * @var Map
	 */
	protected $object;

	/**
	 * Sets up the fixture, for example, opens a network connection.
	 * This method is called before a test is executed.
	 */
	protected function setUp() {
		$this->object = new HashMap();
	}

	/**
	 * @covers phpXFace\core\lib\collection\HashMap::containsKey
	 */
	public function testNotContainsKey(){
		$this->assertFalse( $this->object->containsKey( '123' ) );
	}

	/**
	 * @covers phpXFace\core\lib\collection\HashMap::put
	 * @covers phpXFace\core\lib\collection\HashMap::containsKey
	 */
	public function testPut(){
		$this->object->put('123', "value");
		$this->assertTrue( $this->object->containsKey( '123' ) );
	}

	/**
	 * @covers phpXFace\core\lib\collection\HashMap::get
	 */
	public function testGet(){
		$this->object->put('123', "value");
		$this->assertEquals( 'value', $this->object->get( '123' ) );
	}

	/**
	 * @covers phpXFace\core\lib\collection\HashMap::remove
	 * @covers phpXFace\core\lib\collection\HashMap::containsKey
	 */
	public function testRemove(){
		$this->object->put('123', "value");
		$this->assertTrue( $this->object->containsKey( '123' ) );
		$this->object->remove('123');
		$this->assertFalse( $this->object->containsKey( '123' ) );
	}

	/**
	 * @covers phpXFace\core\lib\collection\HashMap::put
	 * @covers phpXFace\core\lib\collection\HashMap::merge
	 * @covers phpXFace\core\lib\collection\HashMap::containsKey
	 */
	public function testMerge(){
		$this->object->put( 'K123', 'value_1' );
		$map2 = new HashMap();
		$map2->put( 'K321', 'value_2' );
		$this->object->merge( $map2 );
		$this->assertTrue( $this->object->containsKey( 'K123' ) );
		$this->assertTrue( $this->object->containsKey( 'K321' ) );
	}

	/**
	 * @covers phpXFace\core\lib\collection\HashMap::toArray
	 */
	public function testToArray(){
		$this->assertTrue( is_array( $this->object->toArray() ) );
	}

	/**
	 * @covers phpXFace\core\lib\collection\HashMap::removeAll
	 * @covers phpXFace\core\lib\collection\HashMap::count
	 */
	public function testRemoveAll(){
		$this->object->removeAll();
		$this->assertEquals( 0,  $this->object->count() );
	}


}
