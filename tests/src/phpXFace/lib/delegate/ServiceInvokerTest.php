<?php
namespace phpXFace\lib\delegate;

use phpXFace\core\lib\delegate\ServiceInvoker;

require_once(__DIR__.'/../../development/ServiceTest.php');
require_once(__DIR__.'/../../development/ServiceNoInterface.php');

class ServiceInvokerTest extends \PHPUnit_Framework_TestCase {

	/**
	 * @var ServiceInvoker
	 */
	protected $object;

	/**
	 * Sets up the fixture, for example, opens a network connection.
	 * This method is called before a test is executed.
	 */
	protected function setUp() {
		$this->object = new ServiceInvoker;
	}

	/**
	 * @covers phpXFace\core\lib\delegate\ServiceInvoker::invoke
	 */
	public function testInvoke() {
		$service = $this->object->invoke("phpXFace\development\ServiceTest");
		$this->assertInstanceOf( "phpXFace\\core\\lib\\delegate\\PXFService", $service );
	}

	/**
	 * @covers phpXFace\core\lib\delegate\ServiceInvoker::invoke
	 * @expectedException \phpXFace\core\lib\delegate\ServiceNotFoundException
	 */
	public function testInvokeServiceNotFound() {
		$this->object->invoke("phpXFace\development\ServiceNotFound");
	}

	/**
	 * @covers phpXFace\core\lib\delegate\ServiceInvoker::invoke
	 * @expectedException \phpXFace\core\lib\delegate\PXFServiceNotImplementedException
	 */
	public function testInvokePXFControllerNotImplemented() {
		$this->object->invoke("phpXFace\development\ServiceNoInterface");
	}

}
