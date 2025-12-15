<?php
namespace phpXFace\core\lib\cache;

/**
 * Interface ICache
 *
 * Represents a caching interface that extends the functionality provided by the Doctrine\Common\Cache\Cache interface.
 * It defines constants for commonly used caching mechanisms.
 *
 * Constants:
 * - APC_CACHE: Represents the APC caching mechanism.
 * - APCU_CACHE: Represents the APCu caching mechanism.
 * - ARRAY_CACHE: Represents an array-based caching mechanism.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\cache
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface ICache extends \Doctrine\Common\Cache\Cache {

	const APC_CACHE = 'apc';
	const APCU_CACHE = 'apcu';
	const ARRAY_CACHE = 'array';
}
