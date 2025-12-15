<?php
namespace src\phpXFace\lib\asset;

use phpXFace\core\lib\asset\AssetReader;

class AssetReaderTest extends \PHPUnit_Framework_TestCase {

	/**
	 * @var AssetReader
	 */
	protected $object;

	/**
	 * Sets up the fixture, for example, opens a network connection.
	 * This method is called before a test is executed.
	 */
	protected function setUp() {
		$this->object = new AssetReader();
	}

	/**
	 * Tears down the fixture, for example, closes a network connection.
	 * This method is called after a test is executed.
	 */
	protected function tearDown() {}

	/**
	 * @covers phpXFace\core\lib\asset\AssetReader::getStyleSheetContent
	 */
	public function testGetStyleSheetContent(){
		$testStyleSheetPath = realpath(__DIR__."/../../development")."/style.css";
		$result = $this->object->getStyleSheetContent( $testStyleSheetPath );
		$this->assertContains( ".test{margin: 5px}", $result );
	}

	/**
	 * @covers phpXFace\core\lib\asset\AssetReader::getJavascriptContent
	 */
	public function testGetJavascriptContent(){
		$testJavascriptPath = realpath(__DIR__."/../../development")."/test.js";
		$result = $this->object->getJavascriptContent( $testJavascriptPath );
		$this->assertContains( "function test(){}", $result );
	}

	/**
	 * @covers phpXFace\core\lib\asset\AssetReader::getThemedCssPath
	 */
	public function testGetThemedCssPath(){
		$testThemedPath = realpath(__DIR__."/../../development").'/{$theme}/style.css';
		$result = $this->object->getThemedCssPath($testThemedPath);
		$this->assertContains( '/development/bootstrap3/style.css', $result );
	}

	/**
	 * @covers phpXFace\core\lib\asset\AssetReader::getResourcePath
	 */
	public function testGetResourcePath(){
		$result = $this->object->getResourcePath('phpxface', '{$vendor}/core');
		$this->assertContains( 'phpxface/core', $result );
	}
}
