<?php
namespace phpXFace\core\lib\bootstrap;

use Doctrine\Common\Annotations\AnnotationRegistry;
use phpXFace\core\lib\configuration\ConfigurationLoader;
use phpXFace\core\lib\delegate\ClassInvoker;
use phpXFace\core\lib\di\Injector;

/**
 * The Bootstrap class is responsible for initializing the application by
 * registering system configurations, loading annotations, and executing
 * application-specific bootstraps.
 *
 * It extends the Injector class and implements the IBootstrap interface.
 * This class serves as the entry point for system and application configuration.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\bootstrap
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class Bootstrap extends Injector implements IBootstrap {

	public function __construct() {
		$this->registerAnnotations();
		parent::__construct();
		$this->registerSystem();
	}

	public function registerSystem() {
		$this->loadConfigs( __NAMESPACE__, __DIR__ . '/../../../../../config/' );
	}

	public function registerApplications(string $applicationConfigPath ) {
		$applicationRegistry = new ApplicationRegistry();
		$applicationRegistry->registerApplications( $this->getConfig( realpath( $applicationConfigPath ) ) );
		$this->invokeApplicationBootstraps( $applicationRegistry );
		//needed to override system properties at the end again
		$this->registerSystem();
	}

	public function invokeApplicationBootstraps( IApplicationRegistry $applicationRegistry ) {
		$classInvoker = new ClassInvoker();
		foreach( $applicationRegistry->getAll() as $applicationNamespace => $applicationProperties ) {
			if( $applicationProperties->containsKey( 'bootstrap' ) ) {
				$bootstrapClass = $applicationNamespace . '\\' . $applicationProperties->get( 'bootstrap' );
				if( $classInvoker->isInvokable( $bootstrapClass ) ) {
					$bootstrap = $classInvoker->invoke( $bootstrapClass );
					/** @var $bootstrap BootstrapAbstract */
					$bootstrap->init();
					$this->loadConfigs( $bootstrap->getNamespace(), $bootstrap->getPropertyPath() );
				}
			}
		}
	}

	/**
	 * Processing a application config folder
	 *
	 * @param string $namespace
	 * @param string $configDir
	 */
	private function loadConfigs(string $namespace, string $configDir ) {
		$configLoader = new ConfigurationLoader();
		$configLoader->processConfigs( $configDir, $namespace );
	}

	/**
	 * Get a collection of properties from the given config file
	 *
	 * @param string $configFile
	 *
	 * @return \phpXFace\core\lib\collection\HashMap
	 */
	private function getConfig( $configFile ) {
		$configLoader = new ConfigurationLoader();
		return $configLoader->parseConfig( $configFile );
	}

	/**
	 * Register annotation classes
	 */
	private function registerAnnotations() {
		AnnotationRegistry::registerAutoloadNamespace( "phpXFace\\core\\lib\\annotations", array( __DIR__ . '/../../../../' ) );
		AnnotationRegistry::loadAnnotationClass( 'phpXFace\\core\\lib\\annotations\\PXF_DI' );
		AnnotationRegistry::loadAnnotationClass( 'phpXFace\\core\\lib\\annotations\\PXF' );
		AnnotationRegistry::loadAnnotationClass( 'phpXFace\\core\\lib\\annotations\\PXF_Property' );
		AnnotationRegistry::loadAnnotationClass( 'phpXFace\\core\\lib\\annotations\\PXF_Context' );
		AnnotationRegistry::loadAnnotationClass( 'phpXFace\\core\\lib\\annotations\\PXF_Event' );
		AnnotationRegistry::loadAnnotationClass( 'phpXFace\\core\\lib\\annotations\\PXF_GET' );
		AnnotationRegistry::loadAnnotationClass( 'phpXFace\\core\\lib\\annotations\\PXF_POST' );
		AnnotationRegistry::loadAnnotationClass( 'phpXFace\\core\\lib\\annotations\\PXF_PUT' );
		AnnotationRegistry::loadAnnotationClass( 'phpXFace\\core\\lib\\annotations\\PXF_DELETE' );
		AnnotationRegistry::loadAnnotationClass( 'phpXFace\\core\\lib\\annotations\\PXF_SCOPE' );
		AnnotationRegistry::loadAnnotationClass( 'phpXFace\\core\\lib\\annotations\\PXF_ENV' );
	}

} 
