<?php
namespace phpXFace\core\lib\delegate;

use phpXFace\core\lib\collection\Map;

/**
 * Interface IParameterObjectInvoker
 *
 * Provides methods to invoke a parameter object and set its values.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IParameterObjectInvoker {

	/**
	 * Invoke the parameter object and return its instance with set values.
	 *
	 * @param string $parameterObjectTypeName
	 * @return mixed
	 * @throws ParameterObjectNotFoundException
	 */
	public function invoke(string $parameterObjectTypeName );

	/**
	 * Set the parameter values
	 *
	 * @param Map $parameterValues
	 */
	public function setParameterValues( Map $parameterValues );
}


