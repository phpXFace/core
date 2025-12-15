<?php
namespace phpXFace\core\lib\aggregation;

use phpXFace\core\ui\viewport\common\IComponent;

/**
 * Interface IAggregate
 *
 * Provides methods for loading and processing components, as well as clearing cached object trees.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\aggregation
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IAggregate {

	/**
	 * Loading and processing the PhpXFace.
	 *
	 * It will return a component (implements the IComponent Interface)
	 * which you can either be rendered or drawn.
	 *
	 * @param string $pxfFile
	 * @return IComponent
	 */
	public function load( $pxfFile );

	/**
	 * Removes the a cached view object tree.
	 *
	 * @param string $pxfFile
	 * @return void
	 */
	public function emptyCache( $pxfFile );
}


