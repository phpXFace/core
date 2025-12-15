<?php
namespace phpXFace\core\lib\collection;

/**
 * Represents a collection of elements stored in an array structure.
 * Provides methods for adding, iterating, and querying elements, as well as
 * converting the collection to different representations.
 */
class ArrayList implements IList {

	/**
	 * @var array
	 */
	protected $elements = array();

	public function __construct( array $elements = null ) {
		if( $elements !== null ) {
			$this->elements = $elements;
		}
	}

	public function add( $value ) {
		array_push( $this->elements, $value );
	}

	public function count(): int {
		return \count( $this->elements );
	}

	public function current() {
		return \current( $this->elements );
	}

	public function key() {
		return \key( $this->elements );
	}

	public function next() {
		return \next( $this->elements );
	}

	public function rewind() {
		\reset( $this->elements );
	}

	public function valid(): bool {
		return $this->current() !== false;
	}

	public function isEmpty(): bool {
		return !(bool)$this->elements;
	}

	public function contains(string $value ): bool {
		return in_array( $value, $this->elements, true );
	}

	public function toArray(): array {
		$immutableElement = [];
		foreach( $this->elements as $key => $value ) {
			if( $value instanceof ArrayList ) {
				$immutableElement[ $key ] = $value->toArray();
			}else{
				$immutableElement[ $key ] = $value;
			}
		}
		return $immutableElement;
	}

	public function toJson(): string {
		return json_encode( $this->toArray(), true );
	}

}


