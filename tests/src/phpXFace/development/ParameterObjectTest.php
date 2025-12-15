<?php
namespace phpXFace\development;

/**
 * @author      C.Pergande
 * @package     phpXFace\development
 * @copyright   Copyright(c) 2013 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ParameterObjectTest {
    
    private $firstName = null;
    
    private $lastName = null;
    
    public function getFirstName() {
        return $this->firstName;
    }

    public function getLastName() {
        return $this->lastName;
    }

    public function setFirstName( $firstName ) {
        $this->firstName = $firstName;
    }

    public function setLastName( $lastName ) {
        $this->lastName = $lastName;
    }

}

?>
