<?php
namespace phpXFace\core\lib\security;

/**
 * Interface for token generation functionality.
 */
interface IToken {

	/**
	 * Generate unique hex openssl random pseudo bytes
	 *
	 * @param $length
	 * @return string
	 */
	public function generate( $length ): string;
} 
