<?php
namespace phpXFace\core\lib\security;

/**
 * Class Token
 *
 * Provides functionality for generating random tokens consisting of alphanumeric characters.
 * Implements the IToken interface.
 */
class Token implements IToken{

	public function generate( $length ): string {
		$token = '';
		$alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$alphabet.= 'abcdefghijklmnopqrstuvwxyz';
		$alphabet.= '0123456789';

		for( $i = 0; $i < $length; $i++ ){
			$token .= $alphabet[ $this->cryptToken( 0, strlen( $alphabet ) ) ];
		}

		return $token;
	}

	private function cryptToken( $min, $max ){
		$range = $max - $min;

		if ($range < 0){
			return $min;
		}

		$log 	= log( $range, 2 );
		$bytes 	= (int) ( $log / 8 ) + 1;
		$bits 	= (int) $log + 1;
		$filter = (int) ( 1 << $bits ) - 1;

		do {
			$rand = hexdec( bin2hex( openssl_random_pseudo_bytes( $bytes ) ) );
			$rand&= $filter;
		} while( $rand >= $range );

		return $min + $rand;
	}

} 
