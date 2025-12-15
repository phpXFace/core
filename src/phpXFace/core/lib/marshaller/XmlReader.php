<?php
namespace phpXFace\core\lib\marshaller;

/**
 * A class for reading and processing XML content.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\marshaller
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class XmlReader {

	/**
	 * @var string
	 */
	private $encoding = null;

	/**
	 * @var \SimpleXMLIterator
	 */
	private $buffer = null;

	/**
	 * @var string
	 */
	private $source = null;

	public function __construct() {
		$this->encoding = "UTF-8";
	}

	/**
	 * Reads the xml string and returns a SimpleXMLIterator
	 *
	 * @return \SimpleXMLIterator
	 */
	public function read() {
		$this->buffer = \simplexml_load_string( $this->getSource() );

		return $this->buffer;
	}

	/**
	 * Set xml content
	 *
	 * @param string $source
	 * @return XmlReader
	 */
	public function setSource( string $source ): XmlReader {
		$this->source = $source;

		return $this;
	}

	/**
	 * Get the xml content
	 *
	 * @return string
	 */
	protected function getSource(): ?string {
		return $this->source;
	}

	/**
	 * Get the character encoding type
	 *
	 * @return string
	 */
	protected function getEncoding(): string {
		return $this->encoding;
	}


}


