<?php
namespace phpXFace\core\lib\logger;

use Monolog\ErrorHandler;
use Monolog\Processor\MemoryUsageProcessor;
use Monolog\Processor\WebProcessor;
use phpXFace\core\lib\annotations\PXF_ENV as PXF_ENV;
use phpXFace\core\lib\di\Injector;

use Monolog\Logger as MonoLogger;
use Monolog\Handler\StreamHandler as MonoStreamHandler;

/**
 * Logger class responsible for handling system-wide logging.
 * Implements various logging levels and supports context-aware logging.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\logger
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class Logger extends Injector implements ILogger {
    
    /**
     * @PXF_ENV("LOGGING_CHANNEL")
     * @var string
     */
    private $logChannel = 'pxf';
    
    /**
     * @PXF_ENV("LOGGING_LOCATION")
     * @var string
     */
    private $location = '../logs/pxf.log';
    
    /**
     * @var MonoLogger
     */
    private $log = null;
    
    public function __construct() {
        parent::__construct();
        
        $this->log = new MonoLogger($this->logChannel);
        
        $handler = new ErrorHandler($this->log);
        $handler->registerErrorHandler([], false);
        $handler->registerExceptionHandler();
        $handler->registerFatalHandler();
        
        $this->log->pushHandler(new MonoStreamHandler($this->location, MonoLogger::DEBUG));
        $this->log->pushProcessor(new MemoryUsageProcessor());
        $this->log->pushProcessor(new WebProcessor());
    }
    
    /**
     * System is unusable.
     *
     * @param string $message
     * @param array $context
     *
     * @return void
     */
    public function emergency( string $message, array $context = array() ) {
        $this->log->emergency( $message, $context );
    }
    
    /**
     * Action must be taken immediately.
     *
     * Example: Entire website down, database unavailable, etc. This should
     * trigger the SMS alerts and wake you up.
     *
     * @param string $message
     * @param array $context
     *
     * @return void
     */
    public function alert( string $message, array $context = array() ) {
        $this->log->alert( $message, $context );
    }
    
    /**
     * Critical conditions.
     *
     * Example: Application component unavailable, unexpected exception.
     *
     * @param string $message
     * @param array $context
     *
     * @return void
     */
    public function critical( string $message, array $context = array() ) {
        $this->log->critical( $message, $context );
    }
    
    /**
     * Runtime errors that do not require immediate action but should typically
     * be logged and monitored.
     *
     * @param string $message
     * @param array $context
     *
     * @return void
     */
    public function error( string $message, array $context = array() ) {
        $this->log->error( $message, $context );
    }
    
    /**
     * Exceptional occurrences that are not errors.
     *
     * Example: Use of deprecated APIs, poor use of an API, undesirable things
     * that are not necessarily wrong.
     *
     * @param string $message
     * @param array $context
     *
     * @return void
     */
    public function warning( string $message, array $context = array() ) {
        $this->log->warning( $message, $context );
    }
    
    /**
     * Normal but significant events.
     *
     * @param string $message
     * @param array $context
     *
     * @return void
     */
    public function notice( string $message, array $context = array() ) {
        $this->log->notice( $message, $context );
    }
    
    /**
     * Interesting events.
     *
     * Example: User logs in, SQL logs.
     *
     * @param string $message
     * @param array $context
     *
     * @return void
     */
    public function info( string $message, array $context = array() ) {
        $this->log->info( $message, $context );
    }
    
    /**
     * Detailed debug information.
     *
     * @param string $message
     * @param array $context
     *
     * @return void
     */
    public function debug( string $message, array $context = array() ) {
        $this->log->debug( $message, $context );
    }
    
    /**
     * Logs with an arbitrary level.
     *
     * @param mixed $level
     * @param string $message
     * @param array $context
     *
     * @return void
     */
    public function log( $level, string $message, array $context = array() ) {
        $this->log->log( $level, $message, $context );
    }
}