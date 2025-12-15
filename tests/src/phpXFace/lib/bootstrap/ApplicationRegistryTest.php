<?php
namespace phpXFace\core\lib\bootstrap;

use phpXFace\core\lib\configuration\ConfigurationLoader;
use phpXFace\core\lib\bootstrap\ApplicationRegistry;
use phpXFace\core\lib\di\InjectionSingelton;
use phpXFace\core\lib\resources\IResources;
use phpXFace\core\lib\resources\Resources;

class ApplicationRegistryTest extends \PHPUnit_Framework_TestCase {

	/**
	 * @var ApplicationRegistry
	 */
	protected $object;

	/**
	 * @var IResources
	 */
	protected $resources;

	/**
	 * Sets up the fixture, for example, opens a network connection.
	 * This method is called before a test is executed.
	 */
	protected function setUp() {
		$this->object    = new ApplicationRegistry();
		$injector        = InjectionSingelton::getInstance();
		$this->resources = $injector->getClassInstance( "\\phpXFace\\core\\lib\\resources\\Resources" );
	}

	/**
	 * Tears down the fixture, for example, closes a network connection.
	 * This method is called after a test is executed.
	 */
	protected function tearDown() {}

	/**
	 * @covers::getAll
	 * @expectedException \phpXFace\core\lib\bootstrap\ApplicationRegistryResourceEmptyException
	 */
	public function testGetAllException(){
		$this->object->getAll();
	}

	/**
	 * @covers phpXFace\core\lib\bootstrap\ApplicationRegistry::registerApplications
	 */
	public function testRegisterApplication(){
		$configLoader = new ConfigurationLoader();
		$this->object->registerApplications( $configLoader->parseConfig( __DIR__.'/../../../testConfigs/applications.ini' ) );
	}

	/**
	 * @covers phpXFace\core\lib\bootstrap\ApplicationRegistry::getAll
	 */
	public function testGetAll(){
		$result = $this->object->getAll();
		$this->assertInstanceOf( 'phpXFace\core\lib\collection\Map', $result );
		$this->assertTrue( $result->containsKey( 'app' ) );
		$this->assertTrue( $result->containsKey( 'phpXFace' ) );
		$this->assertTrue( $result->get( 'phpXFace' )->containsKey( 'src' ) );
	}

}
