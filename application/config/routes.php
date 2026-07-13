<?php defined('BASEPATH') OR exit('No direct script access allowed');
$route['default_controller'] = 'tasks';
$route['tasks'] = 'tasks/index';
$route['tasks/upload'] = 'tasks/upload';
$route['tasks/download'] = 'tasks/download';
$route['tasks/delete'] = 'tasks/delete';
$route['tasks/status'] = 'tasks/status';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
