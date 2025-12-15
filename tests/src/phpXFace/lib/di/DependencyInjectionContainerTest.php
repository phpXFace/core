<?php
namespace phpXFace\lib\di;

use phpXFace\core\lib\di\DependencyInjectionContainer;

require_once(__DIR__.'/../../development/ControllerTest.php');

class DependencyInjectionContainerTest extends \PHPUnit_Framework_TestCase {

	/**
	 * @var DependencyInjectionContainer
	 */
	protected $object;

	/**
	 * Sets up the fixture, for example, opens a network connection.
	 * This method is called before a test is executed.
	 */
	protected function setUp() {
		$this->object = DependencyInjectionContainer::getInstance();
	}

	/**
	 * @covers phpXFace\core\lib\di\DependencyInjectionContainer::get
	 * @covers phpXFace\core\lib\di\DependencyInjectionContainer::add
	 */
	public function testGet(){
		$result = $this->object->get( 'phpXFace\development\ControllerTest' );
		$this->assertInstanceOf( 'phpXFace\development\ControllerTest', $result );
	}

	/**
	 * @covers phpXFace\core\lib\di\DependencyInjectionContainer::add
	 * @covers phpXFace\core\lib\di\DependencyInjectionContainer::containerExists
	 */
	public function testContainerExists(){
		$add = $this->getMethod('add');
		$add->invokeArgs( $this->object, array( 'phpXFace\development\ControllerTest' ) );
		$result = $this->object->containerExists( 'phpXFace\development\ControllerTest' );
		$this->assertTrue( $result );
	}

	/**
	 * @covers phpXFace\core\lib\di\DependencyInjectionContainer::containerExists
	 */
	public function testContainerNotExists(){
		$result = $this->object->containerExists( 'phpXFace\development\ControllerTestNotExists' );
		$this->assertFalse( $result );
	}

	/**
	 * @expectedException \phpXFace\core\lib\di\DicNotFoundException
	 */
	public function testAddFailed(){
		$add = $this->getMethod('add');
		$add->invokeArgs( $this->object, array( 'phpXFace\development\ControllerTestNotExists' ) );
	}

	/**
	 * @covers phpXFace\core\lib\di\DependencyInjectionContainer::add
	 * @covers phpXFace\core\lib\di\DependencyInjectionContainer::containerExists
	 * @covers phpXFace\core\lib\di\DependencyInjectionContainer::clear
	 */
	public function testClear(){
		$add = $this->getMethod('add');
		$add->invokeArgs( $this->object, array( 'phpXFace\development\ControllerTest' ) );

		$result1 = $this->object->containerExists( 'phpXFace\development\ControllerTest' );
		$this->assertTrue( $result1 );

		$this->object->clear();
		$result2 = $this->object->containerExists( 'phpXFace\development\ControllerTest' );
		$this->assertFalse( $result2 );
	}

	/**
	 * Test protected and private methods
	 *
	 * @param string $name
	 * @return \ReflectionMethod
	 */
	protected function getMethod($name) {
		$class = new \ReflectionClass(get_class($this->object));
		$method = $class->getMethod($name);
		$method->setAccessible(true);
		return $method;
	}

}
