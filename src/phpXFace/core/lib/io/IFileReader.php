<?php
namespace phpXFace\core\lib\io;

/**
 * Interface for reading file content.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\io
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IFileReader {

	/**
	 * Returns the content of the given file
	 *
	 * @param string $filename
	 * @return string content of the file
	 * @throws FileNotFoundException if file does not exists
	 */
	public function getFileContent(string $filename ): string;
}


