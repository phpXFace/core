<?php
namespace phpXFace\core\lib\bootstrap;

/**
 * Interface IBootstrap
 *
 * Defines methods for registering the system, applications, and invoking application bootstraps.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\bootstrap
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IBootstrap {

	/**
	 * Register phpXface
	 *
	 * @return void
	 */
	public function registerSystem();

	/**
	 * Register applications
	 *
	 * @param string $applicationConfigPath
	 * @return void
	 */
	public function registerApplications(string $applicationConfigPath );

	/**
	 * Invokes all application bootstraps
	 *
	 * @param IApplicationRegistry $applicationRegistry
	 * @return void
	 */
	public function invokeApplicationBootstraps( IApplicationRegistry $applicationRegistry );
} 
