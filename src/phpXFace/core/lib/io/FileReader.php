<?php
namespace phpXFace\core\lib\io;

/**
 * Represents a file reader that retrieves the content of a specified file.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\io
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class FileReader implements IFileReader {

	public function getFileContent(string $filename ): string {
		$file = null;
		if( \is_readable( $filename ) ) {
			$file = \file_get_contents( $filename );
		} else {
			throw new FileNotFoundException( "File {$filename} does not exists." );
		}
		return $file;
	}
}


