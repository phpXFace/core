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
class Controller implements PXFController{
    
    /**
     * @PXF("sidebarHeader")
     * @var Pane
     */
    private $sidebarHeader = null;
    
    /**
     * @PXF("infoLoader")
     * @var Pane
     */
    private $infoLoader = null;
    
    /**
     * 
     * @var Map
     */
    private $resourceBundle = null;
    
    /**
     * @PXF("anotherText")
     * @var Text
     */
    private $anotherText = null;
    
    public function init() {
        $this->sidebarHeader->getProperties()->addClass("Whatever");
        $this->addLine();
        $this->anotherText->setText("Hello");
    }
    
    /**
     * @PXF_Event("custom.addList")
     */
    public function handleButtonAction(){
        
    }
    
    private function addLine(){
        $text = new Pane();
        $text->getProperties()->addClass("test123");
        $this->sidebarHeader->add( $text );
    }

}

?>
