<?php
/*
 * ---------------------------------------------------------------
 * APPLICATION ENVIRONMENT
 * ---------------------------------------------------------------
 * 'development' - shows errors
 * 'testing' or 'production' - hides errors
 */
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');

if (defined('ENVIRONMENT')) {
    switch (ENVIRONMENT) {
        case 'development':
            error_reporting(-1);
            ini_set('display_errors', 1);
            break;
        case 'testing':
        case 'production':
            ini_set('display_errors', 0);
            if (version_compare(PHP_VERSION, '5.3', '>=')) error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
            else error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_USER_NOTICE);
            break;
        default:
            header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
            echo 'The application environment is not set correctly.';
            exit(1);
    }
}

/*
 * ---------------------------------------------------------------
 *  SYSTEM FOLDER NAME
 * ---------------------------------------------------------------
 */
$system_path = 'system';

/*
 * ---------------------------------------------------------------
 *  APPLICATION FOLDER NAME
 * ---------------------------------------------------------------
 */
$application_folder = 'application';

/*
 * ---------------------------------------------------------------
 *  VIEW FOLDER NAME
 * ---------------------------------------------------------------
 */
$view_folder = '';

/*
 * --------------------------------------------------------------------
 * DEFAULT CONTROLLER
 * --------------------------------------------------------------------
 */
// defined in routes.php

/*
 * ---------------------------------------------------------------
 * LOAD THE BOOTSTRAP FILE
 * ---------------------------------------------------------------
 * And away we go...
 */
define('SELF',        pathinfo(__FILE__, PATHINFO_BASENAME));
define('FCPATH',      __DIR__ . DIRECTORY_SEPARATOR);
define('SYSDIR',      basename($system_path));

if (is_dir($system_path)) {
    define('BASEPATH', strtr(realpath($system_path), '\\', '/') . '/');
} else {
    header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
    echo 'Your system folder path does not appear to be set correctly.';
    exit(3);
}

if (is_dir($application_folder)) {
    if (strpos($application_folder, '/') === FALSE) {
        define('APPPATH', FCPATH . $application_folder . DIRECTORY_SEPARATOR);
    } else {
        define('APPPATH', strtr(realpath($application_folder), '\\', '/') . '/');
    }
} else {
    header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
    echo 'Your application folder path does not appear to be set correctly.';
    exit(3);
}

if ($view_folder !== '') {
    if (is_dir($view_folder)) {
        if (strpos($view_folder, '/') === FALSE) {
            define('VIEWPATH', FCPATH . $view_folder . DIRECTORY_SEPARATOR);
        } else {
            define('VIEWPATH', strtr(realpath($view_folder), '\\', '/') . '/');
        }
    } else {
        header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
        echo 'Your view folder path does not appear to be set correctly.';
        exit(3);
    }
} else {
    define('VIEWPATH', APPPATH . 'views' . DIRECTORY_SEPARATOR);
}

require_once BASEPATH . 'core/CodeIgniter.php';
