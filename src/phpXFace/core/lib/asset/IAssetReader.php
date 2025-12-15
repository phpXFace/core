<?php
namespace phpXFace\core\lib\asset;

/**
 * Interface defining methods for reading and managing asset files such as stylesheets and JavaScript files.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\asset
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IAssetReader {

	/**
	 * Get style sheet content
	 *
	 * @param string $styleSheetName
	 * @return string
	 */
	public function getStyleSheetContent( $styleSheetName );

	/**
	 * Get the content of a javascript file
	 *
	 * @param string $javascriptName
	 * @return string
	 */
	public function getJavascriptContent( $javascriptName );

	/**
	 * Set compressed option
	 *
	 * @param boolean $commpressed
	 */
	public function setCommpressed( $commpressed );

	/**
	 * Set miinified option
	 *
	 * @param boolean $minified
	 */
	public function setMinified( $minified );

	/**
	 * Get the theme css style path
	 *
	 * @param string $styleSheetName
	 * @return string
	 */
	public function getThemedCssPath( $styleSheetName );

	/**
	 * Get the resource path
	 *
	 * @param string $namespace
	 * @return string
	 */
	public function getResourcePath( $namespace, $resourceOrigin );

	/**
	 * Copies all style sheets to the public css directory
	 *
	 * @return void
	 */
	public function copyCssToPublicPath();

	/**
	 * Copies all javascript file to the public js directory
	 *
	 * @return void
	 */
	public function copyJsToPublicPath();

} 
