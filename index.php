<?php
define('ENVIRONMENT', getenv('APP_ENV') ?: 'development');
$application_folder = __DIR__.'/application';
$view_folder = '';
define('SELF', pathinfo(__FILE__, PATHINFO_BASENAME));
define('FCPATH', __DIR__.DIRECTORY_SEPARATOR);
$system_path = __DIR__.'/vendor/codeigniter/framework/system';
define('BASEPATH', rtrim(str_replace('\\','/',$system_path),'/').'/');
define('SYSDIR', basename(BASEPATH));
define('APPPATH', rtrim(str_replace('\\','/',$application_folder),'/').'/');
define('VIEWPATH', APPPATH.'views/');
require_once BASEPATH.'core/CodeIgniter.php';
