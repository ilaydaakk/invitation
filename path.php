<?php
  define('ROOT_PATH', realpath(dirname(__FILE__)));
  // var_dump(ROOT_PATH);
  // define('BASE_URL', "http://pdks.turkuazseramik.com/");
  // define('BASE_URL', "http://192.168.1.91/");
  define('BASE_URL', "http://localhost/projeler/davetiye/");
  //define('BASE_URL', "http://portal.turkuazseramik.com/");

  // var_dump(ROOT_PATH);
  
  // to display the value of defined variables
  // var_dump(BASE_URL);

  error_reporting(E_ALL);
  ini_set('error_reporting', E_ALL);
  ini_set('display_errors',1);

if (session_status() === PHP_SESSION_NONE) {

  //Set the session timeout for 2 seconds
  $timeout = 3600;

  //Set the maxlifetime of the session

  ini_set("session.gc_maxlifetime", $timeout );

  //Set the cookie lifetime of the session
  ini_set("session.cookie_lifetime", $timeout );

  session_start();
}

if (session_status() == PHP_SESSION_ACTIVE) {
  // echo 'Session is active';
}

?>
