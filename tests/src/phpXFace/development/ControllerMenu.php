<?php
namespace phpXFace\development;

use phpXFace\core\lib\annotations\PXF as PXF;
use phpXFace\core\lib\collection\Map;
use phpXFace\core\lib\delegate\PXFController;
use phpXFace\core\ui\viewport\layout\Pane;
use phpXFace\core\ui\viewport\shape\Text;

/**
 * @author      C.Pergande
 * @package     phpXFace\development
 * @copyright   Copyright(c) 2013 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ControllerMenu implements PXFController{
    
    /**
     * @PXF("2bdsidebarHeader")
     * @var Pane
     */
    private $nestedElTest = null;
    
    public function init() {
        $this->nestedElTest->getProperties()->addClass("Es funzt");
    }

}

?>
