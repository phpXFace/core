<?php
namespace phpXFace\lib\marshaller;


use phpXFace\core\lib\marshaller\ComponentReferences;

class ComponentReferencesTest extends \PHPUnit_Framework_TestCase {

	/**
	 * @var ComponentReferences
	 */
	protected $object;

	/**
	 * Sets up the fixture, for example, opens a network connection.
	 * This method is called before a test is executed.
	 */
	protected function setUp() {
		$this->object = new ComponentReferences();
	}

	/**
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::add
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::uniqueIdentifierExists
	 */
	public function testAdd(){
		$uuid = 'HKH8989JGH';
		$componentMock = $this->getMock( 'phpXFace\core\ui\viewport\common\IComponent' );
		$this->object->add( $uuid, $componentMock );
		$result = $this->object->uniqueIdentifierExists( $uuid );
		$this->assertTrue( $result );
	}

	/**
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::add
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::uniqueIdentifierExists
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::clear
	 */
	public function testClear(){
		$uuid = 'HKH8989JGH';
		$componentMock = $this->getMock( 'phpXFace\core\ui\viewport\common\IComponent' );
		$this->object->add( $uuid, $componentMock );
		$result1 = $this->object->uniqueIdentifierExists( $uuid );
		$this->assertTrue( $result1 );
		$this->object->clear();
		$result2 = $this->object->uniqueIdentifierExists( $uuid );
		$this->assertFalse( $result2 );
	}

	/**
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::add
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::get
	 */
	public function testGet(){
		$uuid = 'HKH8989JGH';
		$componentMock = $this->getMock( 'phpXFace\core\ui\viewport\common\IComponent' );
		$this->object->add( $uuid, $componentMock );
		$result = $this->object->get( $uuid );
		$this->assertInstanceOf( 'phpXFace\core\ui\viewport\common\IComponent', $result );
	}

	/**
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::get
	 * @expectedException \phpXFace\core\lib\marshaller\ComponentReferenceNotFoundException
	 */
	public function testGetReferenceNotFound(){
		$uuid = 'HKH8989JGH';
		$this->object->get( $uuid );
	}

	/**
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::add
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::getReferences
	 */
	public function testGetReferences(){
		$uuid = 'HKH8989JGH';
		$componentMock = $this->getMock( 'phpXFace\core\ui\viewport\common\IComponent' );
		$this->object->add( $uuid, $componentMock );
		$result = $this->object->getReferences();
		$this->assertInstanceOf( 'phpXFace\core\lib\collection\Map', $result );
		$this->assertEquals( 1, $result->count() );
	}

	/**
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::add
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::uniqueIdentifierExists
	 */
	public function testUniqueIdentifierExists(){
		$uuid = 'HKH8989JGH';
		$componentMock = $this->getMock( 'phpXFace\core\ui\viewport\common\IComponent' );
		$this->object->add( $uuid, $componentMock );
		$result = $this->object->uniqueIdentifierExists( $uuid );
		$this->assertTrue($result);
	}

	/**
	 * @covers phpXFace\core\lib\marshaller\ComponentReferences::uniqueIdentifierExists
	 */
	public function testUniqueIdentifierNotExists(){
		$uuid = 'HKH8989JGH';
		$result = $this->object->uniqueIdentifierExists( $uuid );
		$this->assertFalse($result);
	}
}
