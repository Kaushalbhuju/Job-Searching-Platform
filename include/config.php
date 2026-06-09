<?php
defined("server") ? null : define("server", "localhost");
defined("user") ? null : define ("user", "root") ;
defined("pass") ? null : define("pass","");
defined("database_name") ? null : define("database_name", "erisdb") ;

// Define web_root as a fixed relative path, assuming the 'eris' folder is always accessed via /eris/
define ("web_root" , "/eris/");

// Define server_root as the absolute path to the eris directory on the server filesystem
define("server_root" , str_replace("\\", "/", dirname(dirname(__FILE__)) . "/"));
?>

