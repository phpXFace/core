<?php
namespace phpXFace\core\lib\bootstrap;

/**
 * Represents metadata for an application, including its name, icon, and bootstrap information.
 * Implements the IApplicationMeta interface.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\bootstrap
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ApplicationMeta implements IApplicationMeta {

	/**
	 * @var string
	 */
	private $applicationName = null;

	/**
	 * @var string
	 */
	private $applicationIcon = null;

	/**
	 * @var string
	 */
	private $applicationBootstrap = null;

	public function setApplicationBootstrap(string $applicationBootstrap ) {
		$this->applicationBootstrap = $applicationBootstrap;
	}

	public function getApplicationBootstrap() {
		return $this->applicationBootstrap;
	}

	public function setApplicationIcon(string $applicationIcon ) {
		$this->applicationIcon = $applicationIcon;
	}

	public function getApplicationIcon() {
		return $this->applicationIcon;
	}

	public function setApplicationName(string $applicationName ) {
		$this->applicationName = $applicationName;
	}

	public function getApplicationName() {
		return $this->applicationName;
	}

} 
