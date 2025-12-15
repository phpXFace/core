<?php
namespace src\phpXFace\development;

use phpXFace\core\lib\delegate\PXFController;
use phpXFace\development\ControllerTest;
use phpXFace\core\lib\annotations\PXF_DI as PXF_DI;
use phpXFace\core\lib\annotations\PXF_Event as PXF_Event;

/**
 * @author      C.Pergande
 * @package     phpXFace\development
 * @copyright   Copyright(c) 2013 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ControllerInjection implements PXFController{

	public function init(){}

	/**
	 * @PXF_DI("phpXFace\development\ControllerTest")
	 * @var ControllerTest
	 */
	private $testDi = null;

	/**
	 * @return ControllerTest
	 */
	public function getTestDi() {
		return $this->testDi;
	}

	/**
	 * @PXF_Event("ControllerInjectionEvent")
	 */
	public function testEvent(){

	}
} 
