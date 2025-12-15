<?php
namespace phpXFace\core\lib\asset;

use phpXFace\core\lib\annotations\PXF_DI as PXF_DI;
use phpXFace\core\lib\annotations\PXF_Property as PXF_Property;
use phpXFace\core\lib\di\Injector;
use phpXFace\core\lib\resources\IResources;

/**
 * Handles reading and managing asset resources such as CSS and JavaScript files.
 * Provides functionality to retrieve file contents, generate themed paths,
 * and copy assets to public directories.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\asset
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class AssetReader extends Injector implements IAssetReader {

	/**
	 * @var boolean
	 */
	private $commpressed = false;

	/**
	 * @var boolean
	 */
	private $minified = false;

	/**
	 * @PXF_Property("pxf.locations.resourceCssPathPattern")
	 * @var string
	 */
	private $cssPath = null;

	/**
	 * @PXF_Property("pxf.locations.resourceJsPathPattern")
	 * @var string
	 */
	private $jsPath = null;

	/**
	 * @PXF_Property("pxf.apperance.theme")
	 * @var string
	 */
	private $theme = null;

	/**
	 * @PXF_Property("pxf.locations.public")
	 * @var string
	 */
	private $publicFolder = null;

	/**
	 * @PXF_Property("pxf.config.cacheEnabled")
	 * @var bool
	 */
	private $isConfigCacheEnabled = false;

	/**
	 * @PXF_DI("phpXFace\core\lib\resources\Resources");
	 * @var IResources
	 */
	private $resources = null;

	public function getStyleSheetContent( $styleSheetName ) {
		$content = '';
		if( file_exists( $styleSheetName ) ) {
			$content .= file_get_contents( $styleSheetName );
		}
		return $content;
	}

	public function getJavascriptContent( $javascriptName ) {
		$content = '';
		if( file_exists( $javascriptName ) ) {
			$content .= file_get_contents( $javascriptName );
		}
		return $content;
	}

	public function setCommpressed( $commpressed ) {
		$this->commpressed = $commpressed;
	}

	public function setMinified( $minified ) {
		$this->minified = $minified;
	}

	public function getThemedCssPath( $styleSheetName ) {
		if( strstr( $styleSheetName, '{$theme}' ) ) {
			return str_replace( '{$theme}', $this->theme, $styleSheetName );
		} else {
			return $styleSheetName;
		}
	}

	public function getResourcePath( $namespace, $resourceOrigin ){
		if( strstr( $resourceOrigin, '{$vendor}' ) ) {
			return str_replace( '{$vendor}', $namespace, $resourceOrigin );
		}else{
			return $resourceOrigin;
		}
	}

	public function copyCssToPublicPath() {
		$projects = $this->resources->get( IResources::RESOURCE_TYPE_PROJECT );

		if( $this->isConfigCacheEnabled && $this->isConfigPathRegistered() ) {
			return true;
		}

		foreach( $projects as $namespace => $application ) {
			if( $application->containsKey( IResources::RESOURCE_TYPE_STYLESHEET ) && $this->resources->get( IResources::RESOURCE_TYPE_APPLICATION )->containsKey( $namespace ) ) {
				$applicationMeta = $this->resources->get( IResources::RESOURCE_TYPE_APPLICATION )->get( $namespace );
				$stylesheets = $application->get( IResources::RESOURCE_TYPE_STYLESHEET );
				if( $stylesheets->containsKey( IResources::RESOURCE_TYPE_STYLESHEET ) ) {
					foreach( $stylesheets->get( IResources::RESOURCE_TYPE_STYLESHEET ) as $stylesheet ) {
						$source = $applicationMeta->get( 'src' ) . $this->getThemedCssPath( $stylesheet );
						$target = $this->getResourcePath( strtolower( $namespace ), $this->cssPath ) . basename( $stylesheet );
						$destination = $this->publicFolder . $target;
						$this->checkAndCreateDirectory( $destination );
						$this->copyAsset( IResources::RESOURCE_TYPE_STYLESHEET, $source, $destination, $target );
					}
				}
			}
		}
	}

	public function copyJsToPublicPath() {
		$projects = $this->resources->get( IResources::RESOURCE_TYPE_PROJECT );

		if( $this->isConfigCacheEnabled && $this->isConfigPathRegistered() ) {
			return true;
		}

		foreach ( $projects as $namespace => $application ) {
			if ( $application->containsKey( IResources::RESOURCE_TYPE_JAVASCRIPT ) && $this->resources->get( IResources::RESOURCE_TYPE_APPLICATION )->containsKey( $namespace ) ) {
				$applicationMeta = $this->resources->get( IResources::RESOURCE_TYPE_APPLICATION )->get( $namespace );
				$javaScripts = $application->get( IResources::RESOURCE_TYPE_JAVASCRIPT );
				if ( $javaScripts->containsKey( IResources::RESOURCE_TYPE_JAVASCRIPT ) ) {
					foreach ( $javaScripts->get( IResources::RESOURCE_TYPE_JAVASCRIPT ) as $javascript ) {
						$source = $applicationMeta->get( 'src' ) . $javascript;
						$target = $this->getResourcePath( strtolower( $namespace ), $this->jsPath ) . basename( $javascript );
						$destination = $this->publicFolder . $target;
						$this->checkAndCreateDirectory( $destination );
						$this->copyAsset( IResources::RESOURCE_TYPE_JAVASCRIPT, $source, $destination, $target );
					}
				}
			}
		}
	}

	/**
	 * Check if directory exists otherwise create the directory
	 *
	 * @param string $directory
	 */
	private function checkAndCreateDirectory( $directory ) {
		$destination = str_replace('\\', '/', $directory);
		if( !is_dir( dirname( $destination ) ) ) {
			mkdir( dirname( $destination ), 0777, true );
		}
	}

	/**
	 * Copy asset to public directory
	 *
	 * @param string $assetType
	 * @param string $source
	 * @param string $destination
	 * @param string $target
	 */
	private function copyAsset( $assetType, $source, $destination, $target ) {
		$destination = str_replace('\\', '/', $destination);
		$target = str_replace('\\', '/', $target);
		if( copy( $source, $destination ) ) {
			$this->resources->add( $assetType, $target, $target );
		}
	}

	private function isConfigPathRegistered() {
		return $this->resources->contains( IResources::RESOURCE_TYPE_CONFIG_DIR );
	}


}
