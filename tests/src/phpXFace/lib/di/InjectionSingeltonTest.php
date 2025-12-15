<?php
namespace phpXFace\lib\di;

use phpXFace\core\lib\di\DependencyInjectionContainer;
use phpXFace\core\lib\di\InjectionSingelton;
use phpXFace\core\lib\eventdispatcher\EventDispatcher;
use phpXFace\development\ControllerTest;
use src\phpXFace\development\ControllerInjection;

require_once(__DIR__.'/../../development/ControllerInjection.php');
require_once(__DIR__.'/../../development/ControllerTest.php');

class InjectionSingeltonTest extends \PHPUnit_Framework_TestCase {

	/**
	 * @var InjectionSingelton
	 */
	protected $object;

	/**
	 * Sets up the fixture, for example, opens a network connection.
	 * This method is called before a test is executed.
	 */
	protected function setUp() {
		$this->object = InjectionSingelton::getInstance();
	}

	/**
	 * @covers phpXFace\core\lib\di\InjectionSingelton::getClassInstance
	 */
	public function testGetClassInstance(){
		$result = $this->object->getClassInstance( 'phpXFace\development\ControllerTest' );
		$this->assertInstanceOf( 'phpXFace\development\ControllerTest', $result );
	}

	/**
	 * @covers phpXFace\core\lib\di\InjectionSingelton::getClassInstance
	 * @expectedException \phpXFace\core\lib\di\DicNotFoundException
	 */
	public function testGetClassInstanceFailed(){
		$result = $this->object->getClassInstance( 'phpXFace\development\ControllerTestDoesNotExists' );
		$this->assertInstanceOf( 'phpXFace\development\ControllerTest', $result );
	}

	/**
	 * @covers phpXFace\core\lib\di\InjectionSingelton::invokeDI
	 * @covers phpXFace\core\lib\di\InjectionSingelton::inject
	 */
	public function testInvokeDI(){
		$this->object->invokeDI( new ControllerTest() );
		$diContainer = DependencyInjectionContainer::getInstance();
		$result = $diContainer->containerExists( 'phpXFace\development\ControllerTest' );
		$this->assertTrue( $result );
	}

	/**
	 * @covers phpXFace\core\lib\di\InjectionSingelton::invokeDI
	 */
	public function testNotInContainer(){
		$diContainer = DependencyInjectionContainer::getInstance();
		$result = $diContainer->containerExists( 'phpXFace\development\ControllerTestDoesNotExists' );
		$this->assertFalse( $result );
	}

	/**
	 * @covers phpXFace\core\lib\di\InjectionSingelton::setDiProperty
	 * @covers phpXFace\core\lib\di\InjectionSingelton::setDiProperty
	 */
	public function testInject(){
		$controllerTestClass = new ControllerInjection();
		$inject = $this->getMethod('inject');
		$inject->invokeArgs( $this->object, array( new \ReflectionClass( $controllerTestClass ), $controllerTestClass ) );
		$this->assertInstanceOf('phpXFace\development\ControllerTest', $controllerTestClass->getTestDi());
	}

	public function testEventRegister(){
		$controllerTestClass = new ControllerInjection();
		$inject = $this->getMethod('eventRegister');
		$inject->invokeArgs( $this->object, array( new \ReflectionClass( $controllerTestClass ), $controllerTestClass ) );
		$eventdispatcher = EventDispatcher::getInstance();
		$this->assertTrue($eventdispatcher->hasEvent('ControllerInjectionEvent'));
	}

	/**
	 * @covers phpXFace\core\lib\di\InjectionSingelton::eventRegister
	 */
	public function testEventRegisterFailed(){
		$controllerTestClass = new ControllerInjection();
		$inject = $this->getMethod('eventRegister');
		$inject->invokeArgs( $this->object, array( new \ReflectionClass( $controllerTestClass ), $controllerTestClass ) );
		$eventdispatcher = EventDispatcher::getInstance();
		$this->assertFalse($eventdispatcher->hasEvent('ControllerInjectionEventFailed'));
	}

	/**
	 * @covers phpXFace\core\lib\di\InjectionSingelton::getNamespaceScope
	 */
	public function testGetNamespaceScope(){
		$getNamespaceScope = $this->getMethod('getNamespaceScope');
		$result = $getNamespaceScope->invokeArgs( $this->object, array('phpxface\core\lib') );
		$this->assertEquals('phpxface', $result );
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
