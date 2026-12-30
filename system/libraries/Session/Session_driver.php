<?php
/**
 * CodeIgniter
 *
 * An open source application development framework for PHP
 *
 * This content is released under the MIT License (MIT)
 *
 * Copyright (c) 2014 - 2019, British Columbia Institute of Technology
 *
 * @package     CodeIgniter
 * @subpackage  Libraries
 * @category    Sessions
 */

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CodeIgniter Session Driver Class
 */
abstract class CI_Session_driver implements SessionHandlerInterface
{
    protected $_config;

    /**
     * Data fingerprint
     *
     * @var bool
     */
    protected $_fingerprint;

    /**
     * Lock placeholder
     *
     * @var mixed
     */
    protected $_lock = FALSE;

    /**
     * Read session ID
     *
     * @var string
     */
    protected $_session_id;

    /**
     * Success and failure return values
     *
     * @var mixed
     */
    protected $_success, $_failure;

    /**
     * Class constructor
     *
     * @param array $params Configuration parameters
     */
    public function __construct(&$params)
    {
        $this->_config =& $params;

        if (is_php('7'))
        {
            $this->_success = TRUE;
            $this->_failure = FALSE;
        }
        else
        {
            $this->_success = 0;
            $this->_failure = -1;
        }
    }

    /**
     * Generate a new session ID.
     *
     * @return string
     */
    public function create_sid()
    {
        return session_create_id();
    }

    /**
     * Validate an existing session ID.
     *
     * @param string $id
     * @return bool
     */
    public function validateId($id)
    {
        return $this->validateSessionId($id);
    }

    /**
     * PHP 5.x validate ID
     *
     * Enforces session.use_strict_mode
     *
     * @return void
     */
    public function php5_validate_id()
    {
        if (
            isset($_COOKIE[$this->_config['cookie_name']])
            && ! $this->validateSessionId($_COOKIE[$this->_config['cookie_name']])
        )
        {
            unset($_COOKIE[$this->_config['cookie_name']]);
        }
    }

    /**
     * Cookie destroy
     *
     * @return bool
     */
    protected function _cookie_destroy()
    {
        return setcookie(
            $this->_config['cookie_name'],
            NULL,
            1,
            $this->_config['cookie_path'],
            $this->_config['cookie_domain'],
            $this->_config['cookie_secure'],
            TRUE
        );
    }

    /**
     * Get lock
     *
     * @param string $session_id
     * @return bool
     */
    protected function _get_lock($session_id)
    {
        $this->_lock = TRUE;

        return TRUE;
    }

    /**
     * Release lock
     *
     * @return bool
     */
    protected function _release_lock()
    {
        if ($this->_lock)
        {
            $this->_lock = FALSE;
        }

        return TRUE;
    }
}