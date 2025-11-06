<?php
// Configuration de l'application
define('APP_NAME', 'School Grades System');
define('APP_ROOT', dirname(__DIR__));
define('URL_ROOT', 'http://localhost/school_grades');
define('SESSION_NAME', 'school_grades_session');

// Configuration des rôles
define('ROLE_ADMIN', 1);
define('ROLE_PROF', 2);
define('ROLE_ETUDIANT', 3);

// Mode debug
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}
