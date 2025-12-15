<?php
namespace phpXFace\core\lib\bootstrap;

/**
 * Interface for defining methods related to application metadata.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\bootstrap
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IApplicationMeta {

	/**
	 * Set the application bootstrap file location
	 *
	 * @param string $applicationBootstrap
	 * @return void
	 */
	public function setApplicationBootstrap(string $applicationBootstrap );

	/**
	 * Get the application bootstrap file location
	 *
	 * @return string
	 */
	public function getApplicationBootstrap(): string;

	/**
	 * Set the application icon file location
	 *
	 * @param string $applicationIcon
	 * @return void
	 */
	public function setApplicationIcon(string $applicationIcon );

	/**
	 * Get the application icon file location
	 *
	 * @return string
	 */
	public function getApplicationIcon(): string;

	/**
	 * Set the application name
	 *
	 * @param string $applicationName
	 * @return void
	 */
	public function setApplicationName(string $applicationName );

	/**
	 * Get the application name
	 *
	 * @return string
	 */
	public function getApplicationName(): string;
} 
