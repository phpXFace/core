<?php
namespace phpXFace\core\lib\collection;

/**
 * Interface representing a key-value mapping data structure.
 * Extends Countable and Iterator for traversing and counting elements.
 */
interface Map extends \Countable, \Iterator {

	/**
	 * Returns the value of the given key
	 *
	 * @param mixed $key
	 *
	 * @return mixed
	 */
	public function get( $key );

	/**
	 * Returns a list of keys
	 *
	 * @return IList
	 */
	public function keySet(): IList;

	/**
	 * Removes an element by the given key
	 *
	 * @param mixed $key
	 */
	public function remove( $key );

	/**
	 * Clears the map
	 */
	public function removeAll();

	/**
	 * Adding a set of key value pair
	 *
	 * @param mixed $key
	 * @param mixed $value
	 */
	public function put( $key, $value );

	/**
	 * Returns true if key could be found
	 *
	 * @param mixed $key
	 *
	 * @return boolean
	 */
	public function containsKey( $key ): bool;

	/**
	 * Merge map with another map
	 *
	 * @param Map $map
	 *
	 * @return void
	 */
	public function merge( Map $map );

	/**
	 * Returns an array
	 *
	 * NOTE: It recursively turns all objects
	 * implementing the IList into arrays respectively
	 *
	 * @return array
	 */
	public function toArray(): array;

	/**
	 * Returns a JSON string
	 *
	 * NOTE: It recursively turns all objects
	 * implementing the IList into JSON string respectively
	 *
	 * @return string
	 */
	public function toJson(): string;
	
	/**
	 * Check if list is empty
	 *
	 * @return boolean
	 */
	public function isEmpty(): bool;

}


