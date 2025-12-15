<?php
namespace phpXFace\core\lib\collection;

/**
 * A HashMap class that extends the ArrayList class and implements the Map interface.
 *
 * This class provides functionality for managing a set of key-value pairs, with optional
 * recursive initialization for nested arrays. It includes methods for adding, retrieving,
 * and removing elements, as well as checking for the presence of keys and merging maps.
 */
class HashMap extends ArrayList implements Map {

	public function __construct( array $elements = null, $recursive = false ) {
		parent::__construct( $elements );
		if( $recursive ){
			foreach( $this->elements as $key => $value){
				if( is_array( $value ) ){
					$this->elements[ $key ] = new HashMap( $value, true );
				}
			}
		}
	}

	public function put( $key, $value ) {
		$this->elements[ $key ] = $value;
	}

	public function get( $key ) {
		return $this->elements[ $key ];
	}

	public function keySet(): ArrayList {
		return new ArrayList( \array_keys( $this->elements ) );
	}

	public function remove( $key ) {
		unset( $this->elements[ $key ] );
	}

	public function removeAll() {
		unset( $this->elements );
		$this->elements = array();
	}

	public function containsKey( $key ): bool {
		return isset( $this->elements[ $key ] );
	}

	public function merge( Map $map ) {
		$map1 = $this->toArray();
		$map2 = $map->toArray();
		$this->elements = array_replace_recursive( $map1, $map2 );

		foreach( $this->elements as $key => $value){
			if( is_array( $value ) ){
				$this->elements[ $key ] = new HashMap( $value, true );
			}
		}
	}

}


