<?php
namespace phpXFace\core\lib\configuration;

use phpXFace\core\lib\collection\HashMap;
use phpXFace\core\lib\di\InjectionSingelton;
use phpXFace\core\lib\resources\IResources;
use phpXFace\core\lib\configuration\ConfigurationLoader;

class ConfigurationLoaderTest extends \PHPUnit_Framework_TestCase {

	/**
	 * @var IConfigurationLoader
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
		$this->object = new ConfigurationLoader();
		$injector = InjectionSingelton::getInstance();
		$this->resources = $injector->getClassInstance( "\\phpXFace\\core\\lib\\resources\\Resources" );
	}

	/**
	 * Tears down the fixture, for example, closes a network connection.
	 * This method is called after a test is executed.
	 */
	protected function tearDown() { }

	/**
	 * @covers phpXFace\core\lib\configuration\ConfigurationLoader::isConfigPathRegistered
	 */
	public function testConfigDirNotRegistered() {
		$configDir = '/var/www/project/test/config/';
		$this->assertFalse( $this->object->isConfigPathRegistered( $configDir ) );
	}

	/**
	 * @covers phpXFace\core\lib\configuration\ConfigurationLoader::registerConfigDir
	 */
	public function testRegisterConfigDir() {
		$configDir = '/var/www/project/test/config/';
		$this->object->registerConfigDir( $configDir );
		$result = $this->resources->get( IResources::RESOURCE_TYPE_CONFIG_DIR );
		$this->assertTrue( $result->containsKey( base64_encode( $configDir ) ) );
	}

	/**
	 * @covers phpXFace\core\lib\configuration\ConfigurationLoader::isConfigPathRegistered
	 */
	public function testConfigDirRegistered() {
		$configDir = '/var/www/project/test/config/';
		$this->assertTrue( $this->object->isConfigPathRegistered( $configDir ) );
	}

	/**
	 * covers phpXFace\core\lib\configuration\ConfigurationLoader::getConfigByNamespace
	 */
	public function testGetConfigByNamespaceIsEmpty() {
		$this->assertNull( $this->object->getConfigByNamespace( 'app' ) );
	}

	/**
	 * @covers phpXFace\core\lib\configuration\ConfigurationLoader::registerConfigNamespace
	 * @covers phpXFace\core\lib\configuration\ConfigurationLoader::getConfigByNamespace
	 */
	public function testGetConfigByNamespace() {
		$this->object->registerConfigNamespace( 'app' );
		$this->assertInstanceOf( 'phpXFace\core\lib\collection\Map', $this->object->getConfigByNamespace( 'app' ) );
	}

	/**
	 * @covers phpXFace\core\lib\configuration\ConfigurationLoader::getAllConfigFilesFromDirectory
	 */
	public function testGetAllConfigFilesFromDirectory() {
		$result = $this->object->getAllConfigFilesFromDirectory( __DIR__ . '/../../../testConfigs/' );
		$this->assertInstanceOf( 'phpXFace\core\lib\collection\IList', $result );
		$this->assertGreaterThan( 0, $result->count() );
	}

	/**
	 * @covers phpXFace\core\lib\configuration\ConfigurationLoader::parseConfig
	 */
	public function testParseConfig() {
		$result = $this->object->parseConfig( __DIR__ . '/../../../testConfigs/applications.ini' );
		$this->assertInstanceOf( 'phpXFace\core\lib\collection\Map', $result );
		$this->assertGreaterThan( 0, $result->count() );
		$this->assertTrue( $result->containsKey( 'app' ) );
		$this->assertFalse( $result->containsKey( 'fake' ) );
		$this->assertTrue( $result->get( 'app' )->containsKey( 'name' ) );
	}

}
