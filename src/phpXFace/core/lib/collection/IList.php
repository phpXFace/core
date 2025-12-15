<?php
namespace phpXFace\core\lib\collection;

/**
 * Represents a contract for a list-like data structure that supports iteration,
 * counting, and common list operations.
 */
interface IList extends \Countable, \Iterator {

	/**
	 * Add an element to the list
	 *
	 * @param $value
	 * @return mixed
	 */
	public function add( $value );

	/**
	 * Check if list is empty
	 *
	 * @return boolean
	 */
	public function isEmpty(): bool;

	/**
	 * Check if the list contains the give value
	 *
	 * @param string $value
	 * @return boolean
	 */
	public function contains(string $value ): bool;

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
}


